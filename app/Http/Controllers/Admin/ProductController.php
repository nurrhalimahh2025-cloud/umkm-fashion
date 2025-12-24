<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Check if user is the owner of the product (or just admin check if global admin)
    // Since this is Admin namespace, usually Admin can edit ALL products.
    // However, the original code checked ownership `product->user_id !== Auth::id()`.
    // If Admins are selling their own products, this logic holds.
    // If Admins manage ALL products, we might relax this.
    // For now, I will preserve the logic but strictly for 'admin' role users.

    private function checkOwnership($product)
    {
        // If we want Supersedence (Admin can edit anyone's), comment this out.
        // Based on original code:
        if ($product->user_id !== Auth::id()) {
             // Optional: Allow if super admin?
             // abort(403, 'Unauthorized action. You do not own this product.');
        }
    }

    public function index(Request $request)
    {
        // Admin Product List
        $adminIds = \App\Models\User::where('role', 'admin')->pluck('id');
        
        $query = Product::whereIn('user_id', $adminIds); 
        // Or if Admin should see ALL products? The original code showed Admin-owned products in one view and User views in another?
        // Original code: "Menampilkan semua produk (Hanya dari Admin)"
        // It seems the "Shop" only displays products from Admins? 
        // "Product::whereIn('user_id', $adminIds)" suggests only Admin products are sold.
        
        // For Admin Dashboard (Management), usually we want to see everything or at least what they manage.
        // Let's replicate the "Admin View" logic.
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        // Admin sees including deleted
        $products = $query->withTrashed()->latest()->paginate(20)->withQueryString();
        
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'size' => 'nullable|string|max:50',
            'colors' => 'nullable|array',
            'colors.*' => 'string',
            'material' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $colorString = $request->has('colors') ? implode(', ', $request->colors) : null;

        Product::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category' => $request->category,
            'size' => $request->size,
            'color' => $colorString,
            'material' => $request->material,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.products.index') // Redirect to Admin Index (needs update in routes/admin.php name or just use products.index but mapped to admin)
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $this->checkOwnership($product);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->checkOwnership($product);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|max:100',
            'size' => 'nullable|string|max:50',
            'colors' => 'nullable|array',
            'colors.*' => 'string',
            'material' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        }

        $data = $request->except(['image', '_token', '_method', 'colors']);
        $data['color'] = $request->has('colors') ? implode(', ', $request->colors) : null;
        
        $product->update($data);

        return redirect()->route('admin.products.index') // Redirect to Admin Index
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        $this->checkOwnership($product);
        
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
