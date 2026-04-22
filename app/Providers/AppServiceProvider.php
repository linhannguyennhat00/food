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
        \Illuminate\Support\Facades\View::composer(['banhang.layout.master', 'banhang.checkout'], function (\Illuminate\View\View $view) {
            $loai_sp = \App\Models\TypeProduct::all();
            $view->with('loai_sp', $loai_sp);

            if (\Illuminate\Support\Facades\Auth::check()) {
                $user = \Illuminate\Support\Facades\Auth::user();
                $notifications = $user->unreadNotifications;
                $view->with('notifications', $notifications);
            }

            if(\Illuminate\Support\Facades\Session::has('cart')){
                $oldCart=\Illuminate\Support\Facades\Session::get('cart');
                $cart=new \App\Models\Cart($oldCart);
                $view->with(['cart'=>\Illuminate\Support\Facades\Session::get('cart'),'productCarts'=>$cart->items,'totalPrice'=>$cart->totalPrice,'totalQty'=>$cart->totalQty]);
            }
        });

        \Illuminate\Support\Facades\View::composer('admin.header', function (\Illuminate\View\View $view) {
            $count_pending_bill = \App\Models\Bill::where('status', 'Pending')->count();
            $view->with('count_pending_bill', $count_pending_bill);
        });
    }
}
