<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Coupon;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cart)
    {
    }

    public function index()
    {
        $cartItems = $this->cart->getItems();
        $subtotal = $this->cart->getSubtotal();
        $taxRate = (float) Setting::get('tax_rate', 8.875);
        $deliveryFee = (float) Setting::get('delivery_fee', 3.99);
        $discount = (float) session('coupon.discount', 0);
        $tax = ($subtotal - $discount) * ($taxRate / 100);
        $total = $subtotal + $deliveryFee + $tax - $discount;

        return view('public.cart', compact('cartItems', 'subtotal', 'taxRate', 'deliveryFee', 'tax', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate(['menu_item_id' => 'required|exists:menu_items,id']);
        $item = MenuItem::findOrFail($request->menu_item_id);
        $qty = max(1, (int) $request->input('quantity', 1));

        // CartService::add expects (int $menuItemId, int $quantity)
        $this->cart->add($item->id, $qty);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'count' => $this->cart->getCount(),
                'message' => "{$item->name} added to cart!",
            ]);
        }
        return back()->with('success', "{$item->name} added to cart!");
    }

    public function update(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required',
            'quantity' => 'required|integer|min:0',
        ]);

        if ($request->quantity == 0) {
            $this->cart->remove((int) $request->menu_item_id);
        } else {
            $this->cart->update((int) $request->menu_item_id, (int) $request->quantity);
        }
        return redirect()->route('cart')->with('success', 'Cart updated.');
    }

    public function remove(Request $request)
    {
        $this->cart->remove((int) $request->menu_item_id);
        return redirect()->route('cart')->with('success', 'Item removed.');
    }

    public function clear()
    {
        $this->cart->clear();
        return redirect()->route('cart')->with('success', 'Cart cleared.');
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $coupon = Coupon::where('code', strtoupper($request->code))
            ->where('is_active', true)
            ->first();

        if (!$coupon) {
            return back()->with('coupon_error', 'Invalid or expired coupon code.');
        }

        $subtotal = $this->cart->getSubtotal();
        if ($coupon->min_order && $subtotal < $coupon->min_order) {
            return back()->with('coupon_error', "Minimum order of \${$coupon->min_order} required.");
        }

        $discount = $coupon->type === 'percentage'
            ? $subtotal * ($coupon->value / 100)
            : min((float) $coupon->value, $subtotal);

        session(['coupon' => ['code' => $coupon->code, 'discount' => round($discount, 2)]]);
        return back()->with('success', "Coupon applied! You save \$" . number_format($discount, 2));
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return back()->with('success', 'Coupon removed.');
    }
}
