<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::active()->ordered()->get();

        $menuItems = MenuItem::where('is_available', true)
            ->with('category')
            ->when($request->category, fn($q, $cat) => $q->where('category_id', $cat))
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->get();

        return view('public.menu', compact('categories', 'menuItems'));
    }

    public function byCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $categories = Category::active()->ordered()->get();
        $menuItems = MenuItem::where('is_available', true)
            ->where('category_id', $category->id)
            ->with('category')
            ->orderBy('sort_order')
            ->get();

        return view('public.menu', compact('categories', 'menuItems'));
    }

    public function show(MenuItem $menuItem)
    {
        $menuItem->load('category');

        $relatedItems = MenuItem::where('category_id', $menuItem->category_id)
            ->where('id', '!=', $menuItem->id)
            ->where('is_available', true)
            ->take(4)
            ->get();

        return view('public.item', ['item' => $menuItem, 'relatedItems' => $relatedItems]);
    }
}
