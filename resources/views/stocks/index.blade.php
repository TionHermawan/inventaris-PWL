<x-app-layout>
    <x-slot name="header">
        Riwayat Transaksi Stok
    </x-slot>

    <div class="space-y-6">
        <!-- Action Header -->
        <div class="bg-white p-4 rounded-lg border border-shopee-border shadow-sm flex items-center justify-between">
            <div class="flex-1">
                <p class="text-sm text-shopee-muted">Pantau arus masuk dan keluar barang secara real-time.</p>
            </div>
            
            <a href="{{ route('stocks.create') }}" class="inline-flex items-center px-4 py-2 bg-shopee-primary border border-transparent rounded-md font-bold text-sm text-white hover:bg-opacity-90 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
                Input Mutasi Stok
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded shadow-sm flex items-center">
                <svg class="h-5 w-5 text-emerald-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-emerald-800 text-sm font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Transaction Table -->
        <div class="bg-white rounded-lg border border-shopee-border shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-shopee-border">
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Waktu & Tanggal</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Detail Produk</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Tipe Aktivitas</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider text-right">Jumlah Perubahan</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($stocks as $stock)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-shopee-heading">{{ $stock->created_at->format('d M Y') }}</div>
                                    <div class="text-[10px] text-shopee-muted uppercase tracking-tighter">{{ $stock->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-shopee-heading">{{ $stock->item->name ?? '- (Produk Dihapus)' }}</div>
                                    <div class="text-[10px] text-shopee-muted font-mono uppercase">SKU: {{ $stock->item->sku ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($stock->type === 'in')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                            MASUK
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-shopee-secondary text-shopee-primary border border-shopee-border">
                                            KELUAR
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-sm font-bold {{ $stock->type === 'in' ? 'text-emerald-600' : 'text-shopee-primary' }}">
                                        {{ $stock->type === 'in' ? '+' : '-' }}{{ number_format($stock->quantity) }}
                                    </span>
                                    <span class="text-[10px] text-shopee-muted ml-0.5">{{ $stock->item->unit ?? '' }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-shopee-muted italic">
                                    {{ $stock->note ?: 'Tanpa catatan' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-shopee-muted italic">
                                    Belum ada riwayat transaksi stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($stocks->hasPages())
                <div class="px-6 py-4 bg-white border-t border-shopee-border">
                    {{ $stocks->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
