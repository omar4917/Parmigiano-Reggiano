<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function confirmation($id)
    {
        $order = Order::with('orderItems.menuItem')->find($id);
        return view('public.confirmation', compact('order'));
    }
}
