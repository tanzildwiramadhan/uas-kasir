<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts  = Product::count();
        $totalSales     = Sale::count();
        $totalPurchases = Purchase::count();
        $totalSuppliers = Supplier::count();

        $totalRevenue  = Sale::sum('total');
        $totalSpending = Purchase::sum('total');

        $recentSales     = Sale::with(['user', 'customer'])->latest()->take(5)->get();
        $recentPurchases = Purchase::with(['user', 'supplier'])->latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<=', \DB::raw('stock_min'))->take(5)->get();

        return view('dashboard.index', compact(
            'totalProducts',
            'totalSales',
            'totalPurchases',
            'totalSuppliers',
            'totalRevenue',
            'totalSpending',
            'recentSales',
            'recentPurchases',
            'lowStockProducts'
        ));
    }
}
