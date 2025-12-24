<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function indexAdmin()
    {
        $users = User::whereHas('chats')
                     ->withCount(['chats as unread_count' => function ($query) {
                         $query->where('is_from_admin', false)->where('is_read', false);
                     }])
                     ->orderByDesc('unread_count')
                     ->get();

        return view('admin.chat.index', compact('users'));
    }

    public function showAdmin(User $user)
    {
        $chats = Chat::where('user_id', $user->id)
                     ->with('product')
                     ->orderBy('created_at', 'asc')
                     ->get();

        Chat::where('user_id', $user->id)
            ->where('is_from_admin', false)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('admin.chat.show', compact('user', 'chats'));
    }

    public function reply(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string',
        ]);

        Chat::create([
            'user_id' => $request->user_id,
            'message' => $request->message,
            'is_from_admin' => true,
        ]);

        return back()->with('success', 'Balasan terkirim!');
    }
}
