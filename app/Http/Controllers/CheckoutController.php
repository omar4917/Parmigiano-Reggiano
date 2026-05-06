<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    public function index()
    {
        $cartItems = $this->cart->getItems();
        if (empty($cartItems))
            return redirect()->route('cart')->with('error', 'Your cart is empty.');

        $subtotal = $this->cart->getSubtotal();
        $taxRate = (float) Setting::get('tax_rate', 8.875);
        $deliveryFee = (float) Setting::get('delivery_fee', 3.99);
        $discount = (float) session('coupon.discount', 0);
        $tax = ($subtotal - $discount) * ($taxRate / 100);
        $total = $subtotal + $deliveryFee + $tax - $discount;

        return view('public.checkout', compact('cartItems', 'subtotal', 'taxRate', 'deliveryFee', 'tax', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
            'payment_method' => 'required|in:cash,card',
            'order_type' => 'required|in:delivery,pickup,dine_in',
        ]);

        $cartItems = $this->cart->getItems();
        if (empty($cartItems))
            return redirect()->route('cart');

        $subtotal = $this->cart->getSubtotal();
        $taxRate = (float) Setting::get('tax_rate', 8.875);
        $deliveryFee = (float) Setting::get('delivery_fee', 3.99);
        $discount = (float) session('coupon.discount', 0);
        $tax = ($subtotal - $discount) * ($taxRate / 100);
        $total = $subtotal + $deliveryFee + $tax - $discount;

        $order = DB::transaction(function () use ($request, $cartItems, $subtotal, $deliveryFee, $tax, $discount, $total) {
            $address = $request->order_type === 'delivery'
                ? implode(', ', array_filter([$request->address, $request->city, $request->state, $request->zip]))
                : null;

            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $request->name,
                'customer_email' => $request->email,
                'customer_phone' => $request->phone,
                'delivery_address' => $address,
                'order_type' => $request->order_type,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'status' => 'pending',
                'coupon_code' => session('coupon.code'),
            ]);

            foreach ($cartItems as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'item_name' => $item['name'],
                    'line_total' => $item['price'] * $item['quantity'],
                ]);
            }

            return $order;
        });

        $this->cart->clear();
        session()->forget('coupon');

        return redirect()->route('order.confirmation', $order->id);
    }
}
