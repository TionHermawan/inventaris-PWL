<x-app-layout>
    <x-slot name="header">
        Manajemen Produk
    </x-slot>

    <div class="space-y-6">
        <!-- Action Header -->
        <div class="bg-white p-4 rounded-lg border border-shopee-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4 flex-1">
                <!-- Search Form -->
                <form action="{{ route('items.index') }}" method="GET" class="relative flex-1 max-w-md">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-shopee-muted">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama produk atau SKU..." class="block w-full pl-10 pr-3 py-2 border border-shopee-border rounded-md leading-5 bg-white placeholder-shopee-muted focus:outline-none focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary sm:text-sm transition-all">
                </form>
            </div>
            
            <a href="{{ route('items.create') }}" class="inline-flex items-center px-4 py-2 bg-shopee-primary border border-transparent rounded-md font-bold text-sm text-white hover:bg-opacity-90 active:bg-shopee-primary focus:outline-none focus:border-shopee-primary focus:ring ring-shopee-secondary disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Produk Baru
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

        <!-- Data Table Card -->
        <div class="bg-white rounded-lg border border-shopee-border shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-shopee-border">
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Informasi Produk</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Satuan</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Harga Satuan</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($items as $item)
                            <tr class="hover:bg-shopee-secondary transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="ml-0">
                                            <div class="text-sm font-bold text-shopee-heading">{{ $item->name }}</div>
                                            <div class="text-xs text-shopee-muted mt-1 font-mono bg-gray-100 px-1 rounded inline-block">SKU: {{ $item->sku }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-medium text-shopee-body bg-gray-100 rounded-md">{{ $item->category->name ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-shopee-body">
                                    {{ $item->unit }}
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-shopee-heading">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('items.edit', $item) }}" class="text-shopee-primary hover:text-opacity-80 transition-colors">Edit</a>
                                        <div class="w-px h-4 bg-shopee-border"></div>
                                        <form action="{{ route('items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-shopee-muted hover:text-red-600 transition-colors">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="text-shopee-muted flex flex-col items-center">
                                        <svg class="h-12 w-12 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                        <p class="mt-4 text-sm font-medium">Belum ada data barang.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($items->hasPages())
                <div class="px-6 py-4 bg-white border-t border-shopee-border">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
