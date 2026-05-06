<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Review;
use App\Services\CartService;

class HomeController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    public function index()
    {
        $featuredItems = MenuItem::where('is_available', true)
            ->with('category')
            ->orderBy('is_special', 'desc')
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $reviews = Review::with('user')
            ->where('is_approved', true)
            ->latest()
            ->take(3)
            ->get();

        $categories = Category::active()->ordered()->withCount('activeMenuItems')->get();

        return view('public.home', compact('featuredItems', 'reviews', 'categories'));
    }
}
