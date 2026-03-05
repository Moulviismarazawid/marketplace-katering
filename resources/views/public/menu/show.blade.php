<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $item->name }} - Marketplace Katering</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body style="background: #F1F0E4">

  <header class="sticky top-0 z-40" style="background: #3E3F29">
    <div class="max-w-4xl mx-auto px-4 h-16 flex items-center justify-between">
      <a href="{{ route('public.landing') }}" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-2xl grid place-items-center" style="background: #7D8D86">
          <i data-lucide="arrow-left" class="w-5 h-5 text-white"></i>
        </div>
        <div class="font-extrabold tracking-wide text-white">Kembali</div>
      </a>
      <div class="flex items-center gap-2">
        @auth
          <a href="{{ auth()->user()->role === 'merchant' ? route('merchant.dashboard') : (auth()->user()->role === 'customer' ? route('customer.dashboard') : route('admin.dashboard')) }}"
             class="px-4 py-2 rounded-2xl font-semibold inline-flex items-center gap-2 text-white"
             style="background: #7D8D86">
            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
            Dashboard
          </a>
        @else
          <a href="{{ route('login') }}"
             class="px-4 py-2 rounded-2xl font-semibold inline-flex items-center gap-2 text-white"
             style="background: #7D8D86">
            <i data-lucide="log-in" class="w-4 h-4"></i>
            Login
          </a>
        @endauth
      </div>
    </div>
  </header>

  <main class="max-w-4xl mx-auto px-4 py-8">
    <div class="rounded-3xl border bg-white overflow-hidden" style="border-color: #BCA88D">
      <div class="aspect-video relative" style="background: #F1F0E4">
        @if($item->photo_path)
          <img src="{{ asset('storage/'.$item->photo_path) }}" class="w-full h-full object-cover" alt="{{ $item->name }}">
        @else
          <div class="w-full h-full grid place-items-center text-slate-400">
            <i data-lucide="utensils" class="w-16 h-16"></i>
          </div>
        @endif
      </div>

      <div class="p-6">
        <div class="flex items-start justify-between gap-4">
          <div class="flex-1">
            <div class="flex items-center gap-3 mb-2">
              <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background: #BCA88D; color: #3E3F29">
                {{ $item->category }}
              </span>
            </div>
            <h1 class="text-2xl font-extrabold" style="color: #3E3F29">{{ $item->name }}</h1>
            <div class="mt-2 text-lg font-extrabold" style="color: #3E3F29">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
          </div>
        </div>

        @if($item->description)
          <div class="mt-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide mb-2" style="color: #7D8D86">Deskripsi</h2>
            <p class="text-slate-700 leading-relaxed">{{ $item->description }}</p>
          </div>
        @endif

        <div class="mt-6 p-4 rounded-2xl" style="background: #F1F0E4">
          <h2 class="text-sm font-semibold uppercase tracking-wide mb-3" style="color: #7D8D86">Informasi Merchant</h2>
          <div class="space-y-2">
            <div class="flex items-center gap-2">
              <i data-lucide="store" class="w-4 h-4" style="color: #3E3F29"></i>
              <span class="font-semibold" style="color: #3E3F29">{{ $item->merchant->company_name }}</span>
            </div>
            @if($item->merchant->city)
              <div class="flex items-center gap-2">
                <i data-lucide="map-pin" class="w-4 h-4" style="color: #7D8D86"></i>
                <span class="text-slate-600">{{ $item->merchant->city }}</span>
              </div>
            @endif
            @if($item->merchant->phone)
              <div class="flex items-center gap-2">
                <i data-lucide="phone" class="w-4 h-4" style="color: #7D8D86"></i>
                <span class="text-slate-600">{{ $item->merchant->phone }}</span>
              </div>
            @endif
            @if($item->merchant->description)
              <div class="mt-3 pt-3 border-t border-slate-200">
                <p class="text-sm text-slate-600">{{ $item->merchant->description }}</p>
              </div>
            @endif
          </div>
        </div>

        <div class="mt-6 flex flex-col sm:flex-row gap-3">
          <a href="{{ route('public.landing') }}" 
             class="flex-1 px-6 py-3 rounded-2xl font-semibold inline-flex items-center justify-center gap-2 border-2"
             style="border-color: #7D8D86; color: #7D8D86"
             onmouseover="this.style.background='#7D8D86'; this.style.color='white'"
             onmouseout="this.style.background='transparent'; this.style.color='#7D8D86'">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            Kembali
          </a>

          @auth
            @if(auth()->user()->isCustomer())
              <a href="{{ route('customer.checkout.create', $item->merchant->id) }}"
                 class="flex-1 px-6 py-3 rounded-2xl font-semibold inline-flex items-center justify-center gap-2 text-white"
                 style="background: #3E3F29"
                 onmouseover="this.style.background='#7D8D86'"
                 onmouseout="this.style.background='#3E3F29'">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                Pesan Sekarang
              </a>
            @elseif(auth()->user()->isMerchant() || auth()->user()->isAdmin())
              <button disabled
                 class="flex-1 px-6 py-3 rounded-2xl font-semibold inline-flex items-center justify-center gap-2 text-white cursor-not-allowed opacity-50"
                 style="background: #7D8D86">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                Pesan Sekarang
              </button>
            @else
              <a href="{{ route('login') }}"
                 class="flex-1 px-6 py-3 rounded-2xl font-semibold inline-flex items-center justify-center gap-2 text-white"
                 style="background: #3E3F29"
                 onmouseover="this.style.background='#7D8D86'"
                 onmouseout="this.style.background='#3E3F29'">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                Pesan Sekarang
              </a>
            @endif
          @else
            <a href="{{ route('login', ['redirect' => url()->current()]) }}"
               class="flex-1 px-6 py-3 rounded-2xl font-semibold inline-flex items-center justify-center gap-2 text-white"
               style="background: #3E3F29"
               onmouseover="this.style.background='#7D8D86'"
               onmouseout="this.style.background='#3E3F29'">
              <i data-lucide="shopping-cart" class="w-5 h-5"></i>
              Pesan Sekarang
            </a>
          @endauth
        </div>
      </div>
    </div>
  </main>

  <footer style="background: #3E3F29">
    <div class="max-w-4xl mx-auto px-4 py-8 flex flex-col sm:flex-row items-center justify-between gap-3">
      <div class="text-sm text-white/70">
        © {{ date('Y') }} Marketplace Katering
      </div>
    </div>
  </footer>

  <script>
    lucide.createIcons();
  </script>
</body>
</html>
