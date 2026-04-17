<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMInventaris') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-shopee-heading bg-shopee-background">
        <div class="min-h-screen bg-shopee-background">
            
            @include('layouts.navigation')

            <!-- Page Heading (Optional, can be integrated in Nav or kept here) -->
            @if (isset($header))
                <header class="bg-white shadow-sm border-b border-shopee-border">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center">
                        <div class="bg-shopee-primary/10 text-shopee-primary px-3 py-1 rounded-md text-[10px] font-black uppercase tracking-widest mr-4">Sekarang Di</div>
                        <h2 class="font-black text-xl text-shopee-heading leading-tight tracking-tight">
                            {{ $header }}
                        </h2>
                    </div>
                </header>
            @endif

            <!-- Main Content Area -->
            <main class="py-10">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>

            <footer class="py-10 px-8 border-t border-shopee-border text-center text-xs text-shopee-muted bg-white/50 mt-10">
                <div class="max-w-7xl mx-auto">
                    <p class="font-bold">&copy; {{ date('Y') }} SIM INVENTARIS</p>
                    <p class="mt-1 opacity-60 italic">Sistem Manajemen Stok Terpadu & Profesional</p>
                </div>
            </footer>
        </div>
    </body>
</html>
