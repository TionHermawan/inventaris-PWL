<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-shopee-heading">Log In</h2>
        <p class="text-shopee-muted text-sm mt-1">Silakan masuk ke akun inventaris Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-xs uppercase tracking-wide text-shopee-muted font-bold" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-5">
            <x-input-label for="password" :value="__('Password')" class="text-xs uppercase tracking-wide text-shopee-muted font-bold" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" 
                            placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <!-- Remember Me -->
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-shopee-border text-shopee-primary shadow-sm focus:ring-shopee-primary" name="remember">
                <span class="ms-2 text-sm text-shopee-muted">{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-shopee-primary hover:underline font-medium" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <div class="mt-8">
            <x-primary-button class="w-full py-3 text-sm">
                {{ __('MASUK SEKARANG') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <div class="mt-8 pt-6 border-t border-shopee-border text-center">
                <p class="text-sm text-shopee-muted">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-shopee-primary font-bold hover:underline">
                        Daftar Gratis
                    </a>
                </p>
            </div>
        @endif
    </form>
</x-guest-layout>
