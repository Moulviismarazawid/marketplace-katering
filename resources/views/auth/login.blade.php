<x-auth title="Masuk" subtitle="Silakan masuk ke akun Anda">
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        @if(request('redirect'))
            <input type="hidden" name="redirect" value="{{ request('redirect') }}">
        @endif

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember" style="accent-color: #3E3F29">
                <span class="ml-2 text-sm" style="color: #7D8D86">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-medium hover:underline transition-colors" style="color: #3E3F29" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <div class="mt-6">
            <x-primary-button>
                {{ __('Masuk') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center">
            <p class="text-sm" style="color: #7D8D86">
                Belum punya akun?
                <a class="font-semibold hover:underline transition-colors" style="color: #3E3F29" href="{{ route('register') }}">
                    Daftar sekarang
                </a>
            </p>
        </div>
    </form>
</x-auth>
