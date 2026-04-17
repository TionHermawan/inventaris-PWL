<x-app-layout>
    <x-slot name="header">
        Laporan Inventaris
    </x-slot>

    <div class="space-y-6 print:space-y-0">
        <!-- Filter & Header -->
        <div class="bg-white p-4 rounded-lg border border-shopee-border shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 print:hidden">
            <div class="flex-1">
                <form action="{{ route('reports.stock') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                    <div class="relative flex-1 max-w-xs">
                        <select name="category_id" class="block w-full pl-3 pr-10 py-2 text-sm border border-shopee-border rounded-md bg-white focus:outline-none focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary transition-all appearance-none cursor-pointer">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-shopee-muted">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-shopee-heading font-bold text-sm rounded-md transition-colors border border-shopee-border">
                        Terapkan Filter
                    </button>
                </form>
            </div>
            
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-white border border-shopee-border rounded-md font-bold text-sm text-shopee-heading hover:bg-gray-50 transition-all shadow-sm">
                <svg class="w-4 h-4 mr-2 text-shopee-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2-2h6a2 2 0 002 2z" />
                </svg>
                Cetak Laporan
            </button>
        </div>

        <!-- Report Content -->
        <div class="bg-white rounded-lg border border-shopee-border shadow-sm overflow-hidden print:border-none print:shadow-none">
            <div class="p-6 print:p-0">
                
                <div class="hidden print:block mb-10 text-center">
                    <div class="flex items-baseline justify-center gap-2 mb-2">
                        <span class="text-3xl font-black text-shopee-primary">Stoku</span>
                        <span class="text-3xl font-black text-shopee-heading">SIM</span>
                    </div>
                    <h1 class="text-xl font-bold text-shopee-heading uppercase tracking-widest border-b-2 border-shopee-heading inline-block pb-1">Laporan Inventaris Barang</h1>
                    <div class="flex justify-center gap-6 mt-4 text-xs text-shopee-body">
                        <p><span class="font-bold">Kategori:</span> {{ request('category_id') ? $categories->firstWhere('id', request('category_id'))->name ?? 'Semua' : 'Semua Kategori' }}</p>
                        <p><span class="font-bold">Tanggal Cetak:</span> {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }}</p>
                    </div>
                </div>

                <div class="overflow-x-auto print:overflow-visible">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-shopee-border print:bg-gray-100">
                                <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider print:px-2 print:py-2">Detail Barang</th>
                                <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider print:px-2 print:py-2">Kategori</th>
                                <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider text-right print:px-2 print:py-2">Harga/Unit</th>
                                <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider text-right print:px-2 print:py-2">Sisa Stok</th>
                                <th class="px-6 py-4 text-xs font-bold text-shopee-muted uppercase tracking-wider text-right print:px-2 print:py-2">Nilai Aset</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 print:divide-y-0">
                            @forelse($items as $item)
                                <tr class="hover:bg-gray-50 transition-colors print:border-b print:border-gray-200">
                                    <td class="px-6 py-4 print:px-2 print:py-2">
                                        <div class="text-sm font-bold text-shopee-heading">{{ $item->name }}</div>
                                        <div class="text-[10px] text-shopee-muted font-mono uppercase">SKU: {{ $item->sku }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-shopee-body print:px-2 print:py-2">
                                        {{ $item->category->name ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm text-shopee-body print:px-2 print:py-2">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-right print:px-2 print:py-2">
                                        <span class="text-sm font-bold {{ $item->current_stock <= 5 ? 'text-red-600' : 'text-shopee-heading' }}">
                                            {{ $item->current_stock }} {{ $item->unit }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-bold text-shopee-heading print:px-2 print:py-2">
                                        Rp {{ number_format($item->asset_value, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-shopee-muted italic">
                                        Data barang tidak ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-shopee-secondary print:bg-gray-100 font-bold">
                                <td colspan="4" class="px-6 py-5 text-right text-shopee-primary uppercase tracking-wider print:px-2 print:py-2">Total Estimasi Nilai Aset</td>
                                <td class="px-6 py-5 text-right text-lg text-shopee-primary print:px-2 print:py-2">
                                    Rp {{ number_format($totalAssetValue, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body { background: white !important; }
            nav, header { display: none !important; }
            .py-6 { padding: 0 !important; }
            @page { size: A4 portrait; margin: 1cm; }
        }
    </style>
</x-app-layout>
