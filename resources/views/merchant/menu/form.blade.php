@extends('layouts.app')

@php
  $isEdit = $mode === 'edit';
  $title = $isEdit ? 'Edit Menu' : 'Tambah Menu';
  $pageTitle = $isEdit ? 'Edit Menu' : 'Tambah Menu';
  $pageSubtitle = 'Isi detail menu, harga, dan foto (opsional).';
@endphp

@section('content')
  <div class="max-w-3xl">
    <form method="POST"
          action="{{ $isEdit ? route('merchant.menu.update', $item) : route('merchant.menu.store') }}"
          enctype="multipart/form-data"
          class="rounded-3xl border border-slate-200 bg-white p-6">
      @csrf
      @if($isEdit) @method('PUT') @endif

      <div class="grid gap-4">
        {{-- Nama --}}
        <div>
          <label class="text-sm font-semibold text-slate-700">Nama Menu</label>
          <input name="name" type="text" value="{{ old('name', $item->name) }}"
                 class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
                 placeholder="Contoh: Paket Ayam Geprek">
          @error('name') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
        </div>

        {{-- Harga + Kategori --}}
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="text-sm font-semibold text-slate-700">Harga (Rp)</label>
            <input name="price" type="number" min="0" value="{{ old('price', $item->price) }}"
                   class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
                   placeholder="18000">
            @error('price') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
          </div>

          <div>
            <label class="text-sm font-semibold text-slate-700">Kategori (opsional)</label>
            <input name="category" type="text" value="{{ old('category', $item->category) }}"
                   class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
                   placeholder="nasi / vegetarian / diet">
            @error('category') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
          </div>
        </div>

        {{-- Deskripsi --}}
        <div>
          <label class="text-sm font-semibold text-slate-700">Deskripsi</label>
          <textarea name="description" rows="4"
                    class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
                    placeholder="Isi deskripsi menu...">{{ old('description', $item->description) }}</textarea>
          @error('description') <div class="mt-1 text-sm text-rose-600">{{ $message }}</div> @enderror
        </div>

        {{-- Foto --}}
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
          <div class="flex items-start gap-4">
            <div class="w-28 h-20 rounded-2xl bg-white border border-slate-200 overflow-hidden grid place-items-center text-slate-400">
              @if($isEdit && $item->photo_path)
                <img src="{{ asset('storage/'.$item->photo_path) }}" class="w-full h-full object-cover" alt="">
              @else
                <i data-lucide="image" class="w-8 h-8"></i>
              @endif
            </div>

            <div class="flex-1">
              <div class="font-semibold">Foto Menu (opsional)</div>
              <div class="text-sm text-slate-600 mt-1">Format: JPG/PNG/WEBP, max 2MB.</div>

              <input name="photo" type="file" accept="image/*"
                     class="mt-3 block w-full text-sm text-slate-600
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-xl file:border-0
                            file:text-sm file:font-semibold
                            file:bg-slate-900 file:text-white
                            hover:file:bg-slate-800">
              @error('photo') <div class="mt-2 text-sm text-rose-600">{{ $message }}</div> @enderror
            </div>
          </div>
        </div>

        {{-- Status aktif --}}
        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
          <div>
            <div class="font-semibold">Aktifkan Menu</div>
            <div class="text-sm text-slate-500">Jika nonaktif, menu tidak tampil ke customer.</div>
          </div>

          <label class="inline-flex items-center cursor-pointer select-none">
            <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                   {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
            <span class="relative h-7 w-12 rounded-full bg-slate-200 transition-colors duration-200
                        peer-checked:bg-slate-900
                        after:content-[''] after:absolute after:top-1 after:left-1
                        after:h-5 after:w-5 after:bg-white after:rounded-full
                        after:transition-transform after:duration-200
                        peer-checked:after:translate-x-5">
            </span>
          </label>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
          <a href="{{ route('merchant.menu.index') }}"
             class="px-4 py-2 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">
            Kembali
          </a>

          <button class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-slate-900 text-white font-semibold">
            <i data-lucide="save" class="w-4 h-4"></i>
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
          </button>
        </div>
      </div>
    </form>
  </div>
@endsection