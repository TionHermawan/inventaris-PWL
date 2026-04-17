<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Stock;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $stockInToday = Stock::where('type', 'in')
            ->whereDate('created_at', Carbon::today())
            ->sum('quantity');

        // Get stock summary for the last 7 days
        $last7Days = collect(range(6, 0))->map(function ($days) {
            return Carbon::today()->subDays($days)->format('Y-m-d');
        });

        // Query daily stocks
        $stockInDaily = Stock::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(quantity) as total')
        )
        ->where('type', 'in')
        ->whereDate('created_at', '>=', Carbon::today()->subDays(6))
        ->groupBy('date')
        ->pluck('total', 'date');

        $stockOutDaily = Stock::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(quantity) as total')
        )
        ->where('type', 'out')
        ->whereDate('created_at', '>=', Carbon::today()->subDays(6))
        ->groupBy('date')
        ->pluck('total', 'date');

        $chartDates = [];
        $chartDataIn = [];
        $chartDataOut = [];

        foreach ($last7Days as $date) {
            $formattedDate = Carbon::parse($date)->format('d M');
            $chartDates[] = $formattedDate;
            $chartDataIn[] = $stockInDaily[$date] ?? 0;
            $chartDataOut[] = $stockOutDaily[$date] ?? 0;
        }

        // New dashboard data
        $lowStockItems = Item::with('category')->where('quantity', '<', 5)->orderBy('quantity', 'asc')->take(10)->get();
        $totalAssetValue = Item::sum(DB::raw('quantity * price')) ?? 0;

        return view('dashboard', compact(
            'totalItems',
            'totalCategories',
            'stockInToday',
            'chartDates',
            'chartDataIn',
            'chartDataOut',
            'lowStockItems',
            'totalAssetValue'
        ));
    }
}
