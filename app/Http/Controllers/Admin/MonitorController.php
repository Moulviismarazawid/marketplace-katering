<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class MonitorController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $orderStatus = (string) $request->query('order_status', '');
        $invoiceAge  = (int) $request->query('invoice_age', 0);

        $orders = Order::query()
            ->with([
                'merchant:id,company_name',
                'customer:id,office_name,phone',
            ])
            ->when($orderStatus !== '', fn($s) => $s->where('status', $orderStatus))
            ->when($q !== '', function ($s) use ($q) {
                $s->where(function ($w) use ($q) {
                    $w->where('order_no', 'like', "%{$q}%")
                      ->orWhereHas('merchant', fn($m) => $m->where('company_name', 'like', "%{$q}%"))
                      ->orWhereHas('customer', fn($c) => $c->where('office_name', 'like', "%{$q}%"));
                });
            })
            ->latest('id')
            ->paginate(10, ['*'], 'orders_page')
            ->withQueryString();

        $unpaid = Invoice::query()
            ->with([
                'order:id,order_no,merchant_id,customer_id',
                'order.merchant:id,company_name',
                'order.customer:id,office_name,phone',
            ])
            ->where('status', 'unpaid')
            ->when($invoiceAge > 0, fn($s) => $s->where('issued_at', '<=', now()->subDays($invoiceAge)))
            ->when($q !== '', function ($s) use ($q) {
                $s->where(function ($w) use ($q) {
                    $w->where('invoice_no', 'like', "%{$q}%")
                      ->orWhereHas('order', fn($o) => $o->where('order_no', 'like', "%{$q}%"))
                      ->orWhereHas('order.merchant', fn($m) => $m->where('company_name', 'like', "%{$q}%"))
                      ->orWhereHas('order.customer', fn($c) => $c->where('office_name', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'invoices_page')
            ->withQueryString();

        $payments = Payment::query()
            ->with([
                'invoice:id,invoice_no,order_id,total,status',
                'invoice.order:id,order_no,merchant_id,customer_id,delivery_date',
                'invoice.order.customer:id,office_name,phone',
                'merchant:id,company_name',
            ])
            ->where('status', 'submitted')
            ->when($q !== '', function ($s) use ($q) {
                $s->where(function ($w) use ($q) {
                    $w->where('reference', 'like', "%{$q}%")
                      ->orWhere('payer_name', 'like', "%{$q}%")
                      ->orWhereHas('invoice', fn($i) => $i->where('invoice_no', 'like', "%{$q}%"))
                      ->orWhereHas('merchant', fn($m) => $m->where('company_name', 'like', "%{$q}%"));
                });
            })
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'payments_page')
            ->withQueryString();

        return view('admin.monitor.index', [
            'orders' => $orders,
            'unpaid' => $unpaid,
            'payments' => $payments,
            'q' => $q,
            'orderStatus' => $orderStatus,
            'invoiceAge' => $invoiceAge,
        ]);
    }
}