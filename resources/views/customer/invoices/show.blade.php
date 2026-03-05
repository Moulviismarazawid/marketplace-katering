@extends('layouts.app')

@php
  $title = 'Invoice '.$invoice->invoice_no;
  $pageTitle = 'Invoice';
  $pageSubtitle = $invoice->invoice_no.' • Status: '.strtoupper($invoice->status);
@endphp

@section('content')
  <div class="max-w-4xl">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
      <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div>
          <div class="text-sm text-slate-500">Merchant</div>
          <div class="font-extrabold text-lg">{{ $invoice->order->merchant->company_name }}</div>
          <div class="text-sm text-slate-600">{{ $invoice->order->merchant->city ?? '-' }}</div>
        </div>
        <div class="text-sm text-slate-600">
          <div><span class="text-slate-500">Order No:</span> <span class="font-semibold">{{ $invoice->order->order_no }}</span></div>
          <div><span class="text-slate-500">Delivery:</span> <span class="font-semibold">{{ $invoice->order->delivery_date->format('d-m-Y') }}</span></div>
          <div><span class="text-slate-500">Issued:</span> <span class="font-semibold">{{ $invoice->issued_at->format('d-m-Y H:i') }}</span></div>
        </div>
      </div>

      <div class="mt-6 overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="text-left text-slate-500 border-b">
              <th class="py-2">Menu</th>
              <th class="py-2">Harga</th>
              <th class="py-2">Qty</th>
              <th class="py-2 text-right">Total</th>
            </tr>
          </thead>
          <tbody>
            @foreach($invoice->order->items as $it)
              <tr class="border-b">
                <td class="py-3 font-semibold">{{ $it->menu_name_snapshot }}</td>
                <td class="py-3">Rp {{ number_format($it->price_snapshot, 0, ',', '.') }}</td>
                <td class="py-3">{{ $it->qty }}</td>
                <td class="py-3 text-right font-semibold">Rp {{ number_format($it->line_total, 0, ',', '.') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-5 flex items-center justify-end">
        <div class="w-full sm:w-80 space-y-2 text-sm">
          <div class="flex items-center justify-between">
            <span class="text-slate-600">Subtotal</span>
            <span class="font-semibold">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-slate-600">Total</span>
            <span class="font-extrabold text-base">Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
          </div>
        </div>
      </div>

      <div class="mt-6 flex items-center justify-end gap-3">
        <a href="{{ route('customer.invoices.download', $invoice) }}" target="_blank"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">
          <i data-lucide="download" class="w-4 h-4"></i>
          Download PDF
        </a>
        <a href="{{ route('customer.invoices.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-2xl border border-slate-200 bg-white font-semibold hover:bg-slate-50">
          <i data-lucide="arrow-left" class="w-4 h-4"></i>
          Kembali
        </a>
      </div>
    </div>
  </div>

  @if($invoice->status === 'unpaid')
  <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6">
    <div class="font-extrabold">Pembayaran (Manual)</div>
    <div class="text-sm text-slate-600 mt-1">Upload bukti transfer / catatan pembayaran.</div>

    <form class="mt-4 grid gap-3" method="POST" enctype="multipart/form-data"
          action="{{ route('customer.payments.store', $invoice) }}">
      @csrf

      <div class="grid gap-3 sm:grid-cols-2">
        <select name="method" class="rounded-2xl border border-slate-200 px-4 py-3 bg-white">
          <option value="transfer">Transfer</option>
          <option value="cash">Cash</option>
        </select>

        <input name="reference" value="{{ old('reference') }}"
               class="rounded-2xl border border-slate-200 px-4 py-3"
               placeholder="No referensi (opsional)">
      </div>

      <input name="payer_name" value="{{ old('payer_name') }}"
             class="rounded-2xl border border-slate-200 px-4 py-3"
             placeholder="Nama pengirim (opsional)">

      <input type="file" name="proof" accept="image/*"
             class="block w-full text-sm text-slate-600
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-xl file:border-0
                    file:text-sm file:font-semibold
                    file:bg-indigo-600 file:text-white
                    hover:file:bg-indigo-700">

      <button class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold">
        <i data-lucide="upload" class="w-4 h-4"></i>
        Kirim Bukti Bayar
      </button>
    </form>
  </div>
  @endif

  {{-- Payment History --}}
  @if($invoice->payments && $invoice->payments->count() > 0)
  <div class="mt-6 rounded-3xl border border-slate-200 bg-white p-6">
    <div class="font-extrabold flex items-center gap-2">
      <i data-lucide="history" class="w-5 h-5"></i>
      Riwayat Pembayaran
    </div>
    <div class="mt-4 space-y-3">
      @foreach($invoice->payments as $payment)
        @php
          $badge = match($payment->status) {
            'submitted' => 'bg-amber-100 text-amber-800',
            'approved' => 'bg-emerald-100 text-emerald-800',
            'rejected' => 'bg-rose-100 text-rose-800',
            default => 'bg-slate-100 text-slate-800'
          };
        @endphp
        <div class="flex items-center justify-between p-3 rounded-xl border border-slate-200">
          <div>
            <div class="font-semibold">{{ ucfirst($payment->method) }}</div>
            <div class="text-sm text-slate-500">
              {{ $payment->submitted_at?->format('d-m-Y H:i') ?? '-' }}
              @if($payment->reference)
                • Ref: {{ $payment->reference }}
              @endif
            </div>
            @if($payment->reject_reason)
              <div class="text-sm text-rose-600 mt-1">Alasan ditolak: {{ $payment->reject_reason }}</div>
            @endif
          </div>
          <div class="text-right">
            <span class="text-xs font-bold px-3 py-1 rounded-full {{ $badge }}">{{ strtoupper($payment->status) }}</span>
            @if($payment->proof_path)
              <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank"
                 class="block mt-2 text-xs text-indigo-600 hover:text-indigo-800">
                <i data-lucide="image" class="w-3 h-3 inline"></i> Lihat Bukti
              </a>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
  @endif
@endsection
