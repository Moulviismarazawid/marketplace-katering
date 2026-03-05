@extends('layouts.app')

@php
  $pageTitle = 'Banner Landing';
  $pageSubtitle = 'Kelola banner untuk halaman publik.';
@endphp

@section('content')
  <div class="max-w-6xl space-y-6">

    <div class="rounded-3xl border border-slate-200 bg-white p-5 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
      <form method="GET" class="flex-1">
        <div class="flex gap-2">
          <input name="q" value="{{ request('q') }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200" placeholder="Cari title...">
          <button class="px-4 py-3 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50 inline-flex items-center gap-2">
            <i data-lucide="search" class="w-4 h-4"></i>
            Cari
          </button>
        </div>
      </form>

      <a href="{{ route('admin.banners.create') }}" class="px-4 py-3 rounded-2xl text-white font-semibold inline-flex items-center justify-center gap-2" style="background: rgb(146,26,64)" onmouseover="this.style.background='rgb(199,91,122)'" onmouseout="this.style.background='rgb(146,26,64)'">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Banner
      </a>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-slate-500 border-b">
            <th class="py-3 px-4">Preview</th>
            <th class="py-3 px-4">Info</th>
            <th class="py-3 px-4">Link</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $b)
            @php
              $img = $b->image_path ? asset('storage/'.$b->image_path) : null;
            @endphp
            <tr class="border-b align-top">
              <td class="py-3 px-4 w-[220px]">
                <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50">
                  <div class="aspect-[16/7] bg-slate-100 relative">
                    @if($img)
                      <img src="{{ $img }}" class="absolute inset-0 w-full h-full object-cover" alt="">
                    @else
                      <div class="absolute inset-0 grid place-items-center text-slate-400">
                        <i data-lucide="image" class="w-8 h-8"></i>
                      </div>
                    @endif
                  </div>
                </div>
              </td>

              <td class="py-3 px-4">
                <div class="font-extrabold">{{ $b->title }}</div>
                @if($b->subtitle)
                  <div class="text-sm text-slate-600 mt-1">{{ $b->subtitle }}</div>
                @endif
                <div class="text-xs text-slate-500 mt-2">
                  Sort: <span class="font-semibold">{{ $b->sort_order }}</span> •
                  Updated: {{ optional($b->updated_at)->format('d-m-Y H:i') }}
                </div>
              </td>

              <td class="py-3 px-4">
                @if($b->link_url)
                  <a href="{{ $b->link_url }}" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 font-semibold">
                    <i data-lucide="link" class="w-4 h-4"></i>
                    Open
                  </a>
                @else
                  <span class="text-slate-400">-</span>
                @endif
              </td>

              <td class="py-3 px-4">
                <form method="POST" action="{{ route('admin.banners.toggle', $b) }}" class="inline-flex items-center gap-3">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="relative inline-flex h-8 w-14 items-center rounded-full border transition {{ $b->is_active ? 'bg-emerald-600 border-emerald-600' : 'bg-slate-200 border-slate-200' }}" title="Klik untuk {{ $b->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                    <span class="inline-block h-6 w-6 transform rounded-full bg-white transition {{ $b->is_active ? 'translate-x-7' : 'translate-x-1' }}"></span>
                  </button>
                  <span class="text-xs font-extrabold px-3 py-1 rounded-full {{ $b->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                    {{ $b->is_active ? 'ACTIVE' : 'INACTIVE' }}
                  </span>
                </form>
              </td>

              <td class="py-3 px-4 text-right">
                <div class="flex flex-col sm:flex-row gap-2 justify-end">
                  <a href="{{ route('admin.banners.edit', $b) }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 font-semibold">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                    Edit
                  </a>

                  <button type="button" class="btnDelete inline-flex items-center gap-2 px-3 py-2 rounded-xl text-white font-semibold bg-rose-600 hover:bg-rose-700" data-action="{{ route('admin.banners.destroy', $b) }}" data-title="{{ $b->title }}">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                    Hapus
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-12 text-center text-slate-600">Belum ada banner.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div>{{ $rows->links() }}</div>
  </div>

  <div id="deleteModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative mx-auto mt-24 w-[95%] max-w-lg rounded-3xl bg-white border border-slate-200 shadow-xl">
      <div class="p-6 border-b border-slate-200 flex items-center justify-between">
        <div>
          <div class="font-extrabold text-lg">Hapus Banner</div>
          <div id="deleteSub" class="text-sm text-slate-500"></div>
        </div>
        <button id="btnCloseDelete" class="p-2 rounded-xl border border-slate-200 hover:bg-slate-50">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="deleteForm" method="POST" action="">
        @csrf
        @method('DELETE')
        <div class="p-6 space-y-3">
          <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">Banner akan dihapus permanen.</div>
          <div class="flex items-center justify-end gap-2 pt-2">
            <button type="button" id="btnCancelDelete" class="px-4 py-2 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">Batal</button>
            <button class="px-4 py-2 rounded-2xl text-white font-semibold inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
              Hapus
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    const dModal = document.getElementById('deleteModal');
    const dForm = document.getElementById('deleteForm');
    const dSub = document.getElementById('deleteSub');
    const openDelete = (actionUrl, title) => { dForm.setAttribute('action', actionUrl); dSub.textContent = title ? `Banner: ${title}` : ''; dModal.classList.remove('hidden'); };
    const closeDelete = () => dModal.classList.add('hidden');
    document.querySelectorAll('.btnDelete').forEach(btn => btn.addEventListener('click', () => openDelete(btn.dataset.action, btn.dataset.title)));
    document.getElementById('btnCloseDelete').addEventListener('click', closeDelete);
    document.getElementById('btnCancelDelete').addEventListener('click', closeDelete);
    document.querySelectorAll('form[action*="/toggle"]').forEach(f => f.addEventListener('submit', () => { const btn = f.querySelector('button[type="submit"]'); if (btn) btn.disabled = true; }));
    lucide.createIcons();
  </script>
@endsection
