<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        // Prevent duplicate reviews
        $exists = Review::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah memberikan review untuk produk ini.');
        }

        // Check if user has ordered the product
        $hasOrdered = \App\Models\Order::where('user_id', Auth::id())
            ->whereHas('items', function($q) use ($request) {
                $q->where('product_id', $request->product_id);
            })
            // ->where('status', 'completed') // Optional: uncomment to strictly require completed orders
            ->exists();

        if (!$hasOrdered) {
            return back()->with('error', 'Anda harus membeli produk ini terlebih dahulu sebelum memberikan ulasan.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Review berhasil dikirim! ⭐');
    }
}
