@extends('layouts.app')

@php
  $title = 'Profil Merchant';
  $pageTitle = 'Profil Merchant';
  $pageSubtitle = 'Lengkapi data katering kamu agar mudah ditemukan kantor.';
@endphp

@section('content')
  <div class="max-w-3xl">
    <form method="POST" action="{{ route('merchant.profile.update') }}"
          class="rounded-3xl border bg-white p-6" style="border-color: #BCA88D">
      @csrf
      @method('PUT')

      <div class="grid gap-4">
        <div>
          <label class="text-sm font-semibold" style="color: #3E3F29">Nama Perusahaan</label>
          <input type="text" name="company_name"
                 value="{{ old('company_name', $merchant->company_name) }}"
                 class="mt-2 w-full rounded-2xl border px-4 py-3 outline-none focus:ring-2"
                 style="border-color: #BCA88D; color: #3E3F29; background: #F1F0E4; --tw-ring-color: #7D8D86"
                 placeholder="Contoh: Katering Nusantara">
          @error('company_name')
            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
          @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="text-sm font-semibold" style="color: #3E3F29">Kota</label>
            <input type="text" name="city"
                   value="{{ old('city', $merchant->city) }}"
                   class="mt-2 w-full rounded-2xl border px-4 py-3 outline-none focus:ring-2"
                   style="border-color: #BCA88D; color: #3E3F29; background: #F1F0E4; --tw-ring-color: #7D8D86"
                   placeholder="Bandar Lampung">
            @error('city')
              <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
            @enderror
          </div>

          <div>
            <label class="text-sm font-semibold" style="color: #3E3F29">Telepon/WhatsApp</label>
            <input type="text" name="phone"
                   value="{{ old('phone', $merchant->phone) }}"
                   class="mt-2 w-full rounded-2xl border px-4 py-3 outline-none focus:ring-2"
                   style="border-color: #BCA88D; color: #3E3F29; background: #F1F0E4; --tw-ring-color: #7D8D86"
                   placeholder="08xxxxxxxxxx">
            @error('phone')
              <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
            @enderror
          </div>
        </div>

        <div>
          <label class="text-sm font-semibold" style="color: #3E3F29">Alamat</label>
          <textarea name="address" rows="3"
                    class="mt-2 w-full rounded-2xl border px-4 py-3 outline-none focus:ring-2"
                    style="border-color: #BCA88D; color: #3E3F29; background: #F1F0E4; --tw-ring-color: #7D8D86"
                    placeholder="Alamat lengkap...">{{ old('address', $merchant->address) }}</textarea>
          @error('address')
            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="text-sm font-semibold" style="color: #3E3F29">Deskripsi</label>
          <textarea name="description" rows="4"
                    class="mt-2 w-full rounded-2xl border px-4 py-3 outline-none focus:ring-2"
                    style="border-color: #BCA88D; color: #3E3F29; background: #F1F0E4; --tw-ring-color: #7D8D86"
                    placeholder="Contoh: Melayani katering harian kantor, minimal order 20 porsi...">{{ old('description', $merchant->description) }}</textarea>
          @error('description')
            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
          @enderror
        </div>

        <div class="flex items-center justify-between rounded-2xl border px-4 py-3" style="border-color: #BCA88D; background: #F1F0E4">
          <div>
            <div class="font-semibold" style="color: #3E3F29">Aktifkan Merchant</div>
            <div class="text-sm" style="color: #7D8D86">Jika nonaktif, merchant tidak tampil di pencarian.</div>
          </div>

          <div class="flex items-center gap-3">
            <span class="text-sm font-medium" style="color: #7D8D86" id="toggle-label-text">{{ old('is_active', $merchant->is_active) ? 'Aktif' : 'Nonaktif' }}</span>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" name="is_active" value="1" id="is_active_toggle"
                     class="sr-only peer"
                     {{ old('is_active', $merchant->is_active) ? 'checked' : '' }}>
              <div class="w-14 h-8 bg-[#BCA88D] peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-7 after:w-7 after:transition-all peer-checked:bg-[#3E3F29]"></div>
            </label>
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
          <a href="{{ route('merchant.dashboard') }}"
             class="px-4 py-2 rounded-2xl border font-semibold hover:bg-slate-50"
             style="border-color: #7D8D86; color: #7D8D86">
            Kembali
          </a>

          <button type="submit"
                  class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl font-semibold text-white"
                  style="background: #3E3F29"
                  onmouseover="this.style.background='#7D8D86'"
                  onmouseout="this.style.background='#3E3F29'">
            <i data-lucide="save" class="w-4 h-4"></i>
            Simpan
          </button>
        </div>
      </div>
    </form>
  </div>

  <script>
    lucide.createIcons();

    const toggle = document.getElementById('is_active_toggle');
    const labelText = document.getElementById('toggle-label-text');
    
    toggle.addEventListener('change', function() {
      labelText.textContent = this.checked ? 'Aktif' : 'Nonaktif';
    });
  </script>
@endsection
