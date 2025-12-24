<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function approveCancel($id)
    {
        $order = Order::findOrFail($id);

        foreach($order->items as $item) {
            $product = $item->product;
            if($product) {
                $product->increment('stock', $item->quantity);
            }
        }

        $order->update([
            'status' => 'cancelled',
            'cancellation_requested' => false 
        ]);

        return redirect()->back()->with('success', 'Pembatalan pesanan disetujui. Stok dikembalikan.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        
        if ($request->status === 'cancelled' && $order->status !== 'cancelled') {
             foreach($order->items as $item) {
                $product = $item->product;
                if($product) {
                    $product->increment('stock', $item->quantity);
                }
            }
        }

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function rejectCancel($id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'cancellation_requested' => false
        ]);

        return redirect()->back()->with('success', 'Permintaan pembatalan ditolak. Pesanan dilanjutkan.');
    }
}
