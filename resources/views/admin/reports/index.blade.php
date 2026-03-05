@extends('layouts.app')

@php
  $pageTitle = 'Reports';
  $pageSubtitle = 'Laporan detail performa marketplace.';
@endphp

@section('content')
  <div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
      <div class="font-extrabold text-lg mb-4" style="color: #3E3F29">Filter Laporan</div>
      
      <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap gap-4 items-end">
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
        <a href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}" class="px-6 py-2.5 rounded-xl font-semibold text-white" style="background: #3E3F29">
          Export CSV
        </a>
      </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500 font-medium">GMV</div>
        <div class="mt-2 text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($summary['gmv'],0,',','.') }}</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500 font-medium">Fee Marketplace</div>
        <div class="mt-2 text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($summary['fee'],0,',','.') }}</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500 font-medium">Net Income</div>
        <div class="mt-2 text-2xl font-extrabold" style="color: #3E3F29">Rp {{ number_format($summary['net'],0,',','.') }}</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-5">
        <div class="text-sm text-slate-500 font-medium">Jumlah Order</div>
        <div class="mt-2 text-2xl font-extrabold" style="color: #3E3F29">{{ $summary['count'] }}</div>
      </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
      <div class="font-extrabold text-lg mb-4" style="color: #3E3F29">Breakdown per Merchant</div>
      
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead>
            <tr class="border-b border-slate-200">
              <th class="text-left py-3 px-4 text-sm font-semibold text-slate-600">Merchant</th>
              <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Total Penjualan</th>
              <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Fee</th>
              <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Net Income</th>
              <th class="text-right py-3 px-4 text-sm font-semibold text-slate-600">Jumlah Order</th>
            </tr>
          </thead>
          <tbody>
            @forelse($merchants as $m)
              <tr class="border-b border-slate-100">
                <td class="py-3 px-4 font-medium" style="color: #3E3F29">{{ $m->company_name }}</td>
                <td class="py-3 px-4 text-right font-semibold" style="color: #3E3F29">Rp {{ number_format($m->gmv,0,',','.') }}</td>
                <td class="py-3 px-4 text-right" style="color: #DC2626">Rp {{ number_format($m->fee,0,',','.') }}</td>
                <td class="py-3 px-4 text-right" style="color: #059669">Rp {{ number_format($m->net,0,',','.') }}</td>
                <td class="py-3 px-4 text-right">{{ $m->order_count }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-8 text-center text-slate-500">Tidak ada data</td>
              </tr>
            @endforelse
          </tbody>
          @if($merchants->count() > 0)
            <tfoot>
              <tr class="bg-slate-50 font-bold">
                <td class="py-3 px-4" style="color: #3E3F29">TOTAL</td>
                <td class="py-3 px-4 text-right" style="color: #3E3F29">Rp {{ number_format($merchants->sum('gmv'),0,',','.') }}</td>
                <td class="py-3 px-4 text-right" style="color: #DC2626">Rp {{ number_format($merchants->sum('fee'),0,',','.') }}</td>
                <td class="py-3 px-4 text-right" style="color: #059669">Rp {{ number_format($merchants->sum('net'),0,',','.') }}</td>
                <td class="py-3 px-4 text-right">{{ $merchants->sum('order_count') }}</td>
              </tr>
            </tfoot>
          @endif
        </table>
      </div>
    </div>
  </div>
@endsection
