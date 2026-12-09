<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', function ($view) {
            $userId = Auth::id();
            $hasUnreadChat = false;

            if ($userId && ! request()->is('chat*')) {
                $hasUnreadChat = Message::active()
                    ->where('sender_id', '!=', $userId)
                    ->whereNull('read_at')
                    ->whereHas('conversation', fn ($q) => $q
                        ->where('user_one_id', $userId)
                        ->orWhere('user_two_id', $userId)
                    )
                    ->exists();
            }

            $view->with('hasUnreadChat', $hasUnreadChat);
        });
    }
}
