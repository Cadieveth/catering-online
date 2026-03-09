<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CateringMenu;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use Illuminate\Support\Facades\Auth;


class CheckoutController extends Controller
{
    public function checkout(Request $request)
{
    $cart = session('cart');

    if (!$cart || count($cart) === 0) {
        return redirect()->back()->with('error', 'Keranjang kosong');
    }

    // HITUNG TOTAL
    $grandTotal = collect($cart)->sum(function ($item) {
        return $item['price'] * $item['qty'];
    });

    // GENERATE PO NUMBER
    $today = now();
    $datePart = $today->format('dm');
    $yearPart = $today->format('y');

    $lastOrder = PurchaseOrder::whereDate('order_date', $today)
        ->latest('id')
        ->first();

    $sequence = $lastOrder
        ? str_pad((int) substr($lastOrder->po_number, -3) + 1, 3, '0', STR_PAD_LEFT)
        : '001';

    $poNumber = "PO/{$datePart}/{$yearPart}/{$sequence}";

    // SIMPAN HEADER
    $order = PurchaseOrder::create([
        'po_number'   => $poNumber,
        'user_id' => Auth::id(),
        'order_date'  => $today,
        'total_price' => $grandTotal,
        'status'      => 'pending'
    ]);

    // SIMPAN DETAIL + KURANGI STOK
    foreach ($cart as $item) {
        PurchaseOrderDetail::create([
            'purchase_order_id' => $order->id,
            'menu_id'           => $item['menu_id'],
            'menu_name'         => $item['menu_name'],
            'price'             => $item['price'],
            'qty'               => $item['qty'],
            'subtotal'          => $item['price'] * $item['qty'],
        ]);

        CateringMenu::where('id', $item['menu_id'])
            ->decrement('menu_qty', $item['qty']);
    }

    session()->forget('cart');

    return redirect()->route('customer.purchase-orders.show', $order->id)
        ->with('success', 'Checkout berhasil');
}

}
