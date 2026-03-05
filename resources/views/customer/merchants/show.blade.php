@extends('layouts.app')

@php
  $title = $merchant->company_name;
  $pageTitle = $merchant->company_name;
  $pageSubtitle = ($merchant->city ? $merchant->city.' • ' : '') . ($merchant->phone ?? '');
@endphp

@section('content')
  <div class="grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2">
      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="font-extrabold text-lg">Deskripsi</div>
        <div class="mt-2 text-sm text-slate-700">
          {{ $merchant->description ?: '—' }}
        </div>
      </div>

      <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
          <div class="font-extrabold text-lg">Menu Aktif</div>
          <a href="{{ route('customer.checkout.create', $merchant) }}"
             class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-slate-900 text-white font-semibold">
            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            Pesan
          </a>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
          @forelse($menus as $r)
            <div class="rounded-3xl border border-slate-200 overflow-hidden">
              <div class="aspect-[16/10] bg-slate-100">
                @if($r->photo_path)
                  <img src="{{ asset('storage/'.$r->photo_path) }}" class="w-full h-full object-cover" alt="">
                @else
                  <div class="w-full h-full grid place-items-center text-slate-400">
                    <i data-lucide="image" class="w-10 h-10"></i>
                  </div>
                @endif
              </div>
              <div class="p-4">
                <div class="font-extrabold">{{ $r->name }}</div>
                <div class="text-xs text-slate-500 mt-1">{{ $r->category ? strtoupper($r->category) : 'TANPA KATEGORI' }}</div>
                <div class="mt-2 text-sm text-slate-600">{{ $r->description ?: '—' }}</div>
                <div class="mt-3 font-extrabold">Rp {{ number_format($r->price, 0, ',', '.') }}</div>
              </div>
            </div>
          @empty
            <div class="sm:col-span-2 text-sm text-slate-600">Belum ada menu aktif.</div>
          @endforelse
        </div>
      </div>
    </div>

    <div class="lg:col-span-1">
      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="font-extrabold">Info</div>
        <div class="mt-3 space-y-2 text-sm text-slate-700">
          <div class="flex items-center gap-2">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            <span>{{ $merchant->city ?? '-' }}</span>
          </div>
          <div class="flex items-center gap-2">
            <i data-lucide="phone" class="w-4 h-4"></i>
            <span>{{ $merchant->phone ?? '-' }}</span>
          </div>
        </div>

        <a href="{{ route('customer.checkout.create', $merchant) }}"
           class="mt-5 w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-slate-900 text-white font-semibold">
          <i data-lucide="shopping-cart" class="w-4 h-4"></i>
          Pesan Sekarang
        </a>
      </div>
    </div>
  </div>
@endsection