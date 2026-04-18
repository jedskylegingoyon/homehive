<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalUsers = User::where('role', 'user')->count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $totalCategories = Category::count();
        
        // Order Stats
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'delivered')->count();
        
        // Stock Stats
        $lowStockCount = Product::where('stock_quantity', '<', 10)->count();
        
        // Data for tables
        $lowStockProducts = Product::with('category')->where('stock_quantity', '<', 10)->take(10)->get();
        $recentProducts = Product::with('category')->latest()->take(10)->get();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts', 
            'totalOrders',
            'totalRevenue',
            'totalCategories',
            'pendingOrders',
            'completedOrders',
            'lowStockCount',
            'lowStockProducts',
            'recentProducts'
        ));
    }
}