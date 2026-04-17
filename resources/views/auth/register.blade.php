<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-shopee-heading">Daftar Akun</h2>
        <p class="text-shopee-muted text-sm mt-1">Buat akun untuk mengelola inventaris Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-xs uppercase tracking-wide text-shopee-muted font-bold" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama Anda" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-5">
            <x-input-label for="email" :value="__('Alamat Email')" class="text-xs uppercase tracking-wide text-shopee-muted font-bold" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="email@contoh.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" class="text-xs uppercase tracking-wide text-shopee-muted font-bold" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" 
                            placeholder="Sandi minimal 8 karakter" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-5">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-xs uppercase tracking-wide text-shopee-muted font-bold" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" 
                            placeholder="Ketik ulang sandi" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-8">
            <x-primary-button class="w-full py-3 text-sm">
                {{ __('DAFTAR SEKARANG') }}
            </x-primary-button>
        </div>

        <div class="mt-8 pt-6 border-t border-shopee-border text-center">
            <p class="text-sm text-shopee-muted">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-shopee-primary font-bold hover:underline">
                    Log In Di Sini
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
