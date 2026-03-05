<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Merchant;
use App\Models\Payment;
use App\Services\FeeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentVerificationController extends Controller
{
    private function merchantOrFail(): Merchant
    {
        return Merchant::where('user_id', auth()->id())->firstOrFail();
    }

    public function index()
    {
        $merchant = $this->merchantOrFail();
        $status = request('status', 'submitted');

        $rows = Payment::query()
            ->where('merchant_id', $merchant->id)
            ->when($status, fn($q)=>$q->where('status',$status))
            ->with(['invoice.order.customer'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('merchant.payments.index', compact('rows','status'));
    }

    public function approve(Payment $payment)
    {
        $merchant = $this->merchantOrFail();
        abort_unless($payment->merchant_id === $merchant->id, 403);
        abort_unless($payment->status === 'submitted', 422);

        DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => 'approved',
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'reject_reason' => null,
            ]);

            $invoice = $payment->invoice()->lockForUpdate()->first();

            if ($invoice && $invoice->status !== 'paid') {
                $invoice->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'paid_method' => $payment->method,
                    'paid_reference' => $payment->reference,
                ]);
            }

            if ($invoice && $invoice->order) {
                $invoice->order->update([
                    'status' => 'confirmed',
                ]);

                $feeService = new FeeService();
                $feeService->applyToOrder($invoice->order);
            }

            AuditLog::create([
                'actor_id' => auth()->id(),
                'action' => 'payment.approved',
                'target_type' => 'Payment',
                'target_id' => $payment->id,
                'meta' => ['invoice_no' => $invoice->invoice_no ?? ''],
            ]);
        });

        return back()->with('success', 'Pembayaran disetujui. Invoice menjadi PAID dan pesanan dikonfirmasi.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $merchant = $this->merchantOrFail();
        abort_unless($payment->merchant_id === $merchant->id, 403);
        abort_unless($payment->status === 'submitted', 422);

        $data = $request->validate([
            'reject_reason' => ['required','string','max:1000'],
        ]);

        DB::transaction(function () use ($payment, $data) {
            $payment->update([
                'status' => 'rejected',
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'reject_reason' => $data['reject_reason'],
            ]);

            AuditLog::create([
                'actor_id' => auth()->id(),
                'action' => 'payment.rejected',
                'target_type' => 'Payment',
                'target_id' => $payment->id,
                'meta' => ['reason' => $data['reject_reason']],
            ]);
        });

        return back()->with('success', 'Pembayaran ditolak.');
    }
}
