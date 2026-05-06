<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'totalRevenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'totalItems' => MenuItem::count(),
            'totalCategories' => Category::count(),
            'recentOrders' => Order::latest()->take(10)->get(),
            'pendingReviews' => Review::where('is_approved', false)->count(),
        ];

        return view('admin.dashboard', $data);
    }
}
