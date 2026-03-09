<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['order_code', 'user_id', 'order_total'];

    // Relasi: Satu Order dimiliki oleh satu User (Pembeli)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu Order memiliki banyak Detail (Menu yang dibeli)
    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}