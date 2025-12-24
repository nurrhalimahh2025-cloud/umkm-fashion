<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            $unread_chats = 0;
            if (\Illuminate\Support\Facades\Auth::check()) {
                $user = \Illuminate\Support\Facades\Auth::user();
                if ($user->role === 'admin') {
                    // Admin: Count all unread messages from users
                    $unread_chats = \App\Models\Chat::where('is_from_admin', false)
                                                  ->where('is_read', false)
                                                  ->count();
                } else {
                    // User: Count unread messages from admin
                    $unread_chats = \App\Models\Chat::where('user_id', $user->id)
                                                  ->where('is_from_admin', true)
                                                  ->where('is_read', false)
                                                  ->count();
                }
            }
            $view->with('unread_chats', $unread_chats);
        });
    }
}
