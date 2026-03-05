<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $customer = Customer::where('user_id', auth()->id())->firstOrFail();
        $customerId = $customer->id;

        $orderThisMonth = Order::where('customer_id', $customerId)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->whereBetween('created_at', [
                now()->startOfMonth()->toDateTimeString(),
                now()->endOfMonth()->toDateTimeString()
            ])
            ->count();

        $unpaidInvoices = Invoice::whereHas('order', function ($q) use ($customerId) {
                $q->where('customer_id', $customerId);
            })
            ->where('status', 'unpaid')
            ->count();

        $favoriteMerchant = Order::where('customer_id', $customerId)
            ->select('merchant_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('merchant_id')
            ->orderByDesc('order_count')
            ->first();

        $favoriteMerchantName = $favoriteMerchant 
            ? $favoriteMerchant->merchant->company_name 
            : '-';

        $recentOrders = Order::where('customer_id', $customerId)
            ->with(['merchant', 'invoice'])
            ->latest()
            ->limit(5)
            ->get();

        return view('customer.dashboard', compact(
            'orderThisMonth',
            'unpaidInvoices',
            'favoriteMerchantName',
            'recentOrders'
        ));
    }
}
