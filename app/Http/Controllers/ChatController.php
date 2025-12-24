<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'product_id' => 'nullable|exists:products,id',
        ]);

        Chat::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'message' => $request->message,
            'is_from_admin' => false,
        ]);

        return back()->with('success', 'Pesan berhasil dikirim ke Admin!');
    }

    public function indexUser()
    {
        $chats = Chat::where('user_id', Auth::id())
                     ->with('product')
                     ->orderBy('created_at', 'asc')
                     ->get();
                     
        // Mark admin messages as read
        Chat::where('user_id', Auth::id())
            ->where('is_from_admin', true)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.index', compact('chats'));
    }
}
