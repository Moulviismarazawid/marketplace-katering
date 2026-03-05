@extends('layouts.app')

@php
  $title = 'Cari Katering';
  $pageTitle = 'Cari Katering';
  $pageSubtitle = 'Filter berdasarkan kota, kategori, atau nama katering.';
@endphp

@section('content')
  <form method="GET" action="{{ route('customer.merchants.index') }}"
        class="rounded-3xl border border-slate-200 bg-white p-5">
    <div class="grid gap-3 md:grid-cols-4">
      <input name="q" value="{{ $q }}"
             class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
             placeholder="Nama katering...">

      <input name="city" value="{{ $city }}"
             class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
             placeholder="Kota...">

      <input name="category" value="{{ $category }}"
             class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
             placeholder="Kategori (nasi/diet/...)">

      <button class="rounded-2xl bg-slate-900 text-white font-semibold px-5 py-3 inline-flex items-center justify-center gap-2">
        <i data-lucide="search" class="w-4 h-4"></i>
        Cari
      </button>
    </div>
  </form>

  <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($rows as $m)
      <a href="{{ route('customer.merchants.show', $m) }}"
         class="rounded-3xl border border-slate-200 bg-white p-5 hover:bg-slate-50 transition">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <div class="font-extrabold truncate">{{ $m->company_name }}</div>
            <div class="text-sm text-slate-600 mt-1">
              <span class="inline-flex items-center gap-2">
                <i data-lucide="map-pin" class="w-4 h-4"></i>
                {{ $m->city ?? '-' }}
              </span>
            </div>
          </div>
          <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-700 shrink-0">
            {{ (int)$m->active_menu_count }} menu
          </span>
        </div>

        <div class="mt-3 text-sm text-slate-600">
          {{ $m->description ? \Illuminate\Support\Str::limit($m->description, 90) : '—' }}
        </div>

        <div class="mt-4 inline-flex items-center gap-2 text-sm font-semibold">
          Lihat Menu
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </div>
      </a>
    @empty
      <div class="sm:col-span-2 lg:col-span-3">
        <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center">
          <div class="font-extrabold text-lg">Tidak ada merchant ditemukan</div>
          <div class="text-sm text-slate-600 mt-1">Coba ganti filter pencarian.</div>
        </div>
      </div>
    @endforelse
  </div>

  <div class="mt-6">
    {{ $rows->links() }}
  </div>
@endsection