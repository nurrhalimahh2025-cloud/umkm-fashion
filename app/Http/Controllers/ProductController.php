<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $adminIds = \App\Models\User::where('role', 'admin')->pluck('id');

        $query = Product::whereIn('user_id', $adminIds); 

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('category', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->category . '%');
        }
        
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'newest': $query->latest(); break;
                case 'price_low': $query->orderBy('price', 'asc'); break;
                case 'price_high': $query->orderBy('price', 'desc'); break;
                case 'name': $query->orderBy('name', 'asc'); break;
                default: $query->latest();
            }
        } else {
            $query->latest();
        }

        // User only sees active products
        $products = $query->paginate(100)->withQueryString();
        
        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with('reviews.user')->findOrFail($id);
        
        return view('products.show', compact('product'));
    }
}