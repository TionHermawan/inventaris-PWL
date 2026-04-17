<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;

class ReportController extends Controller
{
    public function stock(Request $request)
    {
        $query = Item::with('category')
            ->withSum(['stocks as stock_in' => function ($query) {
                $query->where('type', 'in');
            }], 'quantity')
            ->withSum(['stocks as stock_out' => function ($query) {
                $query->where('type', 'out');
            }], 'quantity');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $items = $query->get()->map(function ($item) {
            $item->stock_in = $item->stock_in ?? 0;
            $item->stock_out = $item->stock_out ?? 0;
            $item->current_stock = $item->stock_in - $item->stock_out;
            $item->asset_value = $item->current_stock * $item->price;
            return $item;
        });

        $totalAssetValue = $items->sum('asset_value');
        $categories = Category::orderBy('name')->get();

        return view('reports.stock', compact('items', 'categories', 'totalAssetValue'));
    }
}
