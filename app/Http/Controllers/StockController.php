<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('item')->latest()->paginate(10);
        return view('stocks.index', compact('stocks'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get();
        return view('stocks.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $item = Item::findOrFail($request->item_id);

            // Validasi kalkulasi stok jika 'out' / keluar
            if ($request->type === 'out') {
                $totalIn = Stock::where('item_id', $item->id)->where('type', 'in')->sum('quantity');
                $totalOut = Stock::where('item_id', $item->id)->where('type', 'out')->sum('quantity');
                $availableStock = $totalIn - $totalOut;

                if ($request->quantity > $availableStock) {
                    DB::rollBack(); // Pastikan di rollback meskipun di atas belum ada query insert/update form
                    return back()->withInput()->withErrors([
                        'quantity' => "Transaksi DICEKAL: Stok barang tidak mencukupi! Aktual stok " . $item->name . " saat ini hanya tersisa: " . $availableStock . " " . $item->unit
                    ]);
                }
            }

            // Insert Transaction jika lulus validasi
            Stock::create($request->only('item_id', 'type', 'quantity', 'note'));

            // Konfirmasi Transaksi
            DB::commit();

            return redirect()->route('stocks.index')->with('success', 'Transaksi riwayat stok berhasil dicatat ke sistem!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem yang tidak diketahui saat validasi transaksi: ' . $e->getMessage());
        }
    }
}
