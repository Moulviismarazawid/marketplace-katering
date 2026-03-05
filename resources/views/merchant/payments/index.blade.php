@extends('layouts.app')

@php
  $title = 'Payments';
  $pageTitle = 'Verifikasi Pembayaran';
  $pageSubtitle = 'Cek bukti bayar dari customer dan approve/reject.';
@endphp

@section('content')
  <div class="max-w-6xl space-y-6">

    {{-- Filter --}}
    <form method="GET" action="{{ route('merchant.payments.index') }}"
          class="rounded-3xl border border-slate-200 bg-white p-5">
      <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div class="flex items-center gap-2">
          @php
            $tabs = [
              'submitted' => ['label'=>'SUBMITTED', 'icon'=>'inbox'],
              'approved'  => ['label'=>'APPROVED',  'icon'=>'badge-check'],
              'rejected'  => ['label'=>'REJECTED',  'icon'=>'x-circle'],
              'all'       => ['label'=>'ALL',       'icon'=>'layers'],
            ];
            $current = $status ?? 'submitted';
          @endphp

          @foreach($tabs as $k=>$t)
            <button type="submit" name="status" value="{{ $k === 'all' ? '' : $k }}"
              class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl border text-sm font-semibold
              {{ ($k==='all' ? empty($current) : $current===$k) ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50' }}">
              <i data-lucide="{{ $t['icon'] }}" class="w-4 h-4"></i>
              {{ $t['label'] }}
            </button>
          @endforeach
        </div>

        <div class="text-sm text-slate-500">
          Tips: approve akan set <span class="font-semibold">invoice = PAID</span>.
        </div>
      </div>
    </form>

    {{-- Table --}}
    <div class="rounded-3xl border border-slate-200 bg-white overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-slate-500 border-b">
            <th class="py-3 px-4">Invoice</th>
            <th class="py-3 px-4">Order</th>
            <th class="py-3 px-4">Customer</th>
            <th class="py-3 px-4">Method</th>
            <th class="py-3 px-4">Proof</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Amount</th>
            <th class="py-3 px-4"></th>
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $r)
            @php
              $badge = match($r->status){
                'submitted' => 'bg-amber-100 text-amber-800',
                'approved' => 'bg-emerald-100 text-emerald-800',
                'rejected' => 'bg-rose-100 text-rose-800',
                default => 'bg-slate-100 text-slate-700'
              };
              $inv = $r->invoice;
              $ord = $inv?->order;
              $cust = $ord?->customer;
              $proofUrl = $r->proof_path ? asset('storage/'.$r->proof_path) : null;
            @endphp

            <tr class="border-b align-top">
              <td class="py-3 px-4">
                <div class="font-extrabold">{{ $inv->invoice_no ?? '-' }}</div>
                <div class="text-xs text-slate-500">
                  Submitted: {{ optional($r->submitted_at)->format('d-m-Y H:i') ?? '-' }}
                </div>
              </td>

              <td class="py-3 px-4">
                <div class="font-semibold">{{ $ord->order_no ?? '-' }}</div>
                <div class="text-xs text-slate-500">
                  Delivery: {{ $ord?->delivery_date?->format('d-m-Y') ?? '-' }}
                </div>
              </td>

              <td class="py-3 px-4">
                <div class="font-semibold">{{ $cust->office_name ?? '-' }}</div>
                <div class="text-xs text-slate-500">{{ $cust->phone ?? '' }}</div>
                @if($r->payer_name)
                  <div class="text-xs text-slate-500">Payer: {{ $r->payer_name }}</div>
                @endif
                @if($r->reference)
                  <div class="text-xs text-slate-500">Ref: {{ $r->reference }}</div>
                @endif
              </td>

              <td class="py-3 px-4">
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-700">
                  {{ strtoupper($r->method) }}
                </span>
              </td>

              <td class="py-3 px-4">
                @if($proofUrl)
                  <a href="{{ $proofUrl }}" target="_blank"
                     class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 font-semibold">
                    <i data-lucide="image" class="w-4 h-4"></i>
                    View
                  </a>
                @else
                  <span class="text-slate-400">No file</span>
                @endif
              </td>

              <td class="py-3 px-4">
                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $badge }}">
                  {{ strtoupper($r->status) }}
                </span>

                @if($r->status === 'rejected' && $r->reject_reason)
                  <div class="mt-2 text-xs text-rose-700 bg-rose-50 border border-rose-100 rounded-xl p-3">
                    <div class="font-bold">Reason</div>
                    <div class="mt-1">{{ $r->reject_reason }}</div>
                  </div>
                @endif

                @if($r->status !== 'submitted')
                  <div class="mt-2 text-xs text-slate-500">
                    Verified: {{ optional($r->verified_at)->format('d-m-Y H:i') ?? '-' }}
                  </div>
                @endif
              </td>

              <td class="py-3 px-4 text-right font-extrabold">
                Rp {{ number_format($r->amount,0,',','.') }}
              </td>

              <td class="py-3 px-4 text-right">
                @if($r->status === 'submitted')
                  <div class="flex flex-col sm:flex-row gap-2 justify-end">
                    <form method="POST" action="{{ route('merchant.payments.approve', $r) }}">
                      @csrf
                      <button class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        Approve
                      </button>
                    </form>

                    <button type="button"
                      class="btnReject inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold"
                      data-action="{{ route('merchant.payments.reject', $r) }}"
                      data-invoice="{{ $inv->invoice_no ?? '' }}">
                      <i data-lucide="x-circle" class="w-4 h-4"></i>
                      Reject
                    </button>
                  </div>
                @else
                  <a href="{{ $inv ? route('merchant.invoices.show', $inv) : '#' }}"
                     class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 font-semibold">
                    <i data-lucide="receipt" class="w-4 h-4"></i>
                    Invoice
                  </a>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="py-12 text-center text-slate-600">
                Tidak ada payment untuk status ini.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div>
      {{ $rows->links() }}
    </div>
  </div>

  {{-- Reject Modal --}}
  <div id="rejectModal" class="hidden fixed inset-0 z-50">
    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative mx-auto mt-24 w-[95%] max-w-lg rounded-3xl bg-white border border-slate-200 shadow-xl">
      <div class="p-6 border-b border-slate-200 flex items-center justify-between">
        <div>
          <div class="font-extrabold text-lg">Reject Payment</div>
          <div id="rejectSub" class="text-sm text-slate-500"></div>
        </div>
        <button id="btnCloseReject" class="p-2 rounded-xl border border-slate-200 hover:bg-slate-50">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="rejectForm" method="POST" action="">
        @csrf
        <div class="p-6 space-y-3">
          <label class="text-sm font-semibold">Alasan penolakan</label>
          <textarea name="reject_reason" required rows="4"
            class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200"
            placeholder="Contoh: bukti transfer tidak jelas / nominal tidak sesuai / rekening salah"></textarea>

          <div class="flex items-center justify-end gap-2 pt-2">
            <button type="button" id="btnCancelReject"
              class="px-4 py-2 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">
              Batal
            </button>
            <button
              class="px-4 py-2 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-semibold inline-flex items-center gap-2">
              <i data-lucide="x-circle" class="w-4 h-4"></i>
              Reject
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');
    const sub = document.getElementById('rejectSub');

    const openModal = (actionUrl, invoiceNo) => {
      form.setAttribute('action', actionUrl);
      sub.textContent = invoiceNo ? `Invoice: ${invoiceNo}` : '';
      modal.classList.remove('hidden');
    };

    const closeModal = () => modal.classList.add('hidden');

    document.querySelectorAll('.btnReject').forEach(btn => {
      btn.addEventListener('click', () => openModal(btn.dataset.action, btn.dataset.invoice));
    });

    document.getElementById('btnCloseReject').addEventListener('click', closeModal);
    document.getElementById('btnCancelReject').addEventListener('click', closeModal);
  </script>
@endsection