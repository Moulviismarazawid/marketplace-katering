@extends('layouts.app')

@php
  $pageTitle = 'Admin Dashboard';
  $pageSubtitle = 'Ringkasan performa marketplace dan status operasional.';
@endphp

@section('content')
  <div class="space-y-6">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">GMV Total</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #DBEAFE">
            <i data-lucide="wallet" class="w-5 h-5" style="color: #2563EB"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($gmvTotal,0,',','.') }}</div>
        <div class="text-xs text-slate-500 mt-1">Total penjualan (valid)</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Fee Marketplace</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #FEE2E2">
            <i data-lucide="percent" class="w-5 h-5" style="color: #DC2626"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($feeTotal,0,',','.') }}</div>
        <div class="text-xs text-slate-500 mt-1">Potongan platform</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Pendapatan Merchant</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #D1FAE5">
            <i data-lucide="banknote" class="w-5 h-5" style="color: #059669"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($netTotal,0,',','.') }}</div>
        <div class="text-xs text-slate-500 mt-1">Net income merchant</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Order Valid</div>
        <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #F1F0E4">
            <i data-lucide="shopping-cart" class="w-5 h-5" style="color: #7D8D86"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">{{ $validOrderCount }}</div>
        <div class="text-xs text-slate-500 mt-1">Confirmed/Completed</div>
      </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Total Merchant</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #F1F0E4">
            <i data-lucide="store" class="w-5 h-5" style="color: #7D8D86"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">{{ $totalMerchants }}</div>
        <div class="text-xs text-slate-500 mt-1">Merchant terdaftar</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Total Customer</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #F1F0E4">
            <i data-lucide="users" class="w-5 h-5" style="color: #7D8D86"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">{{ $totalCustomers }}</div>
        <div class="text-xs text-slate-500 mt-1">Pelanggan terdaftar</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Total Order</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #F1F0E4">
            <i data-lucide="shopping-cart" class="w-5 h-5" style="color: #7D8D86"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">{{ $totalOrders }}</div>
        <div class="text-xs text-slate-500 mt-1">Semua pesanan</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Total Revenue</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #F1F0E4">
            <i data-lucide="credit-card" class="w-5 h-5" style="color: #7D8D86"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($totalRevenue,0,',','.') }}</div>
        <div class="text-xs text-slate-500 mt-1">Total pendapatan</div>
      </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between mb-4">
          <div class="font-bold text-lg" style="color: #3E3F29">Order per Bulan</div>
        </div>
        <div class="h-64">
          <canvas id="orderChart"></canvas>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between mb-4">
          <div class="font-bold text-lg" style="color: #3E3F29">Revenue per Bulan</div>
        </div>
        <div class="h-64">
          <canvas id="revenueChart"></canvas>
        </div>
      </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="font-bold text-lg mb-4" style="color: #3E3F29">Merchant Growth</div>
        <div class="h-48">
          <canvas id="merchantChart"></canvas>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-6 lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
          <div class="font-bold text-lg" style="color: #3E3F29">Top Merchants (This Month)</div>
          <a href="{{ route('admin.merchants.index') }}" class="text-sm font-medium" style="color: #7D8D86">
            Lihat semua <i data-lucide="arrow-right" class="w-4 h-4 inline"></i>
          </a>
        </div>
        <div class="space-y-3">
          @forelse($topMerchants as $i => $m)
            <div class="flex items-center justify-between rounded-2xl border border-slate-100 bg-slate-50 p-3">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center font-bold text-white text-sm" style="background: #7D8D86">{{ $i+1 }}</div>
                <div class="font-medium" style="color: #3E3F29">{{ $m->company_name }}</div>
              </div>
              <div class="text-right">
                <div class="font-bold" style="color: #3E3F29">Rp {{ number_format((int)$m->gmv,0,',','.') }}</div>
                <div class="text-xs text-slate-500">Fee: Rp {{ number_format((int)$m->total_fee,0,',','.') }}</div>
              </div>
            </div>
          @empty
            <div class="text-slate-500 text-sm text-center py-4">Belum ada transaksi bulan ini</div>
          @endforelse
        </div>
      </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500 font-medium">GMV Paid Today</div>
        <div class="mt-2 text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($paidToday,0,',','.') }}</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500 font-medium">GMV Paid This Month</div>
        <div class="mt-2 text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($paidMonth,0,',','.') }}</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500 font-medium">Orders Today</div>
        <div class="mt-2 text-2xl font-extrabold" style="color: #3E3F29">{{ $ordersToday }}</div>
        <div class="text-xs text-slate-500 mt-1">Bulan ini: <span class="font-semibold">{{ $ordersMonth }}</span></div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500 font-medium">Pending Merchant</div>
        <div class="mt-2 text-2xl font-extrabold" style="color: #3E3F29">{{ $pendingMerchants }}</div>
        <a href="{{ route('admin.merchants.index') }}" class="mt-2 inline-flex items-center gap-1 text-sm font-medium" style="color: #7D8D86">
          Review <i data-lucide="arrow-right" class="w-3 h-3"></i>
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const months = @json($months);
    const orderData = @json($orderData);
    const revenueData = @json($revenueData);
    const merchantGrowthData = @json($merchantGrowthData);

    new Chart(document.getElementById('orderChart'), {
      type: 'bar',
      data: {
        labels: months,
        datasets: [{
          label: 'Orders',
          data: orderData,
          backgroundColor: '#7D8D86',
          borderRadius: 8,
          borderSkipped: false,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
          x: { grid: { display: false } }
        }
      }
    });

    new Chart(document.getElementById('revenueChart'), {
      type: 'line',
      data: {
        labels: months,
        datasets: [{
          label: 'Revenue',
          data: revenueData,
          borderColor: '#3E3F29',
          backgroundColor: 'rgba(62, 63, 41, 0.1)',
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#3E3F29',
          pointRadius: 4,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { 
            beginAtZero: true, 
            grid: { color: '#f1f5f9' },
            ticks: {
              callback: function(value) {
                if (value >= 1000000) return 'Rp ' + (value/1000000).toFixed(1) + 'jt';
                if (value >= 1000) return 'Rp ' + (value/1000).toFixed(0) + 'rb';
                return 'Rp ' + value;
              }
            }
          },
          x: { grid: { display: false } }
        }
      }
    });

    new Chart(document.getElementById('merchantChart'), {
      type: 'doughnut',
      data: {
        labels: ['Approved', 'Pending'],
        datasets: [{
          data: [{{ $totalMerchants }}, {{ $pendingMerchants }}],
          backgroundColor: ['#7D8D86', '#BCA88D'],
          borderWidth: 0,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
          legend: { 
            position: 'bottom',
            labels: { padding: 20, usePointStyle: true }
          } 
        }
      }
    });
  </script>
@endsection
