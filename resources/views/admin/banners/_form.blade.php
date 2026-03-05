<div class="rounded-3xl border border-slate-200 bg-white p-6 space-y-5">
  <div class="grid gap-5">
    <div>
      <label class="block text-sm font-bold mb-2">Judul Banner</label>
      <input type="text" name="title" value="{{ old('title', $banner->title ?? '') }}"
        class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
        placeholder="Contoh: Promo Minggu Ini" required>
      @error('title')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label class="block text-sm font-bold mb-2">Subtitle</label>
      <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle ?? '') }}"
        class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
        placeholder="Contoh: Diskon 50% untuk semua menu">
      @error('subtitle')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label class="block text-sm font-bold mb-2">Link URL</label>
      <input type="url" name="link_url" value="{{ old('link_url', $banner->link_url ?? '') }}"
        class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
        placeholder="https://example.com/promo">
      @error('link_url')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label class="block text-sm font-bold mb-2">Urutan Tampilan</label>
      <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
        class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
        placeholder="0" min="0">
      @error('sort_order')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label class="block text-sm font-bold mb-2">Gambar Banner</label>
      
      @if(isset($banner) && $banner->image_path)
        <div class="mb-3">
          <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 inline-block">
            <div class="aspect-[16/7] bg-slate-100 relative w-[320px]">
              <img src="{{ asset('storage/'.$banner->image_path) }}" 
                class="absolute inset-0 w-full h-full object-cover" alt="">
            </div>
          </div>
        </div>
      @endif
      
      <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
        class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-slate-100 file:text-sm file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
      <p class="text-xs text-slate-500 mt-1">Format: JPG, JPEG, PNG, WebP. Maks: 3MB.</p>
      @error('image')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
      @enderror
    </div>

    @if(isset($banner) && $banner->image_path)
    <div class="flex items-center gap-2">
      <input type="checkbox" name="remove_image" id="remove_image" value="1"
        class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-slate-200">
      <label for="remove_image" class="text-sm">Hapus gambar yang ada</label>
    </div>
    @endif

    <div class="flex items-center gap-3">
      <input type="checkbox" name="is_active" id="is_active" value="1"
        {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}
        class="w-5 h-5 rounded border-slate-300 text-slate-900 focus:ring-slate-200">
      <label for="is_active" class="text-sm font-bold">Banner aktif</label>
    </div>
  </div>

  <div class="flex items-center gap-3 pt-4">
    <a href="{{ route('admin.banners.index') }}"
      class="px-6 py-3 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">
      Batal
    </a>
    <button type="submit"
      class="px-6 py-3 rounded-2xl bg-slate-900 text-white font-semibold hover:bg-slate-800 inline-flex items-center gap-2">
      <i data-lucide="save" class="w-4 h-4"></i>
      {{ isset($banner) ? 'Update Banner' : 'Simpan Banner' }}
    </button>
  </div>
</div>
