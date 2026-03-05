<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Marketplace Katering' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    ::-webkit-scrollbar{ height:10px; width:10px; }
    ::-webkit-scrollbar-thumb{ background:#cbd5e1; border-radius:999px; }
    ::-webkit-scrollbar-track{ background:#f1f5f9; }
  </style>
</head>
<body class="min-h-screen text-slate-900" style="background: #F1F0E4">
  @php
    $role = auth()->user()?->role;
  @endphp

  <div class="min-h-screen flex">
    <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:w-72 lg:flex lg:flex-col" style="background: #7D8D86">
      <div class="border-b border-white/20 flex items-center gap-3 px-6 py-5">
        <div class="w-10 h-10 rounded-2xl grid place-items-center" style="background: #3E3F29">
          <i data-lucide="utensils-crossed" class="w-5 h-5 text-white"></i>
        </div>
        <div>
          <div class="font-extrabold tracking-wide text-white">Marketplace Katering</div>
          <div class="text-xs text-white/70">
            {{ $role === 'merchant' ? 'Portal Merchant' : ($role === 'customer' ? 'Portal Customer' : 'Portal') }}
          </div>
        </div>
      </div>

      <div class="p-4 grow overflow-y-auto">
        @if($role === 'merchant')
          @include('layouts.partials.sidebar-merchant')
        @elseif($role === 'customer')
          @include('layouts.partials.sidebar-customer')
        @elseif($role === 'super_admin' || $role === 'admin')
          @include('layouts.partials.sidebar-admin')
        @else
          <div class="text-sm text-slate-500">Menu belum tersedia.</div>
        @endif
      </div>

<div class="p-4 border-t border-white/20">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-2xl grid place-items-center font-bold text-white" style="background: #3E3F29">
            {{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}
          </div>
          <div class="min-w-0">
            <div class="font-semibold truncate text-white">{{ auth()->user()->name }}</div>
            <div class="text-xs text-white/70 truncate">{{ auth()->user()->email ?? '-' }}</div>
          </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
          @csrf
          <button class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl border border-white/30 bg-white/10 hover:bg-white/20 text-white text-sm font-semibold">
            <i data-lucide="log-out" class="w-4 h-4"></i>
            Logout
          </button>
        </form>
      </div>
    </aside>

    <div class="flex-1 min-w-0 lg:ml-72">
<header class="lg:hidden sticky top-0 z-40" style="background: #3E3F29">
        <div class="px-4 h-14 flex items-center justify-between">
          <button id="btnSidebar" class="p-2 rounded-xl border border-white/30 bg-white/10 text-white">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
          <div class="font-extrabold text-white">Marketplace Katering</div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="p-2 rounded-xl border border-white/30 bg-white/10 text-white">
              <i data-lucide="log-out" class="w-5 h-5"></i>
            </button>
          </form>
        </div>
      </header>

      <div id="sidebarDrawer" class="lg:hidden fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/40" id="sidebarBackdrop"></div>
        <div class="absolute left-0 top-0 h-full w-80 flex flex-col" style="background: #7D8D86">
          <div class="px-4 py-4 border-b border-white/20 flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-2xl grid place-items-center" style="background: #3E3F29">
                <i data-lucide="utensils-crossed" class="w-5 h-5 text-white"></i>
              </div>
              <div>
                <div class="font-extrabold text-white">Marketplace Katering</div>
                <div class="text-xs text-white/70">
                  {{ $role === 'merchant' ? 'Portal Merchant' : ($role === 'customer' ? 'Portal Kantor' : 'Portal') }}
                </div>
              </div>
            </div>
            <button id="btnCloseSidebar" class="p-2 rounded-xl border border-white/30 bg-white/10 text-white">
              <i data-lucide="x" class="w-5 h-5"></i>
            </button>
          </div>

          <div class="p-4 grow overflow-y-auto">
            @if($role === 'merchant')
              @include('layouts.partials.sidebar-merchant')
            @elseif($role === 'customer')
              @include('layouts.partials.sidebar-customer')
            @elseif($role === 'super_admin' || $role === 'admin')
              @include('layouts.partials.sidebar-admin')
            @endif
          </div>

          <div class="p-4 border-t border-white/20">
            <div class="text-sm font-semibold truncate text-white">{{ auth()->user()->name }}</div>
            <div class="text-xs text-white/70 truncate">{{ auth()->user()->email ?? '-' }}</div>
          </div>
        </div>
      </div>

      <main class="p-4 sm:p-6 lg:p-8">
        @if(session('success'))
          <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
            {{ session('success') }}
          </div>
        @endif
        @if(session('error'))
          <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900">
            {{ session('error') }}
          </div>
        @endif

<div class="mb-6">
          <div class="text-2xl font-extrabold tracking-tight" style="color: #3E3F29">{{ $pageTitle ?? 'Dashboard' }}</div>
          @if(!empty($pageSubtitle))
            <div class="text-sm text-slate-500 mt-1">{{ $pageSubtitle }}</div>
          @endif
        </div>

        {{ $slot ?? '' }}
        @yield('content')
      </main>
    </div>
  </div>

  <script>
    lucide.createIcons();

    const drawer = document.getElementById('sidebarDrawer');
    const btn = document.getElementById('btnSidebar');
    const closeBtn = document.getElementById('btnCloseSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    function openDrawer(){ drawer?.classList.remove('hidden'); }
    function closeDrawer(){ drawer?.classList.add('hidden'); }

    btn?.addEventListener('click', openDrawer);
    closeBtn?.addEventListener('click', closeDrawer);
    backdrop?.addEventListener('click', closeDrawer);
  </script>
</body>
</html>
