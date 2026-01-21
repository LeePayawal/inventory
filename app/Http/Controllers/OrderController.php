<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cartItems = Auth::user()->cartItems()->with('product')->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = $cartItems->sum(function($item) {
            return $item->quantity * $item->product->price;
        });

        return view('buyer.checkout', compact('cartItems', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:paymaya,gcash,cod',
            'delivery_address' => 'required|string|max:500',
            'contact_number' => 'required|string|max:20',
        ]);

        $cartItems = Auth::user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();

        try {
            // Check stock availability
            foreach ($cartItems as $item) {
                if ($item->product->stock < $item->quantity) {
                    throw new \Exception("Insufficient stock for {$item->product->name}");
                }
            }

            $total = $cartItems->sum(function($item) {
                return $item->quantity * $item->product->price;
            });

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => $total,
                'payment_method' => $request->payment_method,
                'delivery_address' => $request->delivery_address,
                'contact_number' => $request->contact_number,
                'status' => 'pending',
            ]);

            // Create order items and update stock
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'supplier_id' => $item->product->user_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'subtotal' => $item->quantity * $item->product->price,
                ]);

                // Reduce stock
                $item->product->decrement('stock', $item->quantity);
            }

            // Clear cart
            Auth::user()->cartItems()->delete();

            DB::commit();

            return redirect()->route('buyer.orders')->with('success', 'Order placed successfully! Order #' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function buyerOrders()
    {
        $orders = Auth::user()->orders()->with('orderItems.product')->latest()->paginate(10);
        return view('buyer.orders', compact('orders'));
    }

    public function orderDetails(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('orderItems.product.user');
        return view('buyer.order-details', compact('order'));
    }

    public function supplierOrders()
    {
        $orders = OrderItem::where('supplier_id', Auth::id())
            ->with(['order.user', 'product'])
            ->latest()
            ->paginate(15);

        return view('supplier.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, OrderItem $orderItem)
    {
        if ($orderItem->supplier_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:approved,declined',
        ]);

        $order = $orderItem->order;
        
        if ($request->status === 'approved') {
            $order->update([
                'status' => 'approved',
                'delivery_date' => now()->addDays(7),
            ]);
        } else {
            $order->update(['status' => 'declined']);
            
            // Restore stock
            $orderItem->product->increment('stock', $orderItem->quantity);
        }

        return back()->with('success', 'Order status updated successfully!');
    }
}