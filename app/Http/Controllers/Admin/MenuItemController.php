<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $items = MenuItem::with('category')->orderBy('category_id')->orderBy('sort_order')->paginate(25);
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.items.form', ['item' => null, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'photo_path' => 'nullable|string',
            'is_available' => 'boolean',
            'is_special' => 'boolean',
            'sort_order' => 'integer',
        ]);
        MenuItem::create($data + [
            'is_available' => $request->boolean('is_available'),
            'is_special' => $request->boolean('is_special'),
        ]);
        return redirect()->route('admin.items.index')->with('success', 'Menu item created.');
    }

    public function edit(MenuItem $item)
    {
        $categories = Category::active()->ordered()->get();
        return view('admin.items.form', compact('item', 'categories'));
    }

    public function update(Request $request, MenuItem $item)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'photo_path' => 'nullable|string',
            'is_available' => 'boolean',
            'is_special' => 'boolean',
            'sort_order' => 'integer',
        ]);
        $item->update($data + [
            'is_available' => $request->boolean('is_available'),
            'is_special' => $request->boolean('is_special'),
        ]);
        return redirect()->route('admin.items.index')->with('success', 'Menu item updated.');
    }

    public function destroy(MenuItem $item)
    {
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Menu item deleted.');
    }
}
