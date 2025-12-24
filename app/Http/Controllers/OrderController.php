<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Store order (Cart or Direct Buy)
    public function store(Request $request)
    {
        // Case 1: Direct Buy (from Checkout page)
        if ($request->has('product_id')) {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1',
            ]);

            $product = Product::findOrFail($request->product_id);
            $quantity = $request->quantity;
            $price = $product->price;
            $total = $price * $quantity;

            // Check Stock
            if ($product->stock < $quantity) {
                 return redirect()->back()->with('error', 'Stok tidak mencukupi!');
            }

            // Create Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $total,
                'status' => 'pending',
                'payment_proof' => null,
            ]);

            // Create Order Item
            \Illuminate\Support\Facades\DB::table('order_items')->insert([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $price,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Reduce Stock & Archive
            $product->decrement('stock', $quantity);
            if ($product->stock <= 0) {
                $product->delete();
            }

            return redirect()->route('orders.index')
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran. 🛍️');
        }

        // Case 2: Cart Buy (Original Logic)
        $cart = session()->get('cart');

        if(!$cart) {
            return redirect()->back()->with('error', 'Keranjang belanja kosong!');
        }

        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        // Create Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $total,
            'status' => 'pending', // Default to pending payment
            'payment_proof' => null,
        ]);

        // Create Order Items
        foreach($cart as $id => $details) {
            \Illuminate\Support\Facades\DB::table('order_items')->insert([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $details['quantity'],
                'price' => $details['price'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            // Reduce Stock
            $product = Product::find($id);
            if($product) {
                $product->decrement('stock', $details['quantity']);
                
                // Arsipkan (Soft Delete) jika stok habis
                if ($product->stock <= 0) {
                    $product->delete();
                }
            }
        }

        // Clear Cart
        session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran. 🛍️');
    }

    // Show user orders
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->with('items.product')->latest()->get();
        return view('orders.index', compact('orders'));
    }
    
    // Cancel Order (User Request or Instant)
    public function cancel($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        // If Pending, cancel immediately
        if($order->status == 'pending') {
            // Restore Stock
            foreach($order->items as $item) {
                $product = $item->product;
                if($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);
            return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
        }
        
        // If Paid or Processing, Request Cancellation
        if(in_array($order->status, ['paid', 'processing'])) {
            $order->update(['cancellation_requested' => true]);
            return redirect()->back()->with('success', 'Pengajuan pembatalan berhasil. Menunggu persetujuan admin.');
        }

        return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan.');
    }
}
