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

    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            if (\Illuminate\Support\Facades\Schema::hasTable('cart_items')) {
                $cartCount = \App\Models\CartItem::where(function($q) {
                    if (auth()->check()) {
                        $q->where('user_id', auth()->id());
                    } else {
                        $q->where('session_id', session()->getId());
                    }
                })->sum('quantity');
            } else {
                $cartCount = 0;
            }
            $view->with('cartCount', (int)$cartCount);
        });
    }
}
