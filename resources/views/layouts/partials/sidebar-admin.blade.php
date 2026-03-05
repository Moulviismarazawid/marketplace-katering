@php
  $active = fn($pattern) => request()->routeIs($pattern)
    ? 'bg-white text-[#3E3F29] border-white'
    : 'bg-white/20 text-white border-white/20 hover:bg-white/30';
@endphp

<nav class="space-y-2">
  <a href="{{ route('admin.dashboard') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('admin.dashboard') }}">
    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
    Dashboard
  </a>

  <a href="{{ route('admin.merchants.index') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('admin.merchants.*') }}">
    <i data-lucide="store" class="w-5 h-5"></i>
    Merchants
  </a>

  <a href="{{ route('admin.banners.index') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('admin.banners.*') }}">
    <i data-lucide="megaphone" class="w-5 h-5"></i>
    Banners
  </a>

  <a href="{{ route('admin.monitor.index') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('admin.monitor.*') }}">
    <i data-lucide="radar" class="w-5 h-5"></i>
    Monitor
  </a>

  <a href="{{ route('admin.reports.index') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('admin.reports.*') }}">
    <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
    Reports
  </a>

  <a href="{{ route('admin.settings.fee') }}"
     class="flex items-center gap-3 px-4 py-3 rounded-2xl border text-sm font-semibold {{ $active('admin.settings.*') }}">
    <i data-lucide="percent" class="w-5 h-5"></i>
    Pengaturan Fee
  </a>
</nav>
