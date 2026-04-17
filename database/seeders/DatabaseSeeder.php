<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin and Staff Users
        User::updateOrCreate(
            ['email' => 'admin@inventaris.com'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@inventaris.com'],
            [
                'name' => 'Staff Gudang',
                'password' => 'password',
                'role' => 'user',
            ]
        );

        // 2. Create 5 Categories
        $categories = [
            'Elektronik',
            'Furnitur',
            'Alat Tulis Kantor',
            'Kendaraan',
            'Peralatan Kebersihan'
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat], ['description' => "Manajemen inventaris kategori $cat"]);
        }

        // 3. Create 10 Items Dummy
        $items = [
            // Elektronik
            ['nama' => 'Laptop Asus ROG', 'sku' => 'EL-001', 'kategori' => 'Elektronik', 'satuan' => 'Unit', 'harga' => 15000000, 'stok' => 12],
            ['nama' => 'Monitor Dell 24 Inci', 'sku' => 'EL-002', 'kategori' => 'Elektronik', 'satuan' => 'Unit', 'harga' => 2500000, 'stok' => 8],
            ['nama' => 'Printer Epson L3110', 'sku' => 'EL-003', 'kategori' => 'Elektronik', 'satuan' => 'Unit', 'harga' => 3000000, 'stok' => 4], // Low stock

            // Furnitur
            ['nama' => 'Meja Kerja Kayu Jati', 'sku' => 'FU-001', 'kategori' => 'Furnitur', 'satuan' => 'Pcs', 'harga' => 1200000, 'stok' => 15],
            ['nama' => 'Kursi Ergonomis', 'sku' => 'FU-002', 'kategori' => 'Furnitur', 'satuan' => 'Pcs', 'harga' => 850000, 'stok' => 20],
            ['nama' => 'Lemari Besi Arsip', 'sku' => 'FU-003', 'kategori' => 'Furnitur', 'satuan' => 'Unit', 'harga' => 2100000, 'stok' => 2], // Low stock

            // Alat Tulis Kantor
            ['nama' => 'Kertas A4 Sinar Dunia', 'sku' => 'AT-001', 'kategori' => 'Alat Tulis Kantor', 'satuan' => 'Rim', 'harga' => 55000, 'stok' => 50],
            ['nama' => 'Spidol Whiteboard Snowman', 'sku' => 'AT-002', 'kategori' => 'Alat Tulis Kantor', 'satuan' => 'Pack', 'harga' => 85000, 'stok' => 30],

            // Kendaraan
            ['nama' => 'Motor Honda Vario Dinas', 'sku' => 'KD-001', 'kategori' => 'Kendaraan', 'satuan' => 'Unit', 'harga' => 22000000, 'stok' => 1], // Low stock

            // Peralatan Kebersihan
            ['nama' => 'Vacuum Cleaner Philips', 'sku' => 'PK-001', 'kategori' => 'Peralatan Kebersihan', 'satuan' => 'Unit', 'harga' => 1500000, 'stok' => 10],
        ];

        foreach ($items as $itemData) {
            $category = Category::where('name', $itemData['kategori'])->first();

            $item = Item::updateOrCreate(
                ['sku' => $itemData['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $itemData['nama'],
                    'unit' => $itemData['satuan'],
                    'price' => $itemData['harga'],
                    // Observer assumes quantity dynamically updates when stock records are inserted, 
                    // So we init Item at 0 then seed Stock
                    'quantity' => 0
                ]
            );

            // Seed Stock 'in' history (only if it doesn't already have one)
            if ($item->stocks()->count() == 0) {
                Stock::create([
                    'item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $itemData['stok'],
                    'note' => 'Pendataan stok awal (Seeder)'
                ]);
            }
        }
    }
}
