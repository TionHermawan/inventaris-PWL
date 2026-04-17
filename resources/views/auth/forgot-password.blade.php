<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-shopee-heading">Lupa Password?</h2>
        <p class="text-shopee-muted text-sm mt-1">Lupa password? Tidak masalah. Beri tahu kami alamat email Anda dan kami akan mengirimkan link reset password.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" class="text-xs uppercase tracking-wide text-shopee-muted font-bold" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="email@contoh.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-8">
            <x-primary-button class="w-full py-3 text-sm">
                {{ __('KIRIM LINK RESET PASSWORD') }}
            </x-primary-button>
        </div>

        <div class="mt-8 pt-6 border-t border-shopee-border text-center">
            <a href="{{ route('login') }}" class="text-sm text-shopee-muted hover:text-shopee-primary font-medium hover:underline">
                &larr; Kembali ke halaman Log In
            </a>
        </div>
    </form>
</x-guest-layout>
