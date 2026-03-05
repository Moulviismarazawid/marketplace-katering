<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Merchant;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth();

        $paidToday = (int) Invoice::where('status','paid')->whereDate('paid_at',$today)->sum('total');
        $paidMonth = (int) Invoice::where('status','paid')->where('paid_at','>=',$monthStart)->sum('total');

        $ordersToday = (int) Order::whereDate('created_at',$today)->count();
        $ordersMonth = (int) Order::where('created_at','>=',$monthStart)->count();

        $unpaidCount = (int) Invoice::where('status','unpaid')->count();
        $unpaidAging7 = (int) Invoice::where('status','unpaid')->where('issued_at','<=',now()->subDays(7))->count();

        $pendingMerchants = (int) Merchant::whereNull('approved_at')->count();

        $totalMerchants = (int) Merchant::whereNotNull('approved_at')->count();
        $totalCustomers = (int) \App\Models\Customer::count();
        $totalOrders = (int) Order::count();
        $totalRevenue = (int) Invoice::where('status','paid')->sum('total');

        $validOrders = Order::whereIn('status', ['confirmed', 'completed']);
        $gmvTotal = (int) $validOrders->sum('total');
        $feeTotal = (int) $validOrders->sum('fee_amount');
        $netTotal = (int) $validOrders->sum('net_income');
        $validOrderCount = (int) $validOrders->count();

        $topMerchants = Order::whereIn('status', ['confirmed', 'completed'])
            ->join('merchants', 'merchants.id', '=', 'orders.merchant_id')
            ->selectRaw('merchants.id, merchants.company_name, SUM(orders.total) as gmv, SUM(orders.fee_amount) as total_fee, SUM(orders.net_income) as net_income, COUNT(*) as order_count')
            ->groupBy('merchants.id', 'merchants.company_name')
            ->orderByDesc('gmv')
            ->limit(10)
            ->get();

        $monthlyOrders = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->pluck('count', 'month')
        ->toArray();

        $monthlyRevenue = Invoice::where('status','paid')
            ->where('paid_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(paid_at) as month'),
                DB::raw('SUM(total) as total')
            )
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

        $merchantGrowth = Merchant::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subMonths(6))
        ->whereNotNull('approved_at')
        ->groupBy('month')
        ->orderBy('month')
        ->get()
        ->pluck('count', 'month')
        ->toArray();

        $merchantGrowthData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthNum = (int) $date->format('n');
            $merchantGrowthData[] = $merchantGrowth[$monthNum] ?? 0;
        }

        return view('admin.dashboard', compact(
            'paidToday','paidMonth','ordersToday','ordersMonth',
            'unpaidCount','unpaidAging7','pendingMerchants','topMerchants',
            'totalMerchants','totalCustomers','totalOrders','totalRevenue',
            'months','orderData','revenueData','merchantGrowthData',
            'gmvTotal','feeTotal','netTotal','validOrderCount'
        ));
    }

    public function index()
    {
        $from = request('from', now()->subDays(30)->toDateString());
        $to = request('to', now()->toDateString());

        $validOrders = Order::whereIn('status', ['confirmed', 'completed'])
            ->whereBetween('created_at', [$from, $to]);

        $summary = [
            'gmv' => (int) $validOrders->sum('total'),
            'fee' => (int) $validOrders->sum('fee_amount'),
            'net' => (int) $validOrders->sum('net_income'),
            'count' => (int) $validOrders->count(),
        ];

        $merchants = Merchant::whereNotNull('approved_at')
            ->withCount(['orders' => function($q) use ($from, $to) {
                $q->whereIn('status', ['confirmed', 'completed'])
                  ->whereBetween('created_at', [$from, $to]);
            }])
            ->with(['orders' => function($q) use ($from, $to) {
                $q->whereIn('status', ['confirmed', 'completed'])
                  ->whereBetween('created_at', [$from, $to]);
            }])
            ->get()
            ->map(function($m) {
                $m->gmv = $m->orders->sum('total');
                $m->fee = $m->orders->sum('fee_amount');
                $m->net = $m->orders->sum('net_income');
                $m->order_count = $m->orders->count();
                return $m;
            })
            ->sortByDesc('gmv')
            ->values();

        return view('admin.reports.index', compact('from', 'to', 'summary', 'merchants'));
    }

    public function export()
    {
        $from = request('from', now()->subDays(30)->toDateString());
        $to = request('to', now()->toDateString());

        $merchants = Merchant::whereNotNull('approved_at')
            ->with(['orders' => function($q) use ($from, $to) {
                $q->whereIn('status', ['confirmed', 'completed'])
                  ->whereBetween('created_at', [$from, $to]);
            }])
            ->get()
            ->map(function($m) {
                $m->gmv = $m->orders->sum('total');
                $m->fee = $m->orders->sum('fee_amount');
                $m->net = $m->orders->sum('net_income');
                $m->order_count = $m->orders->count();
                return $m;
            })
            ->sortByDesc('gmv')
            ->values();

        $headers = ['Company Name', 'Total Penjualan', 'Fee', 'Net Income', 'Jumlah Order'];
        $rows = $merchants->map(fn($m) => [
            $m->company_name,
            $m->gmv,
            $m->fee,
            $m->net,
            $m->order_count,
        ]);

        $callback = function() use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="report-'.$from.'-'.$to.'.csv"',
        ]);
    }
}
