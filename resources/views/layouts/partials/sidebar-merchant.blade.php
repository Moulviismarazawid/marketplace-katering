@php
  $active = fn($pattern) => request()->routeIs($pattern)
    ? 'bg-white text-[#3E3F29] border-white'
    : 'bg-white/20 text-white border-white/20 hover:bg-white/30';
@endphp
<nav class="space-y-2">
  <a href="{{ route('merchant.dashboard') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('merchant.dashboard') }}">
    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
    Dashboard
  </a>

  <a href="{{ route('merchant.profile.edit') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('merchant.profile.edit') }}">
    <i data-lucide="store" class="w-5 h-5"></i>
    Profil Merchant
  </a>

  <a href="{{ route('merchant.menu.index') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('merchant.menu.*') }}">
    <i data-lucide="utensils" class="w-5 h-5"></i>
    Menu
  </a>

  <a href="{{ route('merchant.orders.index') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('merchant.orders.*') }}">
    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
    Orders
  </a>

  <a href="{{ route('merchant.invoices.index') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('merchant.invoices.*') }}">
    <i data-lucide="receipt" class="w-5 h-5"></i>
    Invoices
  </a>

  <a href="{{ route('merchant.payments.index') }}"
    class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('merchant.payments.*') }}">
    <i data-lucide="credit-card" class="w-5 h-5"></i>
    Payments
  </a>
</nav>
