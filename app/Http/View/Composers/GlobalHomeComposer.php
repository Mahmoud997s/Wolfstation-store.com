<?php

namespace App\Http\View\Composers;

use Illuminate\View\View;
use App\Models\Home;
use App\Models\Cat;
use App\Models\Like;
use App\Models\Cart;
use App\Models\Language;
use App\Models\Currency;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class GlobalHomeComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view)
    {
        // Avoid running on admin views if they happen to match the pattern
        if (str_contains($view->getName(), 'admin.')) {
            return;
        }

        $language_id = Session::get('language_id', 1);
        
        // Fetch Home settings (Cached for performance)
        $home_id = Cache::remember("global_home_id_$language_id", 60, function () use ($language_id) {
            return Home::where('language_id', $language_id)->first();
        });

        $homes = Cache::remember("global_homes_$language_id", 60, function () use ($language_id) {
            return Home::where('language_id', $language_id)->orderByDesc('updated')->get();
        });

        // Fetch Navbar Categories
        $navCats = Cache::remember("global_nav_cats", 600, function () {
            return Cat::where('is_active', 1)->get();
        });

        // Fetch Counts (Dynamic)
        $user_id = Session::get('user_id');
        $fav_count = 0;
        $cart_count = 0;

        if ($user_id) {
            $fav_count = Like::where('user_id', $user_id)->count();
            $cart_count = Cart::where('user_id', $user_id)->count();
        }

        // Shared across all targeted views
        $view->with([
            'home_id' => $home_id,
            'homes' => $homes,
            'navCats' => $navCats,
            'fav_count' => $fav_count,
            'cart_count' => $cart_count,
            'all_langauges' => Language::where('is_active', 1)->get(),
            'all_currencys' => Currency::where('is_active', 1)->get(),
        ]);
    }
}
