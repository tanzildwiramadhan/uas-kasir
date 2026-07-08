<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'supplier_id',
        'name',
        'barcode',
        'unit',
        'buy_price',
        'sell_price',
        'stock',
        'stock_min',
        'description',
    ];

    protected $casts = [
        'buy_price'  => 'float',
        'sell_price' => 'float',
        'stock'      => 'integer',
        'stock_min'  => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->stock_min;
    }
}
