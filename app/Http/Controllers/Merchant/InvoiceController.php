<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Merchant;

class InvoiceController extends Controller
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

        $rows = Invoice::query()
            ->whereHas('order', fn($o) => $o->where('merchant_id', $merchant->id))
            ->when($status, fn($s) => $s->where('status', $status))
            ->when($q, function ($s) use ($q) {
                $s->where('invoice_no', 'like', "%{$q}%")
                  ->orWhereHas('order', fn($o) => $o->where('order_no', 'like', "%{$q}%"));
            })
            ->with(['order.customer'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusOptions = ['unpaid','paid','void'];

        return view('merchant.invoices.index', compact('rows','status','q','statusOptions'));
    }

    public function show(Invoice $invoice)
    {
        $merchant = $this->merchantOrFail();

        $invoice->load(['order.items','order.customer','order.merchant','payments']);

        abort_unless($invoice->order && $invoice->order->merchant_id === $merchant->id, 403);

        return view('merchant.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $merchant = $this->merchantOrFail();

        abort_unless($invoice->order && $invoice->order->merchant_id === $merchant->id, 403);

        $invoice->load(['order.items', 'order.merchant', 'order.customer', 'payments']);

        $html = view('merchant.invoices.pdf', compact('invoice'))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="invoice-'.$invoice->invoice_no.'.html"',
        ]);
    }
}
