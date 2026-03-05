<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Merchant;
use App\Models\Order;
use App\Services\FeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private function merchantOrFail(): Merchant
    {
        return Merchant::where('user_id', auth()->id())->firstOrFail();
    }

    public function index()
    {
        $merchant = $this->merchantOrFail();

        $status = request('status');
        $q = request('q');
        $delivery = request('delivery_date');

        $rows = Order::query()
            ->where('merchant_id', $merchant->id)
            ->when($status, fn($s) => $s->where('status', $status))
            ->when($delivery, fn($s) => $s->whereDate('delivery_date', $delivery))
            ->when($q, function ($s) use ($q) {
                $s->where(function ($w) use ($q) {
                    $w->where('order_no', 'like', "%{$q}%")
                      ->orWhereHas('customer', fn($c) => $c->where('office_name', 'like', "%{$q}%"));
                });
            })
            ->with(['customer'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusOptions = ['pending','confirmed','rejected','delivered','completed','cancelled'];

        return view('merchant.orders.index', compact('rows','status','q','delivery','statusOptions'));
    }

    public function show(Order $order)
    {
        $merchant = $this->merchantOrFail();
        abort_unless($order->merchant_id === $merchant->id, 403);

        $order->load(['items','customer','invoice']);

        return view('merchant.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $merchant = $this->merchantOrFail();
        abort_unless($order->merchant_id === $merchant->id, 403);

        $request->validate([
            'status' => ['required','string','in:pending,confirmed,rejected,delivered,completed,cancelled'],
        ]);

        $next = $request->status;
        $current = $order->status;

        $allowed = [
            'pending'   => ['confirmed','rejected','cancelled'],
            'confirmed' => ['delivered','cancelled'],
            'delivered' => ['completed'],
            'rejected'  => [],
            'completed' => [],
            'cancelled' => [],
        ];

        if (!in_array($next, $allowed[$current] ?? [], true)) {
            return back()->with('error', "Status tidak valid: {$current} → {$next}");
        }

        DB::transaction(function () use ($order, $next) {
            $order->update(['status' => $next]);

            if (in_array($next, ['confirmed', 'completed'])) {
                $feeService = new FeeService();
                $feeService->applyToOrder($order);
            }
        });

        return back()->with('success', 'Status order berhasil diperbarui.');
    }
}
