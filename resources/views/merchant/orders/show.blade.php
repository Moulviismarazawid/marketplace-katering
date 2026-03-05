@extends('layouts.app')

@php
  $title = 'Order '.$order->order_no;
  $pageTitle = 'Detail Order';
  $pageSubtitle = $order->order_no.' • '.$order->delivery_date->format('d-m-Y');
@endphp

@section('content')
  <div class="max-w-5xl grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2">
      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-start justify-between gap-4">
          <div>
            <div class="text-sm text-slate-500">Kantor</div>
            <div class="font-extrabold text-lg">{{ $order->customer->office_name ?? '-' }}</div>
            <div class="text-sm text-slate-600 mt-1">{{ $order->customer->phone ?? '' }}</div>
          </div>

          @php
            $badge = match($order->status){
              'pending' => 'bg-amber-100 text-amber-800',
              'confirmed' => 'bg-blue-100 text-blue-800',
              'delivered' => 'bg-indigo-100 text-indigo-800',
              'completed' => 'bg-emerald-100 text-emerald-800',
              'rejected','cancelled' => 'bg-rose-100 text-rose-800',
              default => 'bg-slate-100 text-slate-700'
            };
          @endphp
          <span class="text-xs font-bold px-3 py-1 rounded-full {{ $badge }}">{{ strtoupper($order->status) }}</span>
        </div>

        @if($order->notes)
          <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="text-sm font-semibold">Catatan</div>
            <div class="text-sm text-slate-700 mt-1">{{ $order->notes }}</div>
          </div>
        @endif

        <div class="mt-6 overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="text-left text-slate-500 border-b">
                <th class="py-2">Menu</th>
                <th class="py-2">Harga</th>
                <th class="py-2">Qty</th>
                <th class="py-2 text-right">Total</th>
              </tr>
            </thead>
            <tbody>
              @foreach($order->items as $it)
                <tr class="border-b">
                  <td class="py-3 font-semibold">{{ $it->menu_name_snapshot }}</td>
                  <td class="py-3">Rp {{ number_format($it->price_snapshot,0,',','.') }}</td>
                  <td class="py-3">{{ $it->qty }}</td>
                  <td class="py-3 text-right font-semibold">Rp {{ number_format($it->line_total,0,',','.') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="mt-5 flex items-center justify-end">
          <div class="w-full sm:w-80 space-y-2 text-sm">
            <div class="flex items-center justify-between">
              <span class="text-slate-600">Subtotal</span>
              <span class="font-semibold">Rp {{ number_format($order->subtotal,0,',','.') }}</span>
            </div>
            <div class="flex items-center justify-between">
              <span class="text-slate-600">Total</span>
              <span class="font-extrabold text-base">Rp {{ number_format($order->total,0,',','.') }}</span>
            </div>
          </div>
        </div>
      </div>

      {{-- Link Invoice --}}
      @if($order->invoice)
        <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6 flex items-center justify-between">
          <div>
            <div class="text-sm text-slate-500">Invoice</div>
            <div class="font-extrabold">{{ $order->invoice->invoice_no }}</div>
            <div class="text-sm text-slate-600">Status: {{ strtoupper($order->invoice->status) }}</div>
          </div>
          <a href="{{ route('merchant.invoices.show', $order->invoice) }}"
             class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-slate-900 text-white font-semibold">
            <i data-lucide="receipt" class="w-4 h-4"></i>
            Lihat Invoice
          </a>
        </div>
      @endif
    </div>

    {{-- Panel status --}}
    <div class="lg:col-span-1">
      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="font-extrabold">Update Status</div>
        <div class="text-sm text-slate-600 mt-1">Ikuti alur status agar rapi.</div>

        <div class="mt-4 space-y-2 text-sm">
          <div class="flex items-center justify-between">
            <span class="text-slate-500">Current</span>
            <span class="font-semibold">{{ strtoupper($order->status) }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-slate-500">Delivery</span>
            <span class="font-semibold">{{ $order->delivery_date->format('d-m-Y') }}</span>
          </div>
        </div>

        <form class="mt-5 space-y-2" method="POST" action="{{ route('merchant.orders.status', $order) }}">
          @csrf
          <select name="status" class="w-full rounded-2xl border border-slate-200 px-4 py-3 bg-white">
            {{-- opsi menyesuaikan status sekarang (biar user gak milih yg gak mungkin) --}}
            @php
              $options = match($order->status){
                'pending' => ['confirmed'=>'CONFIRMED','rejected'=>'REJECTED','cancelled'=>'CANCELLED'],
                'confirmed' => ['delivered'=>'DELIVERED','cancelled'=>'CANCELLED'],
                'delivered' => ['completed'=>'COMPLETED'],
                default => []
              };
            @endphp

            @if(empty($options))
              <option value="">Tidak ada aksi</option>
            @else
              <option value="" selected>Pilih status...</option>
              @foreach($options as $k=>$label)
                <option value="{{ $k }}">{{ $label }}</option>
              @endforeach
            @endif
          </select>

          <button class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-slate-900 text-white font-semibold {{ empty($options) ? 'opacity-50 pointer-events-none' : '' }}">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
            Update
          </button>
        </form>

        <a href="{{ route('merchant.orders.index') }}"
           class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          Kembali
        </a>
      </div>
    </div>
  </div>
@endsection