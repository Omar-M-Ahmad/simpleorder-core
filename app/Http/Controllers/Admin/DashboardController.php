<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'productsCount' => Product::count(),
            'ordersCount'   => Order::count(),
            'newOrdersCount'=> Order::where('status', 'new')->count(),
            'latestOrders'  => Order::latest()->take(5)->get(),
        ]);
    }
}
