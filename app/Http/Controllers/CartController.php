<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        if($product->stock <= 0) {
            return redirect()->back()->with('error', 'Maaf, stok produk ini sedang habis.');
        }

        $cart = session()->get('cart', []);
        
        $size = $request->input('size', 'All Size'); // Default if not provided
        $cartKey = $id . '-' . $size; // Create unique key for Product + Size combo

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image,
                "product_id" => $product->id,
                "size" => $size
            ];
        }

        session()->put('cart', $cart);
        session()->put('cart', $cart);

        if ($request->has('buy_now') && $request->buy_now == 1) {
            return redirect()->route('cart.index')->with('success', 'Produk ditambahkan! Silahkan checkout.');
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            session()->flash('success', 'Cart updated successfully');
            return response()->json(['success' => true]);
        }
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('success', 'Product removed successfully');
            return response()->json(['success' => true]);
        }
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart');
        $selectedItems = $request->input('selected_items', []);
        
        if(!$cart || empty($selectedItems)) {
            return redirect()->back()->with('error', 'Silahkan pilih produk yang akan dibeli!');
        }

        $total = 0;
        foreach($cart as $key => $details) {
            if(in_array($key, $selectedItems)) {
                $total += $details['price'] * $details['quantity'];
            }
        }

        $order = \App\Models\Order::create([
            'user_id' => Auth::id(),
            'total_price' => $total,
            'status' => 'pending',
        ]);

        foreach($cart as $key => $details) {
            if(in_array($key, $selectedItems)) {
                \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $details['product_id'],
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                    'size' => $details['size'] ?? 'All Size', // Save the specific size
                ]);
                
                // Remove only checked items from cart
                unset($cart[$key]);
            }
        }

        session()->put('cart', $cart);

        return redirect()->route('payments.index')->with('success', 'Pesanan berhasil dibuat! Silahkan lakukan pembayaran.');
    }
}
