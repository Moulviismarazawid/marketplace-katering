@extends('layouts.app')

@php
  $title = 'Checkout';
  $pageTitle = 'Checkout';
  $pageSubtitle = 'Merchant: '.$merchant->company_name;
@endphp

@section('content')
  <div class="max-w-4xl">
    <form method="POST" action="{{ route('customer.checkout.store') }}"
          class="rounded-3xl border border-slate-200 bg-white p-6">
      @csrf

      <input type="hidden" name="merchant_id" value="{{ $merchant->id }}">

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label class="text-sm font-semibold text-slate-700">Tanggal Pengiriman</label>
          <input type="date" name="delivery_date" value="{{ old('delivery_date') }}"
                 class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200">
          @error('delivery_date') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
        </div>

        <div>
          <label class="text-sm font-semibold text-slate-700">Catatan (opsional)</label>
          <input type="text" name="notes" value="{{ old('notes') }}"
                 class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
                 placeholder="Contoh: tanpa pedas, jam 12:00">
          @error('notes') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="mt-6">
        <div class="font-extrabold text-lg">Pilih Menu & Qty</div>
        <div class="text-sm text-slate-600 mt-1">Isi qty, biarkan 0 jika tidak dipesan.</div>

        <div class="mt-4 space-y-3">
          @foreach($menus as $r)
            <div class="rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center gap-4">
              <div class="w-full sm:w-20 sm:h-14 rounded-2xl bg-slate-100 overflow-hidden grid place-items-center text-slate-400 shrink-0">
                @if($r->photo_path)
                  <img src="{{ asset('storage/'.$r->photo_path) }}" class="w-full h-full object-cover" alt="">
                @else
                  <i data-lucide="image" class="w-6 h-6"></i>
                @endif
              </div>

              <div class="min-w-0 flex-1">
                <div class="font-extrabold truncate">{{ $r->name }}</div>
                <div class="text-sm text-slate-600">Rp {{ number_format($r->price, 0, ',', '.') }}</div>
                <div class="text-xs text-slate-500">{{ $r->category ? strtoupper($r->category) : 'TANPA KATEGORI' }}</div>
              </div>

              <div class="flex items-center gap-2">
                <label class="text-sm font-semibold text-slate-700">Qty</label>
                <input type="number" min="0" name="qty[{{ $r->id }}]"
                       value="{{ old('qty.'.$r->id, 0) }}"
                       class="w-28 rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200">
              </div>
            </div>
          @endforeach
        </div>

        @error('qty') <div class="mt-2 text-sm text-rose-600">{{ $message }}</div> @enderror
      </div>

      <div class="mt-6 flex items-center justify-end gap-3">
        <a href="{{ route('customer.merchants.show', $merchant) }}"
           class="px-4 py-2 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">
          Kembali
        </a>

        <button class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-slate-900 text-white font-semibold">
          <i data-lucide="check" class="w-4 h-4"></i>
          Buat Order
        </button>
      </div>
    </form>
  </div>
@endsection