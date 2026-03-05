<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\MenuItem;
use App\Models\Merchant;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected array $validStatuses = ['confirmed', 'completed'];

    public function index()
    {
        $merchant = Merchant::where('user_id', auth()->id())->firstOrFail();

        $from = request('from', now()->subDays(30)->toDateString());
        $to = request('to', now()->toDateString());

        $baseQuery = Order::query()
            ->where('merchant_id', $merchant->id)
            ->whereIn('status', $this->validStatuses)
            ->whereBetween('created_at', [$from, $to . ' 23:59:59']);

        $filteredSales = (int) (clone $baseQuery)->sum('total');
        $filteredFee = (int) (clone $baseQuery)->sum('fee_amount');
        $filteredNet = (int) (clone $baseQuery)->sum('net_income');
        $filteredCount = (int) (clone $baseQuery)->count();

        $recentOrders = (clone $baseQuery)
            ->with(['customer', 'invoice'])
            ->latest()
            ->limit(10)
            ->get();

        $monthlyOrders = (clone $baseQuery)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        $monthlyRevenue = (clone $baseQuery)
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(net_income) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        $months = [];
        $orderData = [];
        $revenueData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthNum = (int) $date->format('n');
            $monthName = $date->format('M');
            $months[] = $monthName;
            $orderData[] = $monthlyOrders[$monthNum] ?? 0;
            $revenueData[] = (int) ($monthlyRevenue[$monthNum] ?? 0);
        }

        $ordersPending = (int) Order::where('merchant_id', $merchant->id)
            ->where('status', 'pending')
            ->count();

        $ordersConfirmed = (int) Order::where('merchant_id', $merchant->id)
            ->where('status', 'confirmed')
            ->count();

        $menuActive = (int) MenuItem::where('merchant_id', $merchant->id)
            ->where('is_active', true)
            ->count();

        $invoiceUnpaid = (int) Invoice::whereHas('order', function ($q) use ($merchant) {
                $q->where('merchant_id', $merchant->id);
            })
            ->where('status', 'unpaid')
            ->count();

        $totalOrders = (int) Order::where('merchant_id', $merchant->id)->count();
        $totalSales = $filteredSales;
        $totalFee = $filteredFee;
        $netIncome = $filteredNet;
        $validOrderCount = $filteredCount;

        return view('merchant.dashboard', compact(
            'merchant',
            'ordersPending',
            'ordersConfirmed',
            'menuActive',
            'invoiceUnpaid',
            'totalOrders',
            'totalSales',
            'totalFee',
            'netIncome',
            'validOrderCount',
            'recentOrders',
            'months',
            'orderData',
            'revenueData',
            'from',
            'to',
            'filteredSales',
            'filteredFee',
            'filteredNet',
            'filteredCount'
        ));
    }
}
