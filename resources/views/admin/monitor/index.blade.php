@extends('layouts.app')

@php
  $pageTitle = 'Monitor';
  $pageSubtitle = 'Pantau order, invoice, dan pembayaran (filter + pagination terpisah).';
  $q = $q ?? request('q');
  $orderStatus = $orderStatus ?? request('order_status','');
  $invoiceAge  = $invoiceAge ?? (int)request('invoice_age',0);
  $cntOrders = isset($orders) ? $orders->total() : 0;
  $cntUnpaid = isset($unpaid) ? $unpaid->total() : 0;
  $cntPay    = isset($payments) ? $payments->total() : 0;
@endphp

@section('content')
  <div class="max-w-6xl space-y-6">

    <form method="GET" action="{{ route('admin.monitor.index') }}" class="rounded-3xl border border-slate-200 bg-white p-5">
      <div class="grid gap-3 lg:grid-cols-4">
        <div class="lg:col-span-2">
          <label class="text-xs font-semibold text-slate-500">Search</label>
          <div class="mt-1 flex gap-2">
            <input name="q" value="{{ $q }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:ring-2 focus:ring-slate-200" placeholder="Cari order_no / invoice_no / merchant / customer / reference...">
            <button class="px-4 py-3 rounded-2xl text-white font-semibold inline-flex items-center gap-2" style="background: rgb(146,26,64)" onmouseover="this.style.background='rgb(199,91,122)'" onmouseout="this.style.background='rgb(146,26,64)'">
              <i data-lucide="search" class="w-4 h-4"></i> Cari
            </button>
          </div>
        </div>

        <div>
          <label class="text-xs font-semibold text-slate-500">Order Status</label>
          <select name="order_status" class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-3 bg-white outline-none focus:ring-2 focus:ring-slate-200">
            <option value="" {{ $orderStatus===''?'selected':'' }}>All</option>
            <option value="pending" {{ $orderStatus==='pending'?'selected':'' }}>pending</option>
            <option value="confirmed" {{ $orderStatus==='confirmed'?'selected':'' }}>confirmed</option>
            <option value="delivered" {{ $orderStatus==='delivered'?'selected':'' }}>delivered</option>
            <option value="completed" {{ $orderStatus==='completed'?'selected':'' }}>completed</option>
            <option value="cancelled" {{ $orderStatus==='cancelled'?'selected':'' }}>cancelled</option>
          </select>
        </div>

        <div>
          <label class="text-xs font-semibold text-slate-500">Unpaid Invoice Age</label>
          <select name="invoice_age" class="mt-1 w-full rounded-2xl border border-slate-200 px-4 py-3 bg-white outline-none focus:ring-2 focus:ring-slate-200">
            <option value="0"  {{ (int)$invoiceAge===0?'selected':'' }}>All</option>
            <option value="3"  {{ (int)$invoiceAge===3?'selected':'' }}>&ge; 3 days</option>
            <option value="7"  {{ (int)$invoiceAge===7?'selected':'' }}>&ge; 7 days</option>
            <option value="14" {{ (int)$invoiceAge===14?'selected':'' }}>&ge; 14 days</option>
          </select>
        </div>
      </div>

      <div class="mt-4 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
        <div class="text-sm text-slate-500">
          Results: <span class="font-semibold text-slate-900">{{ $cntOrders }}</span> orders •
          <span class="font-semibold text-slate-900">{{ $cntUnpaid }}</span> unpaid •
          <span class="font-semibold text-slate-900">{{ $cntPay }}</span> submitted payments
        </div>
        <a href="{{ route('admin.monitor.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 text-sm font-semibold">
          <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
          Reset Filter
        </a>
      </div>
    </form>

    <div class="grid gap-4 sm:grid-cols-3">
      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
          <div class="text-sm font-semibold text-slate-500">Latest Orders</div>
          <div class="w-10 h-10 rounded-2xl grid place-items-center text-white" style="background: rgb(146,26,64)">
            <i data-lucide="shopping-bag" class="w-5 h-5"></i>
          </div>
        </div>
        <div class="mt-3 text-2xl font-extrabold" style="color: rgb(146,26,64)">{{ $cntOrders }}</div>
        <div class="text-xs text-slate-500 mt-1">Paginated (orders_page)</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
          <div class="text-sm font-semibold text-slate-500">Unpaid Invoices</div>
          <div class="w-10 h-10 rounded-2xl grid place-items-center text-white" style="background: rgb(199,91,122)">
            <i data-lucide="receipt" class="w-5 h-5"></i>
          </div>
        </div>
        <div class="mt-3 text-2xl font-extrabold" style="color: rgb(146,26,64)">{{ $cntUnpaid }}</div>
        <div class="text-xs text-slate-500 mt-1">Paginated (invoices_page)</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white p-6">
        <div class="flex items-center justify-between">
          <div class="text-sm font-semibold text-slate-500">Payments Submitted</div>
          <div class="w-10 h-10 rounded-2xl grid place-items-center text-white" style="background: rgb(146,26,64)">
            <i data-lucide="inbox" class="w-5 h-5"></i>
          </div>
        </div>
        <div class="mt-3 text-2xl font-extrabold" style="color: rgb(146,26,64)">{{ $cntPay }}</div>
        <div class="text-xs text-slate-500 mt-1">Paginated (payments_page)</div>
      </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
      <div class="rounded-3xl border border-slate-200 bg-white overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
          <div>
            <div class="font-extrabold">Orders</div>
            <div class="text-xs text-slate-500 mt-1">Data terbaru + filter status</div>
          </div>
          <span class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 text-slate-700">
            {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} / {{ $orders->total() ?? 0 }}
          </span>
        </div>

        <div class="p-5 space-y-3 max-h-[500px] overflow-y-auto">
          @forelse($orders as $o)
            @php
              $st = strtolower($o->status ?? 'pending');
              $badge = match($st){
                'pending' => 'bg-amber-100 text-amber-800',
                'confirmed' => 'bg-blue-100 text-blue-800',
                'delivered' => 'bg-purple-100 text-purple-800',
                'completed' => 'bg-emerald-100 text-emerald-800',
                'cancelled' => 'bg-rose-100 text-rose-800',
                default => 'bg-slate-100 text-slate-700'
              };
            @endphp
            <div class="rounded-3xl border border-slate-200 p-4">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="font-extrabold truncate">{{ $o->order_no }}</div>
                  <div class="text-xs text-slate-500 mt-1">{{ optional($o->created_at)->format('d-m-Y H:i') }}</div>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $badge }}">{{ strtoupper($st) }}</span>
              </div>
              <div class="mt-3 text-sm font-extrabold" style="color: rgb(146,26,64)">Rp {{ number_format((int)($o->total ?? 0),0,',','.') }}</div>
            </div>
          @empty
            <div class="text-sm text-slate-500 text-center py-10">Tidak ada orders.</div>
          @endforelse
        </div>
        <div class="p-4 border-t border-slate-200">{{ $orders->links() }}</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
          <div>
            <div class="font-extrabold">Unpaid Invoices</div>
            <div class="text-xs text-slate-500 mt-1">Filter aging berdasarkan issued_at</div>
          </div>
          <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
            {{ $unpaid->firstItem() ?? 0 }}–{{ $unpaid->lastItem() ?? 0 }} / {{ $unpaid->total() ?? 0 }}
          </span>
        </div>

        <div class="p-5 space-y-3 max-h-[500px] overflow-y-auto">
          @forelse($unpaid as $inv)
            @php
              $ord = $inv->order;
              $issuedAt = $inv->issued_at ? \Carbon\Carbon::parse($inv->issued_at) : null;
              $ageDays = $issuedAt ? $issuedAt->diffInDays(now()) : null;
              $ageBadge = ($ageDays !== null && $ageDays >= 7) ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800';
            @endphp
            <div class="rounded-3xl border border-slate-200 p-4">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="font-extrabold truncate">{{ $inv->invoice_no }}</div>
                  <div class="text-xs text-slate-500 mt-1">{{ $issuedAt?->format('d-m-Y') ?? '-' }} @if($ageDays !== null) • {{ $ageDays }}d @endif</div>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $ageBadge }}">UNPAID</span>
              </div>
              <div class="mt-3 text-sm font-extrabold" style="color: rgb(146,26,64)">Rp {{ number_format((int)($inv->total ?? 0),0,',','.') }}</div>
            </div>
          @empty
            <div class="text-sm text-slate-500 text-center py-10">Tidak ada unpaid invoice.</div>
          @endforelse
        </div>
        <div class="p-4 border-t border-slate-200">{{ $unpaid->links() }}</div>
      </div>

      <div class="rounded-3xl border border-slate-200 bg-white overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
          <div>
            <div class="font-extrabold">Payments</div>
            <div class="text-xs text-slate-500 mt-1">Submitted payments (butuh verifikasi)</div>
          </div>
          <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
            {{ $payments->firstItem() ?? 0 }}–{{ $payments->lastItem() ?? 0 }} / {{ $payments->total() ?? 0 }}
          </span>
        </div>

        <div class="p-5 space-y-3 max-h-[500px] overflow-y-auto">
          @forelse($payments as $p)
            @php
              $inv = $p->invoice;
              $proofUrl = $p->proof_path ? asset('storage/'.$p->proof_path) : null;
            @endphp
            <div class="rounded-3xl border border-slate-200 p-4">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="font-extrabold truncate">{{ $inv?->invoice_no ?? 'Invoice' }}</div>
                  <div class="text-xs text-slate-500 mt-1">{{ optional($p->submitted_at)->format('d-m-Y') ?? '-' }}</div>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-100 text-emerald-800">SUBMITTED</span>
              </div>
              <div class="mt-3 flex items-center justify-between">
                <div class="text-sm font-extrabold" style="color: rgb(146,26,64)">Rp {{ number_format((int)($p->amount ?? 0),0,',','.') }}</div>
                @if($proofUrl)
                  <a href="{{ $proofUrl }}" target="_blank" class="text-xs font-semibold" style="color: rgb(146,26,64)">Lihat Bukti</a>
                @endif
              </div>
            </div>
          @empty
            <div class="text-sm text-slate-500 text-center py-10">Tidak ada payment submitted.</div>
          @endforelse
        </div>
        <div class="p-4 border-t border-slate-200">{{ $payments->links() }}</div>
      </div>
    </div>
  </div>
@endsection
