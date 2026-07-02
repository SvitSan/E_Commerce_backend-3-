<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('items.product.category')
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved successfully.',
            'data' => $orders,
        ], 200);
    }

    public function show(Request $request, $id)
    {
        $order = Order::with('items.product.category')
            ->where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order retrieved successfully.',
            'data' => $order,
        ], 200);
    }

    public function all(Request $request)
    {
        $orders = Order::with('user', 'items.product.category')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved successfully.',
            'data' => $orders,
        ], 200);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:pending,confirmed,processing,shipped,out_for_delivery,delivered,cancelled',
            'delivery_status' => 'nullable|string|in:pending,processing,shipped,out_for_delivery,delivered,cancelled',
            'tracking_number' => 'nullable|string|max:255',
            'delivery_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $updateData = ['status' => $request->status];
        
        if ($request->has('delivery_status')) {
            $updateData['delivery_status'] = $request->delivery_status;
        }
        if ($request->has('tracking_number')) {
            $updateData['tracking_number'] = $request->tracking_number;
        }
        if ($request->has('delivery_notes')) {
            $updateData['delivery_notes'] = $request->delivery_notes;
        }

        $order->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully.',
            'data' => $order->load('items.product.category', 'user'),
        ], 200);
    }

    public function showAdminOrder($id)
    {
        $order = Order::with('user', 'items.product.category', 'coupon', 'payment')
            ->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order retrieved successfully.',
            'data' => $order,
        ], 200);
    }

    public function approveReturn(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if ($order->return_status !== 'requested') {
            return response()->json([
                'success' => false,
                'message' => 'Return request not found.',
            ], 400);
        }

        $order->update([
            'return_status' => 'approved',
        ]);

        Notification::create([
            'user_id' => $order->user_id,
            'type' => 'return_approved',
            'title' => 'Return Approved',
            'message' => "Your return request for order #{$order->id} has been approved.",
            'data' => json_encode(['order_id' => $order->id]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Return approved successfully.',
            'data' => $order,
        ], 200);
    }

    public function rejectReturn(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if (!in_array($order->return_status, ['requested', 'processing'])) {
            return response()->json([
                'success' => false,
                'message' => 'Return request not found.',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $order->update([
            'return_status' => 'rejected',
        ]);

        Notification::create([
            'user_id' => $order->user_id,
            'type' => 'return_rejected',
            'title' => 'Return Rejected',
            'message' => "Your return request for order #{$order->id} has been rejected." . ($request->reason ? " Reason: {$request->reason}" : ''),
            'data' => json_encode(['order_id' => $order->id]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Return rejected successfully.',
            'data' => $order,
        ], 200);
    }

    public function processRefund(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if ($order->refund_status !== 'requested') {
            return response()->json([
                'success' => false,
                'message' => 'Refund request not found.',
            ], 400);
        }

        $order->update([
            'refund_status' => 'completed',
            'payment_status' => 'refunded',
        ]);

        if ($order->payment) {
            $order->payment->update([
                'status' => 'refunded',
                'refunded_at' => now(),
            ]);
        }

        Notification::create([
            'user_id' => $order->user_id,
            'type' => 'refund_processed',
            'title' => 'Refund Processed',
            'message' => "Your refund for order #{$order->id} has been processed.",
            'data' => json_encode(['order_id' => $order->id]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Refund processed successfully.',
            'data' => $order,
        ], 200);
    }

    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shipping_address' => 'required|string',
            'payment_method' => 'nullable|string',
            'coupon_code' => 'nullable|string',
            'address_id' => 'nullable|exists:addresses,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $request->user();
        $cartItems = Cart::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => ['cart' => ['Cart is empty']],
            ], 422);
        }

        // Check stock availability
        $stockErrors = [];
        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                $stockErrors[] = "Insufficient stock for {$item->product->name}";
            }
        }

        if (!empty($stockErrors)) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => ['stock' => $stockErrors],
            ], 422);
        }

        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $discountAmount = 0;
        $coupon = null;

        if ($request->coupon_code) {
            $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
            if ($coupon && $coupon->isValid()) {
                $discountAmount = $coupon->calculateDiscount($subtotal);
            }
        }

        $totalPrice = $subtotal - $discountAmount;

        DB::beginTransaction();
        try {
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $totalPrice,
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'coupon_id' => $coupon?->id,
            'status' => 'pending',
            'payment_status' => 'pending',
            'delivery_status' => 'pending',
            'shipping_address' => $request->shipping_address,
            'payment_method' => $request->payment_method,
        ]);

        foreach ($cartItems as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);

            // Decrease stock
            $item->product->decrement('stock', $item->quantity);
        }

        // Increment coupon usage count
        if ($coupon) {
            $coupon->increment('usage_count');
        }

        // Clear cart
        Cart::where('user_id', $user->id)->delete();

        DB::commit();

        // Notify customer
        Notification::create([
            'user_id' => $user->id,
            'type' => 'order_placed',
            'title' => 'Order Placed Successfully',
            'message' => "Your order #{$order->id} has been placed. Total: \${$order->total_price}",
            'data' => json_encode(['order_id' => $order->id]),
        ]);

        // Notify admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'new_order',
                'title' => 'New Order Received',
                'message' => "Order #{$order->id} placed by {$user->name}. Total: \${$order->total_price}",
                'data' => json_encode(['order_id' => $order->id]),
            ]);
        }

        $order->load('items.product.category', 'coupon', 'payment');

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'data' => $order,
        ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to place order: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function processPayment(Request $request, $orderId)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('id', $orderId)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Order is already paid',
            ], 400);
        }

        $paymentMethod = $request->input('payment_method', $order->payment_method);

        // Simulate payment processing
        $paymentStatus = match($paymentMethod) {
            'cod' => 'pending',
            default => 'completed',
        };

        $order->update([
            'payment_status' => $paymentStatus,
            'payment_method' => $paymentMethod,
        ]);

        if ($paymentStatus === 'completed') {
            $order->update(['delivery_status' => 'processing']);

            Payment::create([
                'order_id' => $order->id,
                'method' => $paymentMethod,
                'status' => 'completed',
                'amount' => $order->total_price,
                'paid_at' => now(),
            ]);
        }

        $order->load('items.product.category', 'coupon', 'payment');

        return response()->json([
            'success' => true,
            'message' => 'Payment processed successfully.',
            'data' => $order,
        ], 200);
    }

    public function requestReturn(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if (!$order->canReturn()) {
            return response()->json([
                'success' => false,
                'message' => 'This order cannot be returned.',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $order->update([
            'return_status' => 'requested',
        ]);

        // Create notification for admin
        Notification::create([
            'user_id' => $order->user_id,
            'type' => 'return_request',
            'title' => 'Return Request',
            'message' => "Return requested for order #{$order->id}. Reason: {$request->reason}",
            'data' => json_encode(['order_id' => $order->id]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Return request submitted successfully.',
            'data' => $order,
        ], 200);
    }

    public function requestRefund(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if ($order->return_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Return must be approved before refund.',
            ], 400);
        }

        if ($order->refund_status) {
            return response()->json([
                'success' => false,
                'message' => 'Refund already requested.',
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'reason' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $order->update([
            'refund_status' => 'requested',
        ]);

        Notification::create([
            'user_id' => $order->user_id,
            'type' => 'refund_request',
            'title' => 'Refund Request',
            'message' => "Refund requested for order #{$order->id}.",
            'data' => json_encode(['order_id' => $order->id]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Refund request submitted successfully.',
            'data' => $order,
        ], 200);
    }

    public function cancel(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if (!$order->canCancel()) {
            return response()->json([
                'success' => false,
                'message' => 'This order cannot be cancelled.',
            ], 400);
        }

        $order->update([
            'status' => 'cancelled',
            'delivery_status' => 'cancelled',
        ]);

        // Restore stock
        foreach ($order->items as $item) {
            $item->product->increment('stock', $item->quantity);
        }

        // If coupon was used, decrement usage
        if ($order->coupon) {
            $order->coupon->decrement('usage_count');
        }

        return response()->json([
            'success' => true,
            'message' => 'Order cancelled successfully.',
            'data' => $order,
        ], 200);
    }
}
