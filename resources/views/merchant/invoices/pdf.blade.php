<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Invoice {{ $invoice->invoice_no }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-slate-900 p-8">
  <div class="max-w-2xl mx-auto">
    {{-- Header --}}
    <div class="flex items-start justify-between border-b-2 border-slate-900 pb-6 mb-6">
      <div>
        <div class="text-3xl font-extrabold tracking-tight">INVOICE</div>
        <div class="text-lg font-semibold text-slate-600 mt-1">{{ $invoice->invoice_no }}</div>
      </div>
      <div class="text-right">
        <div class="text-2xl font-extrabold">Marketplace Katering</div>
        <div class="text-sm text-slate-600">Platform kerjasama katering × kantor</div>
      </div>
    </div>

    {{-- Details --}}
    <div class="grid grid-cols-2 gap-8 mb-8">
      <div>
        <div class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Customer</div>
        <div class="font-extrabold text-lg">{{ $invoice->order->customer->office_name ?? '-' }}</div>
        <div class="text-sm text-slate-600">{{ $invoice->order->customer->phone ?? '' }}</div>
      </div>
      <div class="text-right">
        <div class="grid grid-cols-2 gap-x-8 gap-y-2 text-sm">
          <div class="text-slate-500">Order No:</div>
          <div class="font-semibold text-right">{{ $invoice->order->order_no }}</div>
          
          <div class="text-slate-500">Delivery:</div>
          <div class="font-semibold text-right">{{ $invoice->order->delivery_date->format('d-m-Y') }}</div>
          
          <div class="text-slate-500">Issued:</div>
          <div class="font-semibold text-right">{{ $invoice->issued_at->format('d-m-Y H:i') }}</div>
          
          <div class="text-slate-500">Status:</div>
          <div class="font-extrabold text-right {{ $invoice->status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }}">
            {{ strtoupper($invoice->status) }}
          </div>
        </div>
      </div>
    </div>

    {{-- Items --}}
    <table class="w-full mb-8">
      <thead>
        <tr class="border-b-2 border-slate-900">
          <th class="text-left py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Menu</th>
          <th class="text-right py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Harga</th>
          <th class="text-center py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Qty</th>
          <th class="text-right py-3 text-xs font-bold text-slate-500 uppercase tracking-wide">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach($invoice->order->items as $item)
          <tr class="border-b border-slate-200">
            <td class="py-3 font-semibold">{{ $item->menu_name_snapshot }}</td>
            <td class="py-3 text-right">Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
            <td class="py-3 text-center">{{ $item->qty }}</td>
            <td class="py-3 text-right font-semibold">Rp {{ number_format($item->line_total, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    {{-- Totals --}}
    <div class="flex justify-end">
      <div class="w-64">
        <div class="flex justify-between py-2 text-sm">
          <span class="text-slate-600">Subtotal</span>
          <span class="font-semibold">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between py-2 text-lg font-extrabold border-t border-slate-300">
          <span>Total</span>
          <span>Rp {{ number_format($invoice->total, 0, ',', '.') }}</span>
        </div>
      </div>
    </div>

    {{-- Payment Info --}}
    @if($invoice->status === 'paid' && $invoice->paid_at)
    <div class="mt-8 p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
      <div class="text-sm font-bold text-emerald-800">Payment Details</div>
      <div class="mt-2 grid grid-cols-2 gap-2 text-sm">
        <div class="text-emerald-700">Paid at:</div>
        <div class="font-semibold text-right">{{ $invoice->paid_at->format('d-m-Y H:i') }}</div>
        <div class="text-emerald-700">Method:</div>
        <div class="font-semibold text-right">{{ ucfirst($invoice->paid_method) }}</div>
        <div class="text-emerald-700">Reference:</div>
        <div class="font-semibold text-right">{{ $invoice->paid_reference ?? '-' }}</div>
      </div>
    </div>
    @endif

    {{-- Footer --}}
    <div class="mt-12 pt-6 border-t border-slate-200 text-center text-sm text-slate-500">
      <p>Dokumen ini dicetak secara otomatis pada {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>
  </div>
</body>
</html>
