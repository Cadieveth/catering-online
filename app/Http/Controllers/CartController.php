<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CateringMenu;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('customer.cart.index', compact('cart'));
    }

    public function add($id)
    {
        $menu = CateringMenu::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($cart[$id]['qty'] >= $menu->menu_qty) {
                return back()->with('error', 'Jumlah stok hanya '.$menu->menu_qty);
            }
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'menu_id'   => $menu->id,
                'menu_code' => $menu->menu_code,
                'menu_name' => $menu->menu_name,
                'price'     => $menu->menu_price,
                'qty'       => 1,
                'stock'     => $menu->menu_qty,
            ];
        }

        session()->put('cart', $cart);
        return back();
    }

    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) return back();

        $qty = (int) $request->qty;

        if ($qty <= 0) {
            unset($cart[$id]);
        } elseif ($qty <= $cart[$id]['stock']) {
            $cart[$id]['qty'] = $qty;
        }

        session()->put('cart', $cart);
        return back();
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back();
    }
}
