<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Input Transaksi Stok') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if ($errors->has('quantity'))
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Gagal!</strong>
                            <span class="block sm:inline">{{ $errors->first('quantity') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Gagal!</strong>
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('stocks.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Input Barang -->
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Pilih Barang</label>
                                <select name="item_id" class="shadow-sm border border-gray-300 dark:border-gray-700 rounded w-full py-2 px-3 text-gray-700 dark:text-white dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    <option value="" disabled selected>-- Pilih Barang --</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->sku }} - {{ $item->name }} ({{ $item->unit }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('item_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Input Tipe Transaksi -->
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Tipe Transaksi</label>
                                <select name="type" class="shadow-sm border border-gray-300 dark:border-gray-700 rounded w-full py-2 px-3 text-gray-700 dark:text-white dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                    <option value="" disabled selected>-- Pilih Tipe --</option>
                                    <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Stok Masuk (Penambahan)</option>
                                    <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Stok Keluar (Pengurangan)</option>
                                </select>
                                @error('type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Input Kuantitas -->
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Jumlah</label>
                                <input type="number" name="quantity" value="{{ old('quantity') }}" min="1" class="shadow-sm appearance-none border border-gray-300 dark:border-gray-700 rounded w-full py-2 px-3 text-gray-700 dark:text-white dark:bg-gray-900 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <!-- Kita hide validasi error biasa untuk memprioritaskan flash alert kustom merah overdraft di atas -->
                            </div>

                            <!-- Input Note -->
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Catatan (Opsional)</label>
                                <textarea name="note" class="shadow-sm border border-gray-300 dark:border-gray-700 rounded w-full py-2 px-3 text-gray-700 dark:text-white dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('note') }}</textarea>
                                @error('note') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-4 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Catat Transaksi
                            </button>
                            <a href="{{ route('stocks.index') }}" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
