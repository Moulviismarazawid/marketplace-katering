@extends('layouts.app')

@php
  $pageTitle = 'Merchant Approval';
  $pageSubtitle = 'Approve / suspend merchant agar bisa tampil di landing.';
@endphp

@section('content')
  <div class="max-w-6xl space-y-6">

    <form method="GET" action="{{ route('admin.merchants.index') }}" class="rounded-3xl border border-slate-200 bg-white p-5">
      <div class="grid gap-3 md:grid-cols-3">
        <input name="q" value="{{ $q ?? '' }}" class="rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200" placeholder="Cari company / city...">
        <select name="status" class="rounded-2xl border border-slate-200 px-4 py-3 bg-white outline-none focus:ring-2 focus:ring-slate-200">
          @php $st = $status ?? 'pending'; @endphp
          <option value="pending" {{ $st==='pending'?'selected':'' }}>Pending Approval</option>
          <option value="approved" {{ $st==='approved'?'selected':'' }}>Approved</option>
          <option value="suspended" {{ $st==='suspended'?'selected':'' }}>Suspended</option>
          <option value="all" {{ $st==='all'?'selected':'' }}>All</option>
        </select>
        <button class="rounded-2xl text-white font-semibold px-5 py-3 inline-flex items-center justify-center gap-2" style="background: rgb(146,26,64)" onmouseover="this.style.background='rgb(199,91,122)'" onmouseout="this.style.background='rgb(146,26,64)'">
          <i data-lucide="filter" class="w-4 h-4"></i>
          Filter
        </button>
      </div>
    </form>

    <div class="rounded-3xl border border-slate-200 bg-white overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-slate-500 border-b">
            <th class="py-3 px-4">Merchant</th>
            <th class="py-3 px-4">Owner</th>
            <th class="py-3 px-4">City</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4">Approved</th>
            <th class="py-3 px-4 text-right"></th>
          </tr>
        </thead>

        <tbody>
          @forelse($rows as $m)
            @php
              $isApproved = !is_null($m->approved_at) && is_null($m->suspended_at);
              $isSuspended = !is_null($m->suspended_at);
              $badge = $isSuspended ? 'bg-rose-100 text-rose-800' : ($isApproved ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800');
              $label = $isSuspended ? 'SUSPENDED' : ($isApproved ? 'APPROVED' : 'PENDING');
            @endphp

            <tr class="border-b align-top">
              <td class="py-3 px-4">
                <div class="font-extrabold">{{ $m->company_name }}</div>
                <div class="text-xs text-slate-500">{{ $m->phone ?? '' }}</div>
                @if($isSuspended && $m->suspend_reason)
                  <div class="mt-2 text-xs text-rose-700 bg-rose-50 border border-rose-100 rounded-xl p-3">
                    <div class="font-bold">Suspend Reason</div>
                    <div class="mt-1">{{ $m->suspend_reason }}</div>
                  </div>
                @endif
              </td>

              <td class="py-3 px-4">
                <div class="font-semibold">{{ $m->user->name ?? '-' }}</div>
                <div class="text-xs text-slate-500">{{ $m->user->email ?? '-' }}</div>
              </td>

              <td class="py-3 px-4"><span class="text-sm font-semibold">{{ $m->city ?? '-' }}</span></td>

              <td class="py-3 px-4">
                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $badge }}">{{ $label }}</span>
                <div class="mt-2 text-xs text-slate-500">Active: <span class="font-semibold">{{ $m->is_active ? 'YES' : 'NO' }}</span></div>
              </td>

              <td class="py-3 px-4">
                <div class="text-sm font-semibold">{{ $m->approved_at ? $m->approved_at->format('d-m-Y H:i') : '-' }}</div>
                <div class="text-xs text-slate-500">By: {{ $m->approvedByUser->name ?? '-' }}</div>
              </td>

              <td class="py-3 px-4 text-right">
                <div class="flex flex-col sm:flex-row gap-2 justify-end">
                  @if(!$isApproved)
                    <form method="POST" action="{{ route('admin.merchants.approve', $m) }}">
                      @csrf
                      <button class="inline-flex items-center gap-2 px-3 py-2 rounded-xl text-white font-semibold bg-emerald-600 hover:bg-emerald-700">
                        <i data-lucide="badge-check" class="w-4 h-4"></i>
                        Approve
                      </button>
                    </form>
                  @endif

                  @if(!$isSuspended)
                    <button type="button" class="btnSuspend inline-flex items-center gap-2 px-3 py-2 rounded-xl text-white font-semibold bg-rose-600 hover:bg-rose-700" data-action="{{ route('admin.merchants.suspend', $m) }}" data-name="{{ $m->company_name }}">
                      <i data-lucide="ban" class="w-4 h-4"></i>
                      Suspend
                    </button>
                  @else
                    <form method="POST" action="{{ route('admin.merchants.unsuspend', $m) }}">
                      @csrf
                      <button class="inline-flex items-center gap-2 px-3 py-2 rounded-xl text-white font-semibold bg-emerald-600 hover:bg-emerald-700">
                        <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        Unsuspend
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-12 text-center text-slate-600">Tidak ada merchant.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div>{{ $rows->links() }}</div>
  </div>

  <div id="suspendModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative mx-auto mt-24 w-[95%] max-w-lg rounded-3xl bg-white border border-slate-200 shadow-xl">
      <div class="p-6 border-b border-slate-200 flex items-center justify-between">
        <div>
          <div class="font-extrabold text-lg">Suspend Merchant</div>
          <div id="suspendSub" class="text-sm text-slate-500"></div>
        </div>
        <button id="btnCloseSuspend" class="p-2 rounded-xl border border-slate-200 hover:bg-slate-50">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="suspendForm" method="POST" action="">
        @csrf
        <div class="p-6 space-y-3">
          <label class="text-sm font-semibold">Alasan suspend</label>
          <textarea name="reason" required rows="4" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200" placeholder="Contoh: data merchant tidak valid / pelanggaran kebijakan / tidak responsif"></textarea>
          <div class="flex items-center justify-end gap-2 pt-2">
            <button type="button" id="btnCancelSuspend" class="px-4 py-2 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">Batal</button>
            <button class="px-4 py-2 rounded-2xl text-white font-semibold inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700">
              <i data-lucide="ban" class="w-4 h-4"></i>
              Suspend
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    const modal2 = document.getElementById('suspendModal');
    const form2 = document.getElementById('suspendForm');
    const sub2 = document.getElementById('suspendSub');
    const openSuspend = (actionUrl, name) => { form2.setAttribute('action', actionUrl); sub2.textContent = name ? `Merchant: ${name}` : ''; modal2.classList.remove('hidden'); };
    const closeSuspend = () => modal2.classList.add('hidden');
    document.querySelectorAll('.btnSuspend').forEach(btn => btn.addEventListener('click', () => openSuspend(btn.dataset.action, btn.dataset.name)));
    document.getElementById('btnCloseSuspend').addEventListener('click', closeSuspend);
    document.getElementById('btnCancelSuspend').addEventListener('click', closeSuspend);
    lucide.createIcons();
  </script>
@endsection
