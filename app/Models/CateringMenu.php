<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CateringMenu extends Model
{
    use HasFactory;

    // Karena nama tabel kita jamak (catering_menus), Laravel sudah otomatis mengenalinya.
    // Kita tentukan kolom mana saja yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'menu_code',
        'menu_name',
        'menu_img',
        'menu_qty',
        'menu_desc',
        'menu_price',
    ];
}