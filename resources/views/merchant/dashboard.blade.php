@extends('layouts.app')

@php
  $title = 'Merchant Dashboard';
  $pageTitle = 'Dashboard Merchant';
  $pageSubtitle = 'Ringkasan aktivitas katering kamu.';
@endphp

@section('content')
  <div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-4">
      <form method="GET" action="{{ route('merchant.dashboard') }}" class="flex flex-wrap gap-4 items-end">
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Dari Tanggal</label>
          <input type="date" name="from" value="{{ $from }}" class="rounded-xl border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-[#7D8D86] focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-700 mb-1">Sampai Tanggal</label>
          <input type="date" name="to" value="{{ $to }}" class="rounded-xl border-slate-200 px-4 py-2.5 focus:ring-2 focus:ring-[#7D8D86] focus:border-transparent">
        </div>
        <button type="submit" class="px-6 py-2.5 rounded-xl font-semibold text-white" style="background: #7D8D86">
          Filter
        </button>
      </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Total Penjualan</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #DBEAFE">
            <i data-lucide="shopping-cart" class="w-5 h-5" style="color: #2563EB"></i>
          </div>
        </div>
        <div class="mt-3 text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($filteredSales,0,',','.') }}</div>
        <div class="text-xs text-slate-500 mt-1">{{ $filteredCount }} order valid</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Fee Marketplace</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #FEE2E2">
            <i data-lucide="percent" class="w-5 h-5" style="color: #DC2626"></i>
          </div>
        </div>
        <div class="mt-3 text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($filteredFee,0,',','.') }}</div>
        <div class="text-xs text-slate-500 mt-1">Potongan platform</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Pendapatan Bersih</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #D1FAE5">
            <i data-lucide="wallet" class="w-5 h-5" style="color: #059669"></i>
          </div>
        </div>
        <div class="mt-3 text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($filteredNet,0,',','.') }}</div>
        <div class="text-xs text-slate-500 mt-1">Setelah fee</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-slate-500 font-medium">Jumlah Order</div>
          <div class="w-10 h-10 rounded-2xl flex items-center justify-center" style="background: #F1F0E4">
            <i data-lucide="clipboard-list" class="w-5 h-5" style="color: #7D8D86"></i>
          </div>
        </div>
        <div class="mt-3 text-3xl font-extrabold" style="color: #3E3F29">{{ $filteredCount }}</div>
        <div class="text-xs text-slate-500 mt-1">Confirmed/Completed</div>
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

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
      <div class="flex items-center justify-between mb-4">
        <div class="font-bold text-lg" style="color: #3E3F29">Transaksi Terbaru</div>
        <a href="{{ route('merchant.orders.index') }}" class="text-sm font-medium" style="color: #7D8D86">
          Lihat semua <i data-lucide="arrow-right" class="w-4 h-4 inline"></i>
        </a>
      </div>
      @if($recentOrders->count() > 0)
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="border-b border-slate-200">
                <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Order No</th>
                <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Tanggal</th>
                <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Total</th>
                <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Fee</th>
                <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Net</th>
                <th class="text-center py-3 px-4 text-sm font-semibold text-slate-600">Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentOrders as $order)
                <tr class="border-b border-slate-100">
                  <td class="py-3 px-4 font-medium" style="color: #3E3F29">{{ $order->order_no }}</td>
                  <td class="py-3 px-4 text-slate-600">{{ $order->created_at->format('d M Y') }}</td>
                  <td class="py-3 px-4 text-right font-semibold" style="color: #3E3F29">Rp {{ number_format($order->total,0,',','.') }}</td>
                  <td class="py-3 px-4 text-right" style="color: #DC2626">Rp {{ number_format($order->fee_amount ?? 0,0,',','.') }}</td>
                  <td class="py-3 px-4 text-right" style="color: #059669">Rp {{ number_format($order->net_income ?? 0,0,',','.') }}</td>
                  <td class="py-3 px-4 text-center">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                      @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                      @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800
                      @elseif($order->status === 'completed') bg-green-100 text-green-800
                      @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                      @else bg-gray-100 text-gray-800 @endif">
                      {{ ucfirst($order->status) }}
                    </span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="text-center py-8 text-slate-500">
          <i data-lucide="shopping-cart" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
          <p>Belum ada pesanan</p>
        </div>
      @endif
    </div>

    <div class="grid gap-4 lg:grid-cols-3">
      <div class="rounded-3xl border border-slate-200 bg-white p-6 lg:col-span-2">
        <div class="font-bold text-lg mb-4" style="color: #3E3F29">Ringkasan Bisnis</div>
        <div class="grid gap-4 sm:grid-cols-3">
          <div class="p-4 rounded-2xl bg-slate-50">
            <div class="text-sm text-slate-500">Total Pesanan</div>
            <div class="text-2xl font-extrabold" style="color: #3E3F29">{{ $totalOrders }}</div>
          </div>
          <div class="p-4 rounded-2xl bg-slate-50">
            <div class="text-sm text-slate-500">Total Penjualan</div>
            <div class="text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($totalSales,0,',','.') }}</div>
          </div>
          <div class="p-4 rounded-2xl bg-slate-50">
            <div class="text-sm text-slate-500">Order Pending</div>
            <div class="text-2xl font-extrabold" style="color: #3E3F29">{{ $ordersPending }}</div>
          </div>
        </div>
        <div class="mt-4 pt-4 border-t border-slate-100">
          <a href="{{ route('merchant.menu.index') }}" 
             class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-2xl font-semibold text-white"
             style="background: #7D8D86"
             onmouseover="this.style.background='#3E3F29'"
             onmouseout="this.style.background='#7D8D86'">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Menu
          </a>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="font-bold text-lg mb-4" style="color: #3E3F29">Status</div>
        <div class="space-y-4">
          <div class="p-4 rounded-2xl bg-slate-50">
            <div class="text-sm text-slate-500">Menu Aktif</div>
            <div class="text-2xl font-extrabold" style="color: #3E3F29">{{ $menuActive }}</div>
          </div>
          <div class="p-4 rounded-2xl bg-slate-50">
            <div class="text-sm text-slate-500">Invoice Belum Lunas</div>
            <div class="text-2xl font-extrabold" style="color: #3E3F29">{{ $invoiceUnpaid }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const months = @json($months);
    const orderData = @json($orderData);
    const revenueData = @json($revenueData);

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
  </script>
@endsection
