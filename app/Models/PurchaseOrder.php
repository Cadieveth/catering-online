<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_number',
        'user_id',
        'order_date',
        'total_price',
        'status'
    ];

    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
