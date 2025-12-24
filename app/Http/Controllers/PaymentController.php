<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Show orders that need payment (status 'pending')
        $orders = Order::where('user_id', Auth::id())
                       ->where('status', 'pending')
                       ->latest()
                       ->get();
                       
        return view('payments.index', compact('orders'));
    }
    
    public function show(Order $order)
    {
        if($order->user_id !== Auth::id()) {
            abort(403);
        }
        return view('payments.show', compact('order'));
    }

    public function process(Request $request, Order $order)
    {
        if($order->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'payment_method' => 'required|in:bank_transfer,e_wallet,cod',
            'payment_proof' => 'required_if:payment_method,bank_transfer,e_wallet|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $updateData = [
            'payment_method' => $request->payment_method,
        ];

        if ($request->payment_method === 'cod') {
            $updateData['status'] = 'processing';
            $message = 'Pesanan dikonfirmasi! Mohon siapkan uang tunai saat kurir datang. 🚚';
        } else {
            // Handle File Upload
            if ($request->hasFile('payment_proof')) {
                $path = $request->file('payment_proof')->store('payment_proofs', 'public');
                $updateData['payment_proof'] = $path;
                $updateData['status'] = 'paid'; // Automatically mark as paid for simplicity or keep pending for admin check? 
                // User said "lanjutkan bisa transfer", assuming proof means logic flow is done. 
                // Let's keep it 'pending' verification or 'paid'. Usually 'pending' is safer.
                // But specifically for this user who wants "features", let's mark 'pending' payment check.
                // Actually, let's mark it 'paid' (Waiting Confirmation) or just keep pending. 
                // Let's stick to 'pending' but with proof attached.
                // Wait, if I keep it pending, the UI says "Menunggu Pembayaran". I should probably change status to 'waiting_verification' or just 'paid' for this demo to show progress.
                // Let's use 'paid' implies user sent money. Admin can verify.
                $updateData['status'] = 'paid'; 
                $message = 'Bukti pembayaran berhasil diupload! Menunggu verifikasi admin. ⏳';
            }
        }

        $order->update($updateData);

        return redirect()->route('payments.index')->with('success', $message);
    }
}
