<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice)
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();

        abort_unless($invoice->order && $invoice->order->customer_id === $customer->id, 403);
        abort_unless($invoice->status === 'unpaid', 422);

        $data = $request->validate([
            'method' => ['required','in:transfer,cash'],
            'payer_name' => ['nullable','string','max:120'],
            'reference' => ['nullable','string','max:100'],
            'proof' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payments', 'public');
        }

        DB::transaction(function () use ($invoice, $customer, $data, $proofPath) {
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'customer_id' => $customer->id,
                'merchant_id' => $invoice->order->merchant_id,
                'method' => $data['method'],
                'amount' => (int)$invoice->total,
                'status' => 'submitted',
                'proof_path' => $proofPath,
                'payer_name' => $data['payer_name'] ?? null,
                'reference' => $data['reference'] ?? null,
                'submitted_at' => now(),
            ]);

            AuditLog::create([
                'actor_id' => auth()->id(),
                'action' => 'payment.submitted',
                'target_type' => 'Payment',
                'target_id' => $payment->id,
                'meta' => ['invoice_no' => $invoice->invoice_no],
            ]);
        });

        return back()->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi merchant.');
    }
}