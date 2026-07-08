<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['user', 'supplier'])->latest()->paginate(10);

        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('purchases.create', compact('suppliers', 'products'));
    }

    public function store(StorePurchaseRequest $request)
    {
        DB::transaction(function () use ($request) {
            $purchase = Purchase::create([
                'user_id' => auth()->id(),
                'supplier_id' => $request->supplier_id,
                'invoice_no' => $this->generateInvoiceNo(),
                'date' => $request->date,
                'total' => 0,
                'notes' => $request->notes,
            ]);

            $total = 0;
            foreach ($request->items as $item) {
                $subtotal = $item['qty'] * $item['price'];
                $total += $subtotal;

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $subtotal,
                ]);

                // Add stock
                Product::where('id', $item['product_id'])->increment('stock', $item['qty']);
            }

            $purchase->update(['total' => $total]);
        });

        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil disimpan dan stok telah diperbarui.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['user', 'supplier', 'details.product']);

        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        return redirect()->route('purchases.index')->with('error', 'Pembelian tidak dapat diubah.');
    }

    public function update(StorePurchaseRequest $request, Purchase $purchase)
    {
        return redirect()->route('purchases.index')->with('error', 'Pembelian tidak dapat diubah.');
    }

    public function destroy(Purchase $purchase)
    {
        // Rollback stock
        DB::transaction(function () use ($purchase) {
            foreach ($purchase->details as $detail) {
                Product::where('id', $detail->product_id)->decrement('stock', $detail->qty);
            }
            $purchase->delete();
        });

        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil dihapus dan stok telah dikembalikan.');
    }

    private function generateInvoiceNo(): string
    {
        $prefix = 'PB-'.date('Ymd').'-';
        $last = Purchase::where('invoice_no', 'like', $prefix.'%')->count() + 1;

        return $prefix.str_pad($last, 4, '0', STR_PAD_LEFT);
    }
}
