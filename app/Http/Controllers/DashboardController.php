<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderDetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL PENJUALAN PER HARI (PAID)
        $sales = PurchaseOrder::select(
                DB::raw('DATE(order_date) as date'),
                DB::raw('SUM(total_price) as total')
            )
            ->where('status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $monthlySales = PurchaseOrder::select(
            DB::raw('MONTH(order_date) as month'),
            DB::raw('SUM(total_price) as total')
        )
        ->where('status', 'paid')
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $topMenus = PurchaseOrderDetail::select(
            'menu_name',
            DB::raw('SUM(qty) as total_qty')
        )
        ->whereHas('order', function ($q) {
            $q->where('status', 'paid');
        })
        ->groupBy('menu_name')
        ->orderByDesc('total_qty')
        ->limit(5) // top 5 menu
        ->get();

        $statusOrders = PurchaseOrder::select(
            'status',
            DB::raw('COUNT(*) as total')
        )
        ->whereIn('status', ['pending', 'paid'])
        ->groupBy('status')
        ->get();


        return view('dashboard', compact('sales', 'monthlySales', 'topMenus', 'statusOrders'));
    }
}
