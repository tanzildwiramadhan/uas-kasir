<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Customer;
use App\Http\Requests\StoreSaleRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'customer']);

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $sales = $query->latest()->paginate(10)->withQueryString();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products  = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('sales.create', compact('customers', 'products'));
    }

    public function store(StoreSaleRequest $request)
    {
        $sale = DB::transaction(function () use ($request) {
            // Validate stock for all items
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                if ($product->stock < $item['qty']) {
                    throw new \Exception("Stok produk '{$product->name}' tidak mencukupi. Stok tersedia: {$product->stock}");
                }
            }

            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['qty'] * $item['price'];
            }
            $discount = $request->discount ?? 0;
            $total    = $subtotal - $discount;

            $sale = Sale::create([
                'user_id'        => auth()->id(),
                'customer_id'    => $request->customer_id ?: null,
                'invoice_no'     => $this->generateInvoiceNo(),
                'date'           => now()->toDateString(),
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'total'          => $total,
                'payment_method' => $request->payment_method,
                'cash_received'  => $request->cash_received ?? $total,
                'change'         => ($request->cash_received ?? $total) - $total,
                'notes'          => $request->notes,
            ]);

            foreach ($request->items as $item) {
                $itemSubtotal = $item['qty'] * $item['price'];

                SaleDetail::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $item['product_id'],
                    'qty'        => $item['qty'],
                    'price'      => $item['price'],
                    'discount'   => 0,
                    'subtotal'   => $itemSubtotal,
                ]);

                // Reduce stock
                Product::where('id', $item['product_id'])->decrement('stock', $item['qty']);
            }

            return $sale;
        });

        return redirect()->route('sales.receipt', $sale->id)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Sale $sale)
    {
        $sale->load(['user', 'customer', 'details.product']);
        return view('sales.show', compact('sale'));
    }

    public function receipt(Sale $sale)
    {
        $sale->load(['user', 'customer', 'details.product']);
        return view('sales.receipt', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        return redirect()->route('sales.index')->with('error', 'Penjualan tidak dapat diubah.');
    }

    public function update(StoreSaleRequest $request, Sale $sale)
    {
        return redirect()->route('sales.index')->with('error', 'Penjualan tidak dapat diubah.');
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            foreach ($sale->details as $detail) {
                Product::where('id', $detail->product_id)->increment('stock', $detail->qty);
            }
            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dihapus dan stok telah dikembalikan.');
    }

    private function generateInvoiceNo(): string
    {
        $prefix = 'PJ-' . date('Ymd') . '-';
        $last   = Sale::where('invoice_no', 'like', $prefix . '%')->count() + 1;
        return $prefix . str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}
