<nav x-data="{ open: false }" class="bg-white border-b border-shopee-border sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center flex-1">
                <!-- Logo -->
                <div class="shrink-0 flex items-center mr-10">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 bg-shopee-primary rounded-xl flex items-center justify-center text-white font-black text-2xl shadow-lg transform group-hover:rotate-12 transition-transform duration-300">S</div>
                        <div class="flex flex-col">
                            <span class="font-black text-xl text-shopee-heading tracking-tighter leading-none">Stoku <span class="text-shopee-primary">SIM</span></span>
                            <span class="text-[9px] uppercase tracking-[0.2em] font-bold text-shopee-muted mt-1">Inventaris</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 lg:-my-px lg:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                            {{ __('Kategori') }}
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')">
                        {{ __('Daftar Barang') }}
                    </x-nav-link>

                    <x-nav-link :href="route('stocks.index')" :active="request()->routeIs('stocks.*')">
                        {{ __('Transaksi') }}
                    </x-nav-link>

                    <x-nav-link :href="route('reports.stock')" :active="request()->routeIs('reports.stock')">
                        {{ __('Laporan') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Right Side Settings/Actions -->
            <div class="hidden lg:flex lg:items-center">
                <!-- Notification Block (Separated) -->
                <div class="mr-4 pr-4 border-r border-shopee-border">
                    <button class="p-2.5 bg-gray-50 border border-shopee-border text-shopee-muted hover:text-shopee-primary hover:bg-shopee-secondary hover:border-shopee-primary/30 rounded-xl transition-all relative shadow-sm hover:scale-110 active:scale-95">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-0 right-0 block h-3 w-3 rounded-full bg-shopee-primary border-2 border-white shadow-sm animate-pulse"></span>
                    </button>
                </div>

                <!-- Settings Dropdown (Separated) -->
                <div class="ml-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border-2 border-shopee-primary/10 text-sm leading-4 font-black rounded-xl text-shopee-heading bg-white hover:bg-shopee-secondary hover:border-shopee-primary/30 focus:outline-none transition ease-in-out duration-150 shadow-sm group">
                                <div class="w-8 h-8 rounded-lg bg-shopee-primary flex items-center justify-center text-white font-black mr-3 shadow-inner group-hover:scale-110 transition-transform">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <div class="text-left">
                                    <div class="text-xs font-black">{{ Auth::user()->name }}</div>
                                    <div class="text-[9px] uppercase text-shopee-muted opacity-60 tracking-tighter">{{ Auth::user()->role ?? 'User' }}</div>
                                </div>

                                <div class="ml-1 text-shopee-muted group-hover:text-shopee-primary transition-colors">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Pengaturan Profil') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="text-red-600 font-bold">
                                    {{ __('Keluar') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-mr-2 flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-shopee-muted hover:text-shopee-primary hover:bg-shopee-secondary focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden bg-white border-t border-shopee-border shadow-2xl">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                    {{ __('Kategori') }}
                </x-responsive-nav-link>
            @endif

            <x-responsive-nav-link :href="route('items.index')" :active="request()->routeIs('items.*')">
                {{ __('Daftar Barang') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('stocks.index')" :active="request()->routeIs('stocks.*')">
                {{ __('Transaksi') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('reports.stock')" :active="request()->routeIs('reports.stock')">
                {{ __('Laporan') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-shopee-border bg-gray-50">
            <div class="px-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-shopee-primary flex items-center justify-center text-white font-black shadow-md">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-black text-base text-shopee-heading">{{ Auth::user()->name }}</div>
                    <div class="font-bold text-sm text-shopee-muted">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Pengaturan Profil') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-red-600 font-bold">
                        {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
