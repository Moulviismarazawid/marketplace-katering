@extends('layouts.app')

@php
  $title = 'Menu';
  $pageTitle = 'Menu Makanan';
  $pageSubtitle = 'Tambah dan kelola menu katering kamu.';
@endphp

@section('content')
  <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <form class="flex gap-2 w-full lg:max-w-md" method="GET" action="{{ route('merchant.menu.index') }}">
      <div class="relative w-full">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
          <i data-lucide="search" class="w-4 h-4"></i>
        </span>
        <input name="q" value="{{ $q }}"
               class="w-full rounded-2xl border border-slate-200 bg-white pl-11 pr-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
               placeholder="Cari menu...">
      </div>
      <button class="px-4 py-3 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">
        Filter
      </button>
    </form>

    <a href="{{ route('merchant.menu.create') }}"
       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-slate-900 text-white font-semibold">
      <i data-lucide="plus" class="w-4 h-4"></i>
      Tambah Menu
    </a>
  </div>

  <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($rows as $r)
      <div class="rounded-3xl border border-slate-200 bg-white overflow-hidden">
        <div class="aspect-[16/10] bg-slate-100">
          @if($r->photo_path)
            <img src="{{ asset('storage/'.$r->photo_path) }}" class="w-full h-full object-cover" alt="">
          @else
            <div class="w-full h-full grid place-items-center text-slate-400">
              <i data-lucide="image" class="w-10 h-10"></i>
            </div>
          @endif
        </div>

        <div class="p-5">
          <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
              <div class="font-extrabold truncate">{{ $r->name }}</div>
              <div class="text-xs text-slate-500 mt-1">
                {{ $r->category ? strtoupper($r->category) : 'TANPA KATEGORI' }}
              </div>
            </div>
            <span class="shrink-0 text-xs font-bold px-3 py-1 rounded-full {{ $r->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
              {{ $r->is_active ? 'AKTIF' : 'NONAKTIF' }}
            </span>
          </div>

          <div class="mt-3 text-sm text-slate-600 line-clamp-2">
            {{ $r->description ?: '—' }}
          </div>

          <div class="mt-4 flex items-center justify-between">
            <div class="font-extrabold">
              Rp {{ number_format($r->price, 0, ',', '.') }}
            </div>

            <div class="flex items-center gap-2">
              <a href="{{ route('merchant.menu.edit', $r) }}"
                 class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-semibold">
                <i data-lucide="pencil" class="w-4 h-4"></i>
                Edit
              </a>

              <form method="POST" action="{{ route('merchant.menu.destroy', $r) }}"
                    onsubmit="return confirm('Hapus menu ini?')">
                @csrf
                @method('DELETE')
                <button class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-sm font-semibold text-rose-700">
                  <i data-lucide="trash-2" class="w-4 h-4"></i>
                  Hapus
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="sm:col-span-2 lg:col-span-3">
        <div class="rounded-3xl border border-slate-200 bg-white p-10 text-center">
          <div class="mx-auto w-14 h-14 rounded-2xl bg-slate-100 grid place-items-center text-slate-500">
            <i data-lucide="utensils" class="w-7 h-7"></i>
          </div>
          <div class="mt-4 font-extrabold text-lg">Belum ada menu</div>
          <div class="text-sm text-slate-600 mt-1">Tambahkan menu pertama agar customer bisa pesan.</div>
          <a href="{{ route('merchant.menu.create') }}"
             class="mt-5 inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-slate-900 text-white font-semibold">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Menu
          </a>
        </div>
      </div>
    @endforelse
  </div>

  <div class="mt-6">
    {{ $rows->links() }}
  </div>
@endsection