@extends('layouts.app')

@php
  $title = 'Customer Dashboard';
  $pageTitle = 'Dashboard Kantor';
  $pageSubtitle = 'Cari katering, pesan menu, dan pantau invoice.';
@endphp

@section('content')
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <div class="rounded-3xl border border-slate-200 bg-white p-5">
      <div class="text-sm text-slate-500">Order Bulan Ini</div>
      <div class="mt-2 text-3xl font-extrabold">{{ $orderThisMonth }}</div>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-5">
      <div class="text-sm text-slate-500">Invoice Unpaid</div>
      <div class="mt-2 text-3xl font-extrabold">{{ $unpaidInvoices }}</div>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-5">
      <div class="text-sm text-slate-500">Merchant Favorit</div>
      <div class="mt-2 text-3xl font-extrabold">{{ $favoriteMerchantName }}</div>
    </div>
  </div>

  @if($recentOrders->count() > 0)
  <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6">
    <div class="flex items-center justify-between mb-4">
      <div class="font-bold text-lg" style="color: #3E3F29">Pesanan Terbaru</div>
      <a href="{{ route('customer.orders.index') }}" class="text-sm font-medium" style="color: #7D8D86">
        Lihat semua <i data-lucide="arrow-right" class="w-4 h-4 inline"></i>
      </a>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="border-b border-slate-200">
            <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Order No</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Merchant</th>
            <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Tanggal</th>
            <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Total</th>
            <th class="text-center py-3 px-4 text-sm font-semibold text-slate-600">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($recentOrders as $order)
            <tr class="border-b border-slate-100">
              <td class="py-3 px-4 font-medium" style="color: #3E3F29">{{ $order->order_no }}</td>
              <td class="py-3 px-4 text-slate-600">{{ $order->merchant->company_name ?? '-' }}</td>
              <td class="py-3 px-4 text-slate-600">{{ $order->created_at->format('d M Y') }}</td>
              <td class="py-3 px-4 text-right font-semibold" style="color: #3E3F29">Rp {{ number_format($order->total,0,',','.') }}</td>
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
  </div>
  @endif

  <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-5 flex items-center justify-between gap-4">
    <div>
      <div class="font-bold">Mulai Pesan</div>
      <div class="text-sm text-slate-600">Cari katering berdasarkan kota/kategori menu.</div>
    </div>
    <a href="{{ route('customer.merchants.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-slate-900 text-white font-semibold">
      <i data-lucide="search" class="w-4 h-4"></i>
      Cari Katering
    </a>
  </div>
@endsection
