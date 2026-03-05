<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Marketplace Katering - Pesan Makan Siang Mudah</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-30px); }
      to { opacity: 1; transform: translateX(0); }
    }
    @keyframes slideInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .animate-slide-left { animation: slideInLeft 0.6s ease-out forwards; }
    .animate-slide-up { animation: slideInUp 0.6s ease-out forwards; }
    .animate-fade { animation: fadeIn 0.8s ease-out forwards; }
    .animation-delay-100 { animation-delay: 0.1s; }
    .animation-delay-200 { animation-delay: 0.2s; }
    .animation-delay-300 { animation-delay: 0.3s; }
    .animation-delay-400 { animation-delay: 0.4s; }
  </style>
</head>
<body style="background: #F1F0E4">

  <header class="sticky top-0 z-50" style="background: #3E3F29">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-2xl grid place-items-center" style="background: #7D8D86">
          <i data-lucide="utensils-crossed" class="w-5 h-5 text-white"></i>
        </div>
        <div>
          <div class="font-extrabold tracking-wide text-white">Marketplace Katering</div>
          <div class="text-xs text-white/70">Pesan makan siang mudah</div>
        </div>
      </div>
      <nav class="hidden md:flex items-center gap-6">
        <a href="#menu" class="text-white/80 hover:text-white text-sm font-medium transition">Menu</a>
        <a href="#merchants" class="text-white/80 hover:text-white text-sm font-medium transition">Merchant</a>
        <a href="#cara-kerja" class="text-white/80 hover:text-white text-sm font-medium transition">Cara Kerja</a>
      </nav>
      <div class="flex items-center gap-2">
        @auth
          <a href="{{ auth()->user()->role === 'merchant' ? route('merchant.dashboard') : (auth()->user()->role === 'customer' ? route('customer.dashboard') : route('admin.dashboard')) }}"
             class="px-4 py-2 rounded-2xl font-semibold inline-flex items-center gap-2 text-white"
             style="background: #7D8D86"
             onmouseover="this.style.background='#3E3F29'"
             onmouseout="this.style.background='#7D8D86'">
            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
            Dashboard
          </a>
        @else
          <a href="{{ route('login') }}"
             class="px-4 py-2 rounded-2xl font-semibold inline-flex items-center gap-2 text-white"
             style="background: #7D8D86"
             onmouseover="this.style.background='#3E3F29'"
             onmouseout="this.style.background='#7D8D86'">
            <i data-lucide="log-in" class="w-4 h-4"></i>
            Login
          </a>
          <a href="{{ route('register') }}"
             class="px-4 py-2 rounded-2xl font-semibold inline-flex items-center gap-2 text-white"
             style="background: #3E3F29"
             onmouseover="this.style.background='#7D8D86'"
             onmouseout="this.style.background='#3E3F29'">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            Register
          </a>
        @endauth
      </div>
    </div>
  </header>

  <section class="relative overflow-hidden" style="background: linear-gradient(135deg, #3E3F29 0%, #4a4d35 50%, #3E3F29 100%)">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
      <div class="absolute top-20 left-20 w-64 h-64 rounded-full bg-white blur-3xl"></div>
      <div class="absolute bottom-20 right-20 w-96 h-96 rounded-full bg-white blur-3xl"></div>
    </div>
    <div class="absolute bottom-0 left-0 right-0 h-40" style="background: linear-gradient(to top, #F1F0E4, transparent);"></div>
    
    <div class="max-w-7xl mx-auto px-4 py-20 relative">
      <div class="grid lg:grid-cols-2 gap-12 items-center">
        <div class="order-2 lg:order-1">
          <div class="opacity-0 animate-slide-left">
            <span class="inline-block px-4 py-1.5 rounded-full text-sm font-medium text-white" style="background: #7D8D86">
             ATFORM NEW
            </span>
          </div>
          <h1 class="mt-4 text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight opacity-0 animate-slide-left animation-delay-100">
            Pesan Makan Siang Jadi Lebih Mudah
          </h1>
          <p class="mt-5 text-lg text-white/80 leading-relaxed opacity-0 animate-slide-left animation-delay-200">
            Temukan berbagai menu katering berkualitas dari merchant terpercaya. 
            Pesan mudah, antar cepat, cocok untuk kebutuhan lunch kantor Anda.
          </p>
          <div class="mt-8 flex flex-wrap gap-4 opacity-0 animate-slide-up animation-delay-300">
            <a href="#menu"
               class="px-7 py-3.5 rounded-2xl font-bold inline-flex items-center gap-2 shadow-lg"
               style="background: #7D8D86; color: white"
               onmouseover="this.style.background='#BCA88D'"
               onmouseout="this.style.background='#7D8D86'">
              <i data-lucide="utensils" class="w-5 h-5"></i>
              Lihat Menu
            </a>
            <a href="{{ route('register') }}"
               class="px-7 py-3.5 rounded-2xl font-bold inline-flex items-center gap-2 shadow-lg"
               style="border: 2px solid #BCA88D; color: white; background: transparent"
               onmouseover="this.style.background='#BCA88D'; this.style.color='#3E3F29'"
               onmouseout="this.style.background='transparent'; this.style.color='white'">
              <i data-lucide="store" class="w-5 h-5"></i>
              Daftar Merchant
            </a>
          </div>
          <div class="mt-10 flex items-center gap-8 opacity-0 animate-fade animation-delay-400">
            <div class="text-center">
              <div class="text-2xl font-extrabold text-white">500+</div>
              <div class="text-sm text-white/60">Menu</div>
            </div>
            <div class="w-px h-12 bg-white/20"></div>
            <div class="text-center">
              <div class="text-2xl font-extrabold text-white">50+</div>
              <div class="text-sm text-white/60">Merchant</div>
            </div>
            <div class="w-px h-12 bg-white/20"></div>
            <div class="text-center">
              <div class="text-2xl font-extrabold text-white">10rb+</div>
              <div class="text-sm text-white/60">Pelanggan</div>
            </div>
          </div>
        </div>
        <div class="order-1 lg:order-2 relative hidden lg:block">
          <div class="relative w-full aspect-square max-w-md mx-auto">
            <div class="absolute inset-0 rounded-full opacity-20" style="background: #7D8D86"></div>
            <div class="absolute inset-8 rounded-full opacity-10" style="background: #BCA88D"></div>
            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=600&fit=crop" 
                 class="w-full h-full object-cover rounded-3xl shadow-2xl" 
                 alt="Delicious food">
            <div class="absolute -bottom-4 -left-4 bg-white rounded-2xl p-4 shadow-xl">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background: #7D8D86">
                  <i data-lucide="check-circle" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                  <div class="font-bold text-sm" style="color: #3E3F29">Pesanan Dikirim</div>
                  <div class="text-xs text-slate-500">Gratis ongkir</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if($banners->count() > 0)
  <section class="max-w-7xl mx-auto px-4 mt-8 relative z-10" data-aos="fade-up" data-aos-duration="600">
    <div id="bannerCarousel" class="relative rounded-3xl overflow-hidden bg-white border shadow-xl" style="border-color: #BCA88D">
      <div class="relative aspect-[16/6]">
        @foreach($banners as $index => $banner)
          <div class="banner-slide absolute inset-0 transition-opacity duration-500 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}" data-index="{{ $index }}">
            @if($banner->image_path)
              <img src="{{ asset('storage/'.$banner->image_path) }}" class="w-full h-full object-cover" alt="{{ $banner->title }}">
            @else
              <div class="w-full h-full flex items-center justify-center" style="background: linear-gradient(135deg, #3E3F29, #7D8D86)">
                <div class="text-white text-center">
                  <div class="text-3xl font-extrabold">{{ $banner->title }}</div>
                  @if($banner->subtitle)
                    <div class="mt-2 text-lg opacity-90">{{ $banner->subtitle }}</div>
                  @endif
                </div>
              </div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6">
              <h3 class="text-2xl font-bold text-white">{{ $banner->title }}</h3>
              @if($banner->subtitle)
                <p class="text-white/80 mt-1">{{ $banner->subtitle }}</p>
              @endif
              @if($banner->link_url)
                <a href="{{ $banner->link_url }}" class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white" style="background: #BCA88D">
                  Lihat Detail <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
              @endif
            </div>
          </div>
        @endforeach
      </div>
      @if($banners->count() > 1)
        <button class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white flex items-center justify-center shadow-lg transition-transform hover:scale-110" onclick="changeSlide(-1)">
          <i data-lucide="chevron-left" class="w-5 h-5" style="color: #3E3F29"></i>
        </button>
        <button class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white flex items-center justify-center shadow-lg transition-transform hover:scale-110" onclick="changeSlide(1)">
          <i data-lucide="chevron-right" class="w-5 h-5" style="color: #3E3F29"></i>
        </button>
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
          @foreach($banners as $index => $banner)
            <button class="w-2 h-2 rounded-full transition-all {{ $index === 0 ? 'bg-white scale-125' : 'bg-white/50' }}" onclick="goToSlide({{ $index }})"></button>
          @endforeach
        </div>
      @endif
    </div>
  </section>
  @endif

  <section id="menu" class="max-w-7xl mx-auto px-4 py-16">
    <div class="text-center mb-12" data-aos="fade-up" data-aos-duration="600">
      <h2 class="text-3xl md:text-4xl font-extrabold" style="color: #3E3F29">Menu Populer</h2>
      <p class="mt-3 text-slate-600 max-w-2xl mx-auto">Pilih dari berbagai menu katering terbaik yang telah disediakan oleh merchant terpercaya.</p>
    </div>

    @if($items->count() > 0)
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($items->take(8) as $menu)
          <div class="group rounded-3xl border bg-white overflow-hidden hover:shadow-xl transition-all duration-300 hover:-translate-y-1" 
               style="border-color: #BCA88D" 
               data-aos="fade-up" 
               data-aos-duration="400"
               data-aos-delay="{{ $loop->index * 50 }}">
            <div class="aspect-square relative overflow-hidden">
              @if($menu->photo_path)
                <img src="{{ asset('storage/'.$menu->photo_path) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" alt="{{ $menu->name }}">
              @else
                <div class="w-full h-full grid place-items-center" style="background: #F1F0E4">
                  <i data-lucide="utensils" class="w-12 h-12" style="color: #BCA88D"></i>
                </div>
              @endif
              <div class="absolute top-3 left-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold" style="background: #BCA88D; color: #3E3F29">
                  {{ $menu->category }}
                </span>
              </div>
            </div>
            <div class="p-4">
              <div class="font-bold text-lg line-clamp-1" style="color: #3E3F29">{{ $menu->name }}</div>
              <div class="flex items-center gap-1 mt-1 text-sm" style="color: #7D8D86">
                <i data-lucide="store" class="w-3.5 h-3.5"></i>
                {{ $menu->merchant->company_name ?? '' }}
              </div>
              @if($menu->merchant->city)
                <div class="flex items-center gap-1 mt-1 text-sm text-slate-500">
                  <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                  {{ $menu->merchant->city }}
                </div>
              @endif
              <div class="mt-4 flex items-center justify-between">
                <div class="font-extrabold text-xl" style="color: #3E3F29">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                <a href="{{ route('public.menu.show', $menu->id) }}"
                   class="px-4 py-2 rounded-xl font-semibold inline-flex items-center gap-1.5 text-sm"
                   style="background: #F1F0E4; color: #3E3F29"
                   onmouseover="this.style.background='#7D8D86'; this.style.color='white'"
                   onmouseout="this.style.background='#F1F0E4'; this.style.color='#3E3F29'">
                  Detail
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
      @if($items->count() > 8)
        <div class="text-center mt-8">
          <a href="{{ route('public.landing') }}#menu"
             class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-semibold"
             style="border: 2px solid #7D8D86; color: #7D8D86"
             onmouseover="this.style.background='#7D8D86'; this.style.color='white'"
             onmouseout="this.style.background='transparent'; this.style.color='#7D8D86'">
            Lihat Semua Menu
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>
      @endif
    @else
      <div class="rounded-3xl border bg-white p-12 text-center" style="border-color: #BCA88D">
        <div class="mx-auto w-20 h-20 rounded-3xl grid place-items-center mb-4" style="background: #F1F0E4">
          <i data-lucide="utensils-crossed" class="w-10 h-10" style="color: #BCA88D"></i>
        </div>
        <div class="font-bold text-2xl" style="color: #3E3F29">Belum ada menu tersedia</div>
        <div class="mt-2 text-slate-600 max-w-md mx-auto">Saat ini belum ada menu yang tersedia. Silakan daftar sebagai merchant.</div>
      </div>
    @endif
  </section>

  <section id="merchants" class="py-16" style="background: white">
    <div class="max-w-7xl mx-auto px-4">
      <div class="text-center mb-12" data-aos="fade-up" data-aos-duration="600">
        <h2 class="text-3xl md:text-4xl font-extrabold" style="color: #3E3F29">Merchant Terpopuler</h2>
        <p class="mt-3 text-slate-600 max-w-2xl mx-auto">Bergabung dengan merchant terbaik yang telah dipercaya oleh banyak pelanggan.</p>
      </div>

      @if(isset($merchants) && $merchants->count() > 0)
        <div class="grid md:grid-cols-3 gap-6">
          @foreach($merchants->take(6) as $merchant)
            <div class="group rounded-3xl border p-6 hover:shadow-xl transition-all duration-300" 
                 style="border-color: #BCA88D" 
                 data-aos="fade-up" 
                 data-aos-duration="400"
                 data-aos-delay="{{ $loop->index * 100 }}">
              <div class="flex items-start gap-4">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-white font-bold text-xl" style="background: #7D8D86">
                  {{ substr($merchant->company_name, 0, 1) }}
                </div>
                <div class="flex-1">
                  <h3 class="font-bold text-lg" style="color: #3E3F29">{{ $merchant->company_name }}</h3>
                  <div class="flex items-center gap-1 mt-1 text-sm text-slate-500">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    {{ $merchant->city ?? 'Kota belum diatur' }}
                  </div>
                </div>
              </div>
              @if($merchant->description)
                <p class="mt-4 text-sm text-slate-600 line-clamp-2">{{ $merchant->description }}</p>
              @endif
              <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('customer.merchants.show', $merchant->id) }}"
                   class="text-sm font-semibold"
                   style="color: #7D8D86">
                   Lihat Menu
                </a>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-center py-8">
          <p class="text-slate-500">Belum ada merchant yang terdaftar.</p>
        </div>
      @endif
    </div>
  </section>

  <section id="cara-kerja" class="py-20" style="background: #F1F0E4">
    <div class="max-w-7xl mx-auto px-4">
      <div class="text-center mb-16" data-aos="fade-up" data-aos-duration="600">
        <h2 class="text-3xl md:text-4xl font-extrabold" style="color: #3E3F29">Cara Kerja</h2>
        <p class="mt-3 text-slate-600 max-w-xl mx-auto">Tiga langkah mudah untuk memesan katering untuk kantor Anda.</p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <div class="text-center" data-aos="fade-up" data-aos-duration="600" data-aos-delay="0">
          <div class="w-20 h-20 mx-auto rounded-3xl flex items-center justify-center mb-6" style="background: #7D8D86">
            <i data-lucide="search" class="w-10 h-10 text-white"></i>
          </div>
          <h3 class="text-xl font-bold" style="color: #3E3F29">1. Pilih Menu</h3>
          <p class="mt-3 text-slate-600">Telusuri berbagai menu katering dari merchant terpercaya. Filter berdasarkan kota, kategori, dan budget.</p>
        </div>
        <div class="text-center" data-aos="fade-up" data-aos-duration="600" data-aos-delay="150">
          <div class="w-20 h-20 mx-auto rounded-3xl flex items-center justify-center mb-6" style="background: #BCA88D">
            <i data-lucide="shopping-cart" class="w-10 h-10 text-white"></i>
          </div>
          <h3 class="text-xl font-bold" style="color: #3E3F29">2. Pesan</h3>
          <p class="mt-3 text-slate-600">Pilih menu yang diinginkan, tentukan jumlah porsi, dan lanjut ke pembayaran dengan mudah.</p>
        </div>
        <div class="text-center" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
          <div class="w-20 h-20 mx-auto rounded-3xl flex items-center justify-center mb-6" style="background: #3E3F29">
            <i data-lucide="truck" class="w-10 h-10 text-white"></i>
          </div>
          <h3 class="text-xl font-bold" style="color: #3E3F29">3. Diantar</h3>
          <p class="mt-3 text-slate-600">Pesanan akan diantar ke Alamat Anda pada waktu yang ditentukan. Nikmati makan siang tanpa ribet!</p>
        </div>
      </div>
    </div>
  </section>

  <section class="py-16" style="background: #3E3F29">
    <div class="max-w-4xl mx-auto px-4 text-center" data-aos="zoom-in" data-aos-duration="600">
      <h2 class="text-3xl md:text-4xl font-extrabold text-white">Siap Memesan?</h2>
      <p class="mt-4 text-white/80 max-w-2xl mx-auto">Daftar sekarang dan nikmati kemudahan memesan katering untuk kebutuhan lunch kantor Anda.</p>
      <div class="mt-8 flex flex-wrap justify-center gap-4">
        <a href="{{ route('register') }}"
           class="px-8 py-4 rounded-2xl font-bold inline-flex items-center gap-2"
           style="background: #7D8D86; color: white"
           onmouseover="this.style.background='#BCA88D'"
           onmouseout="this.style.background='#7D8D86'">
          <i data-lucide="user-plus" class="w-5 h-5"></i>
          Daftar Sekarang
        </a>
        <a href="{{ route('login') }}"
           class="px-8 py-4 rounded-2xl font-bold inline-flex items-center gap-2"
           style="border: 2px solid white; color: white"
           onmouseover="this.style.background='white'; this.style.color='#3E3F29'"
           onmouseout="this.style.background='transparent'; this.style.color='white'">
          <i data-lucide="log-in" class="w-5 h-5"></i>
          Login
        </a>
      </div>
    </div>
  </section>

  <footer style="background: #2d2e20">
    <div class="max-w-7xl mx-auto px-4 py-12">
      <div class="grid md:grid-cols-4 gap-8">
        <div class="md:col-span-2">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-10 h-10 rounded-2xl grid place-items-center" style="background: #7D8D86">
              <i data-lucide="utensils-crossed" class="w-5 h-5 text-white"></i>
            </div>
            <div class="font-extrabold text-white text-lg">Marketplace Katering</div>
          </div>
          <p class="text-white/70 text-sm leading-relaxed max-w-md">
            Platform pemesanan katering terbaik untuk kebutuhan lunch kantor Anda. Temukan merchant terpercaya dengan menu berkualitas.
          </p>
          <div class="mt-6 flex items-center gap-4">
            <a href="#" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/10 hover:bg-white/20 transition">
              <i data-lucide="facebook" class="w-5 h-5 text-white"></i>
            </a>
            <a href="#" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/10 hover:bg-white/20 transition">
              <i data-lucide="instagram" class="w-5 h-5 text-white"></i>
            </a>
            <a href="#" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/10 hover:bg-white/20 transition">
              <i data-lucide="twitter" class="w-5 h-5 text-white"></i>
            </a>
          </div>
        </div>
        <div>
          <h4 class="font-bold text-white mb-4">Navigasi</h4>
          <ul class="space-y-2">
            <li><a href="{{ route('public.landing') }}" class="text-white/70 hover:text-white text-sm transition">Home</a></li>
            <li><a href="#menu" class="text-white/70 hover:text-white text-sm transition">Menu</a></li>
            <li><a href="#merchants" class="text-white/70 hover:text-white text-sm transition">Merchant</a></li>
            <li><a href="{{ route('login') }}" class="text-white/70 hover:text-white text-sm transition">Login</a></li>
            <li><a href="{{ route('register') }}" class="text-white/70 hover:text-white text-sm transition">Register</a></li>
          </ul>
        </div>
        <div>
          <h4 class="font-bold text-white mb-4">Kontak</h4>
          <ul class="space-y-3 text-white/70 text-sm">
            <li class="flex items-center gap-2">
              <i data-lucide="mail" class="w-4 h-4"></i>
              info@marketplacekatering.test
            </li>
            <li class="flex items-center gap-2">
              <i data-lucide="phone" class="w-4 h-4"></i>
              +62 812 3456 7890
            </li>
            <li class="flex items-center gap-2">
              <i data-lucide="map-pin" class="w-4 h-4"></i>
              Bandar Lampung, Indonesia
            </li>
          </ul>
        </div>
      </div>
      <div class="mt-10 pt-6 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="text-white/50 text-sm">
          © {{ date('Y') }} Marketplace Katering. All rights reserved.
        </div>
        <div class="flex items-center gap-6 text-sm">
          <a href="#" class="text-white/50 hover:text-white transition">Privacy Policy</a>
          <a href="#" class="text-white/50 hover:text-white transition">Terms of Service</a>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      once: true,
      offset: 50,
      duration: 600,
      easing: 'ease-out-cubic'
    });

    lucide.createIcons();

    let currentSlide = 0;
    const totalSlides = {{ $banners->count() }};

    function showSlide(index) {
      currentSlide = ((index % totalSlides) + totalSlides) % totalSlides;
      document.querySelectorAll('.banner-slide').forEach((slide, i) => {
        slide.classList.toggle('opacity-100', i === currentSlide);
        slide.classList.toggle('opacity-0', i !== currentSlide);
      });
      document.querySelectorAll('#bannerCarousel .absolute.bottom-4 button').forEach((btn, i) => {
        btn.classList.toggle('bg-white', i === currentSlide);
        btn.classList.toggle('scale-125', i === currentSlide);
        btn.classList.toggle('bg-white/50', i !== currentSlide);
      });
    }

    function changeSlide(direction) {
      showSlide(currentSlide + direction);
    }

    function goToSlide(index) {
      showSlide(index);
    }

    if (totalSlides > 1) {
      setInterval(() => changeSlide(1), 5000);
    }
  </script>
</body>
</html>
