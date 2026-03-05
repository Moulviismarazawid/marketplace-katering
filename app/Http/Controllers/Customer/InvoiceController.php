<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;

class InvoiceController extends Controller
{
    private function customerOrFail(): Customer
    {
        return Customer::where('user_id', auth()->id())->firstOrFail();
    }

    public function index()
    {
        $customer = $this->customerOrFail();

        $status = request('status');
        $q = request('q');

        $rows = Invoice::query()
            ->whereHas('order', fn($o) => $o->where('customer_id', $customer->id))
            ->when($status, fn($s) => $s->where('status', $status))
            ->when($q, fn($s) => $s->where('invoice_no', 'like', "%{$q}%"))
            ->with(['order.merchant'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusOptions = ['unpaid','paid','void'];

        return view('customer.invoices.index', compact('rows','status','q','statusOptions'));
    }

    public function show(Invoice $invoice)
    {
        $customer = $this->customerOrFail();

        abort_unless($invoice->order && $invoice->order->customer_id === $customer->id, 403);

        $invoice->load(['order.items', 'order.merchant', 'payments']);

        return view('customer.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $customer = $this->customerOrFail();

        abort_unless($invoice->order && $invoice->order->customer_id === $customer->id, 403);

        $invoice->load(['order.items', 'order.merchant', 'payments']);

        $html = view('customer.invoices.pdf', compact('invoice'))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="invoice-'.$invoice->invoice_no.'.html"',
        ]);
    }
}
