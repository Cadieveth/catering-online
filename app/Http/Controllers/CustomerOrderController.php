<?php

namespace App\Http\Controllers;

use App\Models\CateringMenu;
use Illuminate\Http\Request;

class CustomerOrderController extends Controller
{
    public function index()
    {
        // Ambil semua menu yang stoknya > 0
        $menus = CateringMenu::where('menu_qty', '>', 0)
                    ->latest()
                    ->get();

        return view('customer.orders.index', compact('menus'));
    }
}
