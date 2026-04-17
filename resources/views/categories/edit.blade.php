<x-app-layout>
    <x-slot name="header">
        Edit Kategori
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-lg border border-shopee-border shadow-sm overflow-hidden">
            <div class="p-8">
                <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-shopee-heading text-sm font-bold mb-2">Nama Kategori</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" 
                            class="block w-full px-4 py-2 border border-shopee-border rounded-md text-shopee-body focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary transition-all sm:text-sm" 
                            placeholder="Contoh: Elektronik, Pakaian, dll."
                            required>
                        @error('name') <p class="text-shopee-primary text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-shopee-heading text-sm font-bold mb-2">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="4" 
                            class="block w-full px-4 py-2 border border-shopee-border rounded-md text-shopee-body focus:ring-1 focus:ring-shopee-primary focus:border-shopee-primary transition-all sm:text-sm"
                            placeholder="Berikan keterangan singkat mengenai kategori ini...">{{ old('description', $category->description) }}</textarea>
                        @error('description') <p class="text-shopee-primary text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-50">
                        <a href="{{ route('categories.index') }}" class="text-sm font-bold text-shopee-muted hover:text-shopee-heading transition-colors">Batal</a>
                        <button type="submit" class="inline-flex items-center px-6 py-2 bg-shopee-primary border border-transparent rounded-md font-bold text-sm text-white hover:bg-opacity-90 active:bg-shopee-primary focus:outline-none transition ease-in-out duration-150 shadow-sm">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
