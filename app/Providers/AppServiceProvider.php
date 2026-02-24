<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Home;
use App\Models\Language;
use App\Models\Currency;
use App\Models\Cat;
use App\Models\Cart;
use App\Models\Like;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['home.shared.header', 'home.shared.footer'], function ($view) {
            // {{-- تعليق عربي: جلب اللغة الحالية من الجلسة أو استخدام القيمة الافتراضية 1 --}}
            $language_id = Session::get('language_id', 1);

            // {{-- تعليق عربي: جلب بيانات الموقع الأساسية بناءً على اللغة --}}
            $home_id = Home::where('language_id', $language_id)->first();
            $homes = Home::where('language_id', $language_id)->orderByDesc('updated')->get();

            // {{-- تعليق عربي: جلب قوائم اللغات والعملات المفعلة لاستخدامها في القوائم المنسدلة --}}
            $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();

            // {{-- تعليق عربي: جلب الأقسام المفعلة لعرضها في شريط التنقل --}}
            $navCats = Cat::where('is_active', 1)->get();

            // {{-- تعليق عربي: حساب عدد عناصر السلة والمفضلة للمستخدم المسجل أو الزائر --}}
            $cart_count = 0;
            $fav_count = 0;

            if (Auth::check()) {
                $user_id = Auth::id();
                $cart_count = Cart::where('user_id', $user_id)->count();
                $fav_count = Like::where('user_id', $user_id)->count();
            } else {
                $session_id = Session::getId();
                $cart_count = Cart::where('session_id', $session_id)->count();
            }

            $view->with([
                'home_id' => $home_id,
                'homes' => $homes,
                'all_langauges' => $all_langauges,
                'all_currencys' => $all_currencys,
                'navCats' => $navCats,
                'cart_count' => $cart_count,
                'fav_count' => $fav_count,
            ]);
        });
    }
}
