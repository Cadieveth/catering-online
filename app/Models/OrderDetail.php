<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    protected $fillable = ['order_id', 'menu_id', 'menu_qty', 'menu_price'];

    // Relasi: Detail ini milik sebuah Order
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: Detail ini merujuk ke satu Menu
    public function menu(): BelongsTo
    {
        return $this->belongsTo(CateringMenu::class, 'menu_id');
    }
}