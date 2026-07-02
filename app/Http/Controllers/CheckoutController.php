<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product.category')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'shipping_address' => 'required|string|max:2000',
            'payment_method' => 'required|in:credit_card,debit_card,paypal,cash_on_delivery',
        ]);

        // Check stock availability
        foreach ($cartItems as $item) {
            if (!$item->product->available_for_order) {
                return redirect()->route('cart.index')->with('error', "Product '{$item->product->name}' is no longer available.");
            }
            if ($item->quantity > $item->product->stock) {
                return redirect()->route('cart.index')->with('error', "Insufficient stock for '{$item->product->name}'. Available: {$item->product->stock}");
            }
        }

        // Calculate totals
        $subtotal = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        // Create order
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $subtotal,
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'shipping_address' => $request->shipping_address,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
            'delivery_status' => 'pending',
            'status' => 'pending',
        ]);

        // Create order items and update stock
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);

            // Reduce stock
            $item->product->decrement('stock', $item->quantity);
            $item->product->update([
                'is_active' => $item->product->stock > 0
            ]);
        }

        // Clear cart
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order placed successfully! Thank you for your purchase.');
    }
}