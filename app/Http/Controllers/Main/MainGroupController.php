<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Cat;
use App\Models\Bab;
use App\Models\Post;
use App\Models\Like;
use App\Models\Cart;
use App\Models\Currency;
use App\Models\Language;
use App\Models\Home;

class MainGroupController extends Controller
{
    public function index($url)
    {
        $urlShort = str_replace('.html', '', $url);
        $searchTerms = [
            $urlShort,
            str_replace('-', ' ', $urlShort),
            str_replace('_', ' ', $urlShort),
            str_replace(' ', '-', $urlShort),
            str_replace(' ', '_', $urlShort),
        ];

        // ✅ تعليق عربي: التأكد من وجود بيانات الجلسة الأساسية لتجنب أخطاء الهيدر
        if (!session('language_id')) {
            session()->put('language_id', 1);
            session()->put('ramz', 'Ar');
            $currency = Currency::where('currencie_id', 1)->first();
            session()->put('currencie_id', $currency->currencie_id);
            session()->put('currencie_name', $currency->name);
            session()->put('currencie_cost', $currency->cost);
            session()->put('currencie_logo', $currency->logo);
        }

        $languageId = session('language_id', 1);
        $currencie_id = session('currencie_id', 1);
        $currency = Currency::where('currencie_id', $currencie_id)->first();
        $current_lang = Language::where('id', $languageId)->first();
        $home_id = Home::where('language_id', $languageId)->first();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('updated_at')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $all_cats = Cat::where('is_active', 1)->orderByDesc('updated_at')->get();

        $bab = Bab::where('is_active', 1)
            ->where(function ($query) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $query->orWhere('url', $term);
                    if (config('database.default') === 'mysql') {
                        $query->orWhereRaw('LOWER(url) = ?', [strtolower($term)]);
                    }
                }
            })->firstOrFail();
        $homes = Home::where('language_id', $languageId)->orderByDesc('updated_at')->get();
        $carts = collect();
        $favs = collect();
        $cart_count = 0;
        $fav_count = 0;
        $user_id = Auth::id();

        if ($user_id) {
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $cart_count = Cart::where('user_id', $user_id)->count();
            $fav_count = Like::where('user_id', $user_id)->count();
        }

        // Performance Fix: Pagination for products in group
        $all_posts = Post::with(['category', 'bab', 'userLike', 'prices'])
            ->where('bab_id', $bab->bab_id)
            ->where('is_active', 1)
            ->orderByDesc('updated_at')
            ->paginate(12);

        foreach ($all_posts as $post) {
            $post->converted_price = $post->converted_price;
            $post->converted_old_price = $post->converted_old_price;
            $post->is_like = $post->userLike ? true : false;
        }

        return view('home.group', compact(
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'bab',
            'current_lang',
            'currency',
            'all_posts',
            'carts',
            'favs',
            'fav_count',
            'cart_count'
        ));
    }
}
