<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class OrderController extends Controller
{
    // LIST PURCHASE ORDER CUSTOMER
    public function index()
    {
        $orders = PurchaseOrder::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.purchase-orders.index', compact('orders'));
    }

    // DETAIL PURCHASE ORDER
    public function show($id)
    {
        $order = PurchaseOrder::with('details')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('customer.purchase-orders.show', compact('order'));
    }

    public function pay($id)
    {
        $order = PurchaseOrder::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // hanya boleh dibayar kalau masih pending
        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak bisa dibayar');
        }

        $order->update([
            'status' => 'paid'
        ]);

        return back()->with('success', 'Pesanan berhasil dibayar');
    }
}

