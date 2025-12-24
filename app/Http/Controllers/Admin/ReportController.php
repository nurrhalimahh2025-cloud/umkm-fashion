<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct()
    {
        // Middleware is handled in routes generally, but good to keep
    }

    public function index()
    {
        // Admin check is handled by middleware 'admin' in routes/admin.php
        
        $stats = [
            'total_sales' => Order::whereIn('status', ['paid', 'processing', 'shipped', 'completed'])->sum('total_price'),
            'total_orders' => Order::where('status', '!=', 'cancelled')->count(),
            'total_products' => Product::count(),
            'total_users' => User::where('role', 'user')->count(),
        ];

        $latest_orders = Order::with('user', 'items.product')
                              ->where('status', '!=', 'cancelled')
                              ->latest()
                              ->take(5)
                              ->get();

        return view('admin.report', compact('stats', 'latest_orders'));
    }
}
