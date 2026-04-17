<x-app-layout>
    <x-slot name="header">
        Edit Data Produk
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg border border-shopee-border shadow-sm overflow-hidden text-shopee-heading">
            <div class="p-8">
                <form action="{{ route('items.update', $item) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        <!-- Input Nama -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-bold mb-2">Nama Produk <span class="text-shopee-primary">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $item->name) }}" 
                                class="block w-full px-4 py-2 border border-shopee-border rounded-md text-shopee-body focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary transition-all sm:text-sm" 
                                placeholder="Masukkan nama lengkap produk..."
                                required>
                            @error('name') <p class="text-shopee-primary text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Input Kategori -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Kategori <span class="text-shopee-primary">*</span></label>
                            <div class="relative">
                                <select name="category_id" 
                                    class="block w-full pl-4 pr-10 py-2 border border-shopee-border rounded-md text-shopee-body focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary transition-all sm:text-sm appearance-none cursor-pointer bg-white" 
                                    required>
                                    <option value="" disabled>-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ (old('category_id') ?? $item->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-shopee-muted">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </div>
                            </div>
                            @error('category_id') <p class="text-shopee-primary text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Input SKU -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Kode SKU <span class="text-shopee-primary">*</span></label>
                            <input type="text" name="sku" value="{{ old('sku', $item->sku) }}" 
                                class="block w-full px-4 py-2 border border-shopee-border rounded-md text-shopee-body focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary transition-all sm:text-sm font-mono" 
                                placeholder="Contoh: ELK-001"
                                required>
                            @error('sku') <p class="text-shopee-primary text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Input Unit/Satuan -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Satuan Unit <span class="text-shopee-primary">*</span></label>
                            <input type="text" name="unit" value="{{ old('unit', $item->unit) }}" 
                                class="block w-full px-4 py-2 border border-shopee-border rounded-md text-shopee-body focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary transition-all sm:text-sm" 
                                placeholder="Misal: Pcs, Kg, Box..."
                                required>
                            @error('unit') <p class="text-shopee-primary text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Input Price -->
                        <div>
                            <label class="block text-sm font-bold mb-2">Harga Jual (Rp) <span class="text-shopee-primary">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-shopee-muted sm:text-sm">Rp</span>
                                </div>
                                <input type="number" name="price" value="{{ old('price', $item->price) }}" min="0" 
                                    class="block w-full pl-10 pr-4 py-2 border border-shopee-border rounded-md text-shopee-body focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary transition-all sm:text-sm" 
                                    placeholder="0"
                                    required>
                            </div>
                            @error('price') <p class="text-shopee-primary text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-8 border-t border-gray-50">
                        <a href="{{ route('items.index') }}" class="text-sm font-bold text-shopee-muted hover:text-shopee-heading transition-colors">Batal</a>
                        <button type="submit" class="inline-flex items-center px-8 py-2.5 bg-shopee-primary border border-transparent rounded-md font-bold text-sm text-white hover:bg-opacity-90 active:bg-shopee-primary focus:outline-none transition ease-in-out duration-150 shadow-md">
                            Perbarui Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <p class="mt-4 text-xs text-shopee-muted text-center italic">Kolom bertanda <span class="text-shopee-primary">*</span> wajib diisi.</p>
    </div>
</x-app-layout>
