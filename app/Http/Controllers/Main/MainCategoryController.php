<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use App\Models\Cat;
use App\Models\Bab;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Post_con;
use App\Models\User;
use App\Models\Cart;
use App\Models\Like;
use App\Models\Coment;
use App\Models\Offar;
use App\Models\Collection;
use App\Models\Collection_con;
use App\Models\Currency;
use App\Models\Language;
use App\Models\Home;
use Illuminate\Support\Facades\Auth;



class MainCategoryController extends Controller
{
    public function index($url)
    {
        $urlShort = str_replace('.html', '', $url);
        $searchUrls = [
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

        $languageId = session('language_id');
        $currencie_id = session('currencie_id');
        $currency = Currency::where('currencie_id', $currencie_id)->first();

        $current_lang = Language::where('id', $languageId)->first();
        $homes = Home::where('language_id', $languageId)->orderByDesc('updated_at')->get();
        $home_id = Home::where('language_id', $languageId)->first();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('updated_at')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();

        $cat = Cat::where('is_active', 1)
            ->where(function ($query) use ($searchUrls) {
                foreach ($searchUrls as $sUrl) {
                    $query->orWhere('url', $sUrl);
                    if (config('database.default') === 'mysql') {
                        $query->orWhereRaw('LOWER(url) = ?', [strtolower($sUrl)]);
                    }
                }
            })->first();

        // ✅ تعليق عربي: التأكد من وجود القسم قبل محاولة استخدامه لتجنب خطأ 500
        if (!$cat) {
            abort(404);
        }

        $all_babs = Bab::where('is_active', 1)->where('cat_id', $cat->cat_id)->orderByDesc('updated_at')->get();
        $collections = Collection::where('is_active', 1)->orderByDesc('updated_at')->get();
        $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
        $carts = collect();
        $favs = collect();
        $cart_count = 0;
        $fav_count = 0;
        if (Auth::check()) {
            $user_id = Auth::id();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $cart_count = Cart::where('user_id', $user_id)->count();
            $fav_count = Like::where('user_id', $user_id)->count();
        }

        return view('home.category', compact(
            'collections',
            'collection_cons',
            'current_lang',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'currency',
            'cat',
            'all_babs',
            'carts',
            'favs',
            'cart_count',
            'fav_count'
        ));
    }
}
