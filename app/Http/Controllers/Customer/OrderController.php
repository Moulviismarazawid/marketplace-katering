<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;

class OrderController extends Controller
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

        $rows = Order::query()
            ->where('customer_id', $customer->id)
            ->when($status, fn($s) => $s->where('status', $status))
            ->when($q, fn($s) => $s->where('order_no', 'like', "%{$q}%"))
            ->with(['merchant','invoice'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusOptions = ['pending','confirmed','rejected','delivered','completed','cancelled'];

        return view('customer.orders.index', compact('rows','status','q','statusOptions'));
    }

    public function show(Order $order)
    {
        $customer = $this->customerOrFail();
        abort_unless($order->customer_id === $customer->id, 403);

        $order->load(['items','merchant','invoice']);

        return view('customer.orders.show', compact('order'));
    }
}