@php
  $active = fn($pattern) => request()->routeIs($pattern)
    ? 'bg-white text-[#3E3F29] border-white'
    : 'bg-white/20 text-white border-white/20 hover:bg-white/30';
@endphp

<nav class="space-y-2">
  <a href="{{ route('customer.dashboard') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('customer.dashboard') }}">
    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
    Dashboard
  </a>

  <a href="{{ route('customer.merchants.index') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('customer.merchants.*') }}">
    <i data-lucide="store" class="w-5 h-5"></i>
    Browse Merchant
  </a>

  <a href="{{ route('customer.orders.index') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('customer.orders.*') }}">
    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
    Orders
  </a>

  <a href="{{ route('customer.invoices.index') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('customer.invoices.*') }}">
    <i data-lucide="receipt" class="w-5 h-5"></i>
    Invoices
  </a>
</nav>
