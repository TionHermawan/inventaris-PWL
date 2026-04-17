<x-app-layout>
    <x-slot name="header">
        Ringkasan Bisnis
    </x-slot>

    <div class="space-y-8">
        <!-- Banner/Welcome -->
        <div class="bg-white p-8 rounded-xl border border-shopee-border shadow-sm overflow-hidden relative">
            <div class="relative z-10">
                <h2 class="text-2xl font-extrabold text-shopee-heading tracking-tight">Halo, {{ auth()->user()->name }}! 👋</h2>
                <p class="text-shopee-body mt-2 text-lg">Berikut adalah ringkasan operasional inventaris Anda hari ini.</p>
            </div>
            <div class="absolute right-0 top-0 h-full w-32 bg-shopee-primary/5 -skew-x-12 transform translate-x-16"></div>
        </div>

        <!-- Stoku Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-xl border border-shopee-border shadow-sm hover:border-shopee-primary/30 transition-all cursor-default group">
                <div class="text-shopee-muted text-xs font-bold uppercase tracking-widest mb-3">Total Kategori</div>
                <div class="flex items-end justify-between">
                    <div class="text-4xl font-black text-shopee-heading tracking-tighter">{{ $totalCategories }}</div>
                    <div class="p-2 bg-blue-50 rounded-lg text-blue-500 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
            </div>
            
            <div class="bg-white p-6 rounded-xl border border-shopee-border shadow-sm hover:border-shopee-primary/30 transition-all cursor-default group">
                <div class="text-shopee-muted text-xs font-bold uppercase tracking-widest mb-3">Total Barang</div>
                <div class="flex items-end justify-between">
                    <div class="text-4xl font-black text-shopee-heading tracking-tighter">{{ $totalItems }}</div>
                    <div class="p-2 bg-orange-50 rounded-lg text-shopee-primary group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border border-shopee-border shadow-sm hover:border-shopee-primary/30 transition-all cursor-default group">
                <div class="text-shopee-muted text-xs font-bold uppercase tracking-widest mb-3">Stok Masuk (Hari Ini)</div>
                <div class="flex items-end justify-between">
                    <div class="text-4xl font-black text-shopee-heading tracking-tighter">{{ $stockInToday }}</div>
                    <div class="p-2 bg-emerald-50 rounded-lg text-emerald-500 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl border-l-4 border-l-shopee-primary border-y border-r border-shopee-border shadow-md transition-all group">
                <div class="text-shopee-primary text-xs font-black uppercase tracking-widest mb-3">Nilai Aset Terdaftar</div>
                <div class="text-2xl font-black text-shopee-heading flex items-baseline">
                    <span class="text-sm font-bold mr-1">Rp</span>
                    {{ number_format($totalAssetValue, 0, ',', '.') }}
                </div>
                <p class="text-shopee-muted text-[10px] mt-2 font-bold uppercase">Estimasi Nilai Total</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Low Stock Section -->
            <div class="lg:col-span-1 bg-white rounded-xl border border-shopee-border shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 border-b border-shopee-border flex items-center justify-between bg-gray-50/50">
                    <h3 class="font-black text-shopee-heading flex items-center">
                        <svg class="w-4 h-4 mr-2 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Peringatan Stok
                    </h3>
                    <span class="px-2 py-1 bg-red-100 text-red-700 text-[10px] font-black uppercase rounded-full">Kritis</span>
                </div>
                <div class="flex-1 overflow-y-auto max-h-[420px] custom-scrollbar">
                    @if(isset($lowStockItems) && $lowStockItems->count() > 0)
                        <div class="divide-y divide-gray-100">
                            @foreach($lowStockItems as $item)
                                <div class="p-5 hover:bg-shopee-secondary/30 transition-colors group">
                                    <div class="flex justify-between items-start">
                                        <div class="flex-1 pr-4">
                                            <div class="font-bold text-shopee-heading group-hover:text-shopee-primary transition-colors">{{ $item->name }}</div>
                                            <div class="flex items-center mt-1">
                                                <span class="text-[10px] bg-gray-100 text-shopee-muted px-1.5 py-0.5 rounded font-bold uppercase tracking-tighter">{{ $item->category->name ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-red-600 font-black text-lg leading-none">{{ $item->quantity }}</div>
                                            <div class="text-shopee-muted text-[9px] font-bold uppercase tracking-widest mt-1">{{ $item->unit }} Sisa</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-12 text-center">
                            <div class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="h-8 w-8 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-shopee-heading font-bold">Stok Aman</p>
                            <p class="text-shopee-muted text-xs mt-1">Semua barang memiliki jumlah yang cukup.</p>
                        </div>
                    @endif
                </div>
                <div class="p-4 bg-gray-50/50 border-t border-shopee-border text-center">
                    <a href="{{ route('items.index') }}" class="text-xs font-bold text-shopee-primary hover:text-shopee-primary/80 transition-colors uppercase tracking-widest">
                        Lihat Inventaris Lengkap &rarr;
                    </a>
                </div>
            </div>

            <!-- Stock Activity Chart -->
            <div class="lg:col-span-2 bg-white rounded-xl border border-shopee-border shadow-sm p-6 flex flex-col relative overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
                    <div>
                        <h3 class="font-black text-shopee-heading text-lg">Aktivitas Stok</h3>
                        <p class="text-shopee-muted text-xs">Pergerakan barang dalam 7 hari terakhir</p>
                    </div>
                    <div class="flex items-center space-x-6 text-[10px] font-black uppercase tracking-widest bg-gray-50 px-4 py-2 rounded-lg border border-shopee-border shadow-inner">
                        <div class="flex items-center">
                            <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full mr-2 shadow-sm shadow-emerald-200"></span>
                            <span class="text-emerald-700">Masuk</span>
                        </div>
                        <div class="flex items-center border-l border-shopee-border pl-6">
                            <span class="w-2.5 h-2.5 bg-shopee-primary rounded-full mr-2 shadow-sm shadow-orange-200"></span>
                            <span class="text-shopee-primary">Keluar</span>
                        </div>
                    </div>
                </div>
                <div class="flex-1 min-h-[350px]">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Configuration -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('stockChart').getContext('2d');
            
            const gradientIn = ctx.createLinearGradient(0, 0, 0, 400);
            gradientIn.addColorStop(0, 'rgba(16, 185, 129, 0.15)');
            gradientIn.addColorStop(1, 'rgba(16, 185, 129, 0)');

            const gradientOut = ctx.createLinearGradient(0, 0, 0, 400);
            gradientOut.addColorStop(0, 'rgba(238, 77, 45, 0.15)');
            gradientOut.addColorStop(1, 'rgba(238, 77, 45, 0)');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartDates ?? []) !!},
                    datasets: [
                        {
                            label: 'Masuk',
                            data: {!! json_encode($chartDataIn ?? []) !!},
                            borderColor: '#10b981',
                            backgroundColor: gradientIn,
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointBackgroundColor: '#fff',
                            pointBorderWidth: 2
                        },
                        {
                            label: 'Keluar',
                            data: {!! json_encode($chartDataOut ?? []) !!},
                            borderColor: '#ee4d2d',
                            backgroundColor: gradientOut,
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointBackgroundColor: '#fff',
                            pointBorderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f3f4f6' },
                            ticks: { precision: 0, color: '#999' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#999' }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
