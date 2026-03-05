@extends('layouts.app')

@php
  $title = 'Orders';
  $pageTitle = 'Orders Masuk';
  $pageSubtitle = 'Pantau pesanan dari kantor dan ubah status.';
@endphp

@section('content')
  <form method="GET" action="{{ route('merchant.orders.index') }}"
        class="rounded-3xl border border-slate-200 bg-white p-5">
    <div class="grid gap-3 md:grid-cols-4">
      <input name="q" value="{{ $q }}"
             class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
             placeholder="Cari order no / nama kantor...">

      <select name="status"
              class="rounded-2xl border border-slate-200 px-4 py-3 bg-white outline-none focus:ring-2 focus:ring-slate-200">
        <option value="">Semua Status</option>
        @foreach($statusOptions as $st)
          <option value="{{ $st }}" {{ $status===$st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
        @endforeach
      </select>

      <input type="date" name="delivery_date" value="{{ $delivery }}"
             class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200">

      <button class="rounded-2xl bg-slate-900 text-white font-semibold px-5 py-3 inline-flex items-center justify-center gap-2">
        <i data-lucide="filter" class="w-4 h-4"></i>
        Filter
      </button>
    </div>
  </form>

  <div class="mt-6 rounded-3xl border border-slate-200 bg-white overflow-x-auto">
    <table class="w-full text-sm">
      <thead>
        <tr class="text-left text-slate-500 border-b">
          <th class="py-3 px-4">Order</th>
          <th class="py-3 px-4">Kantor</th>
          <th class="py-3 px-4">Delivery</th>
          <th class="py-3 px-4">Status</th>
          <th class="py-3 px-4 text-right">Total</th>
          <th class="py-3 px-4"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($rows as $r)
          <tr class="border-b">
            <td class="py-3 px-4 font-semibold">{{ $r->order_no }}</td>
            <td class="py-3 px-4">{{ $r->customer->office_name ?? '-' }}</td>
            <td class="py-3 px-4">{{ $r->delivery_date->format('d-m-Y') }}</td>
            <td class="py-3 px-4">
              @php
                $badge = match($r->status){
                  'pending' => 'bg-amber-100 text-amber-800',
                  'confirmed' => 'bg-blue-100 text-blue-800',
                  'delivered' => 'bg-indigo-100 text-indigo-800',
                  'completed' => 'bg-emerald-100 text-emerald-800',
                  'rejected','cancelled' => 'bg-rose-100 text-rose-800',
                  default => 'bg-slate-100 text-slate-700'
                };
              @endphp
              <span class="text-xs font-bold px-3 py-1 rounded-full {{ $badge }}">{{ strtoupper($r->status) }}</span>
            </td>
            <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($r->total,0,',','.') }}</td>
            <td class="py-3 px-4 text-right">
              <a href="{{ route('merchant.orders.show', $r) }}"
                 class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 font-semibold">
                <i data-lucide="eye" class="w-4 h-4"></i>
                Detail
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="py-10 text-center text-slate-600">Belum ada order masuk.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-6">
    {{ $rows->links() }}
  </div>
@endsection