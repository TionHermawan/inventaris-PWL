<x-app-layout>
    <x-slot name="header">
        Kelompok Produk (Kategori)
    </x-slot>

    <div class="space-y-6">
        <!-- Action Header -->
        <div class="bg-white p-4 rounded-lg border border-shopee-border shadow-sm flex items-center justify-between">
            <div class="flex-1">
                <p class="text-sm text-shopee-muted">Kelola kategori untuk pengelompokan produk yang lebih teratur.</p>
            </div>
            
            <a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 bg-shopee-primary border border-transparent rounded-md font-bold text-sm text-white hover:bg-opacity-90 active:bg-shopee-primary focus:outline-none focus:border-shopee-primary focus:ring ring-shopee-secondary disabled:opacity-25 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kategori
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

        <!-- List Card -->
        <div class="bg-white rounded-lg border border-shopee-border shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-shopee-border">
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider w-16">ID</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Nama Kategori</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider">Deskripsi</th>
                            <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($categories as $category)
                            <tr class="hover:bg-shopee-secondary transition-colors group">
                                <td class="px-6 py-4 text-sm font-mono text-shopee-muted">
                                    #{{ $category->id }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-shopee-heading">{{ $category->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-shopee-muted">
                                    {{ $category->description ?: '-' }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-3">
                                        <a href="{{ route('categories.edit', $category) }}" class="text-shopee-primary hover:text-opacity-80 transition-colors">Edit</a>
                                        <div class="w-px h-4 bg-shopee-border"></div>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-shopee-muted hover:text-red-600 transition-colors">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-shopee-muted">
                                    Belum ada data kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($categories->hasPages())
                <div class="px-6 py-4 bg-white border-t border-shopee-border">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
