<x-auth title="Daftar" subtitle="Buat akun baru untuk memulai">
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama lengkap Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-5">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-5">
            <x-input-label for="role" :value="__('Daftar sebagai')" />
            <select id="role" name="role" class="w-full px-4 py-3 rounded-xl border-2 transition-all duration-200 focus:outline-none bg-white" style="border-color: #7D8D86" onfocus="this.style.borderColor='#BCA88D'" onblur="this.style.borderColor='#7D8D86'" onchange="toggleMerchantFields()">
                <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Kantor (Customer)</option>
                <option value="merchant" {{ old('role') == 'merchant' ? 'selected' : '' }}>Katering (Merchant)</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <div id="merchantFields" class="mt-4 space-y-4" style="display: none;">
            <div>
                <x-input-label for="company_name" :value="__('Nama Perusahaan Katering')" />
                <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_name" :value="old('company_name')" placeholder="Nama katering Anda" />
                <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="city" :value="__('Kota')" />
                <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')" placeholder="Kota beroperasi" />
                <x-input-error :messages="$errors->get('city')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="phone" :value="__('No. Telepon')" />
                <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" placeholder="Nomor telepon aktif" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
        </div>

        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-5">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Masukkan password lagi" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button>
                {{ __('Daftar') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center">
            <p class="text-sm" style="color: #7D8D86">
                Sudah punya akun?
                <a class="font-semibold hover:underline transition-colors" style="color: #3E3F29" href="{{ route('login') }}">
                    Login sekarang
                </a>
            </p>
        </div>
    </form>

    <script>
        function toggleMerchantFields() {
            const role = document.getElementById('role').value;
            const merchantFields = document.getElementById('merchantFields');
            const companyName = document.getElementById('company_name');
            
            if (role === 'merchant') {
                merchantFields.style.display = 'block';
                companyName.setAttribute('required', 'required');
            } else {
                merchantFields.style.display = 'none';
                companyName.removeAttribute('required');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            toggleMerchantFields();
        });
    </script>
</x-auth>
