<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreCheckoutRequest;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\MarketplaceSettings;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private function customerOrCreate(): Customer
    {
        $u = auth()->user();

        return Customer::firstOrCreate(
            ['user_id' => $u->id],
            [
                'office_name' => $u->name,
            ]
        );
    }

    private function nextNumber(string $type, string $dateYmd): string
    {
        $prefix = "{$type}-{$dateYmd}-";

        $table = $type === 'ORD' ? 'orders' : 'invoices';
        $col   = $type === 'ORD' ? 'order_no' : 'invoice_no';

        $last = DB::table($table)
            ->where($col, 'like', $prefix . '%')
            ->orderBy($col, 'desc')
            ->value($col);

        $seq = 1;
        if ($last) {
            $tail = (int) substr($last, -4);
            $seq = $tail + 1;
        }

        return $prefix . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
    }

    public function create(Merchant $merchant)
    {
        abort_unless($merchant->is_active && $merchant->approved_at && !$merchant->suspended_at, 404);

        $menus = MenuItem::where('merchant_id', $merchant->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('customer.checkout.create', compact('merchant', 'menus'));
    }

    public function store(StoreCheckoutRequest $request)
    {
        $customer = $this->customerOrCreate();

        $merchant = Merchant::where('id', $request->merchant_id)
            ->where('is_active', true)
            ->whereNotNull('approved_at')
            ->whereNull('suspended_at')
            ->firstOrFail();

        $qtyMap = collect($request->input('qty', []))
            ->map(fn($v) => (int)$v)
            ->filter(fn($v) => $v > 0);

        if ($qtyMap->isEmpty()) {
            return back()->withInput()->with('error', 'Pilih minimal 1 menu (qty > 0).');
        }

        $menuIds = $qtyMap->keys()->map(fn($k) => (int)$k)->all();

        $menus = MenuItem::whereIn('id', $menuIds)
            ->where('merchant_id', $merchant->id)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        if ($menus->count() !== count($menuIds)) {
            return back()->withInput()->with('error', 'Ada menu yang tidak valid / sudah nonaktif.');
        }

        $dateYmd = now()->format('Ymd');

        try {
            $result = DB::transaction(function () use ($request, $customer, $merchant, $qtyMap, $menus, $dateYmd) {

                $orderNo = null;
                for ($i=0; $i<3; $i++) {
                    $candidate = $this->nextNumber('ORD', $dateYmd);
                    $exists = Order::where('order_no', $candidate)->exists();
                    if (!$exists) { $orderNo = $candidate; break; }
                }
                if (!$orderNo) $orderNo = 'ORD-' . $dateYmd . '-' . Str::padLeft((string)rand(1,9999), 4, '0');

                $subtotal = 0;
                $lines = [];

                foreach ($qtyMap as $menuId => $qty) {
                    $m = $menus[$menuId];
                    $lineTotal = $m->price * $qty;
                    $subtotal += $lineTotal;

                    $lines[] = [
                        'menu_item_id' => $m->id,
                        'menu_name_snapshot' => $m->name,
                        'price_snapshot' => $m->price,
                        'qty' => $qty,
                        'line_total' => $lineTotal,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                $discount = (int) ($request->discount ?? 0);
                $serviceFee = 0;
                $total = max(0, $subtotal + $serviceFee - $discount);

                $feePercent = MarketplaceSettings::getFeePercent();
                $feeAmount = round($total * $feePercent / 100);
                $netIncome = $total - $feeAmount;

                $order = Order::create([
                    'order_no' => $orderNo,
                    'customer_id' => $customer->id,
                    'merchant_id' => $merchant->id,
                    'delivery_date' => $request->delivery_date,
                    'notes' => $request->notes,
                    'status' => 'pending',
                    'subtotal' => $subtotal,
                    'service_fee' => $serviceFee,
                    'discount' => $discount,
                    'fee_amount' => $feeAmount,
                    'net_income' => $netIncome,
                    'total' => $total,
                ]);

                foreach ($lines as &$l) {
                    $l['order_id'] = $order->id;
                }
                OrderItem::insert($lines);

                $invoiceNo = null;
                for ($i=0; $i<3; $i++) {
                    $candidate = $this->nextNumber('INV', $dateYmd);
                    $exists = Invoice::where('invoice_no', $candidate)->exists();
                    if (!$exists) { $invoiceNo = $candidate; break; }
                }
                if (!$invoiceNo) $invoiceNo = 'INV-' . $dateYmd . '-' . Str::padLeft((string)rand(1,9999), 4, '0');

                $invoice = Invoice::create([
                    'invoice_no' => $invoiceNo,
                    'order_id' => $order->id,
                    'issued_at' => now(),
                    'due_date' => null,
                    'status' => 'unpaid',
                    'subtotal' => $subtotal,
                    'total' => $total,
                ]);

                return [$order, $invoice];
            });

            [$order, $invoice] = $result;

            return redirect()
                ->route('customer.invoices.show', $invoice)
                ->with('success', 'Order berhasil dibuat. Invoice sudah terbit.');

        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Checkout gagal. Coba lagi.');
        }
    }
}
