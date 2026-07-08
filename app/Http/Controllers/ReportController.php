<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $query = Sale::with(['user', 'customer', 'details']);

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $sales        = $query->latest()->get();
        $totalRevenue = $sales->sum('total');
        $totalItems   = $sales->sum(fn($s) => $s->details->sum('qty'));

        return view('reports.sales', compact('sales', 'totalRevenue', 'totalItems'));
    }

    public function purchases(Request $request)
    {
        $query = Purchase::with(['user', 'supplier', 'details']);

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $purchases    = $query->latest()->get();
        $totalSpending = $purchases->sum('total');

        return view('reports.purchases', compact('purchases', 'totalSpending'));
    }

    public function stock(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('status')) {
            if ($request->status === 'low') {
                $query->whereColumn('stock', '<=', 'stock_min');
            } elseif ($request->status === 'out') {
                $query->where('stock', 0);
            }
        }

        $products   = $query->orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();

        return view('reports.stock', compact('products', 'categories'));
    }
}
