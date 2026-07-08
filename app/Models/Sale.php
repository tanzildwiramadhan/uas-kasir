<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'customer_id',
        'invoice_no',
        'date',
        'subtotal',
        'discount',
        'total',
        'payment_method',
        'cash_received',
        'change',
        'notes',
    ];

    protected $casts = [
        'date'          => 'date',
        'subtotal'      => 'float',
        'discount'      => 'float',
        'total'         => 'float',
        'cash_received' => 'float',
        'change'        => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
}
