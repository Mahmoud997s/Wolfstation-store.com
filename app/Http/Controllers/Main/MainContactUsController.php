<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;

use App\Models\Bab;
use App\Models\Brand;
use App\Models\Cart;

use App\Models\Cat;
use App\Models\Collection;
use App\Models\Collection_con;
use App\Models\Coment;
use App\Models\Currency;
use App\Models\Home;
use App\Models\Language;
use App\Models\Like;
use App\Models\Offar;
use App\Models\Post;
use App\Models\Post_con;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MainContactUsController extends Controller {
    public function index() {
        if (!session('body_css')) {
            session()->put('body_css', 'dark_mode');
            session()->put('moon_icon', url('homecss/img/moon.png'));
        }
        if (session('home_page')) {
            $langauges = Language::where('id', session('language_id'))->orderByDesc('is_active')->get();
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
            $current_lang = Language::where('id', 1)->first();
            $currencie_id = session::get('currencie_id', 1);
            $currency = Currency::where('currencie_id', $currencie_id)->first();
            $posts = Post::whereHas('likes', function ($query) {
                $user = Auth::user();
                $user_id = $user->user_id;
                $query->where('user_id', $user_id);
            });
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $user_id = 0;
            $cart_count = 0;
            $fav_count = 0;
            if (Auth::check()) {
                $user_id = Auth::id();
                $cart_count = Cart::where('user_id', $user_id)->count();
                $fav_count = Like::where('user_id', $user_id)->count();
            }
            $users = User::get();
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
        } else {
            $langauges = Language::where('id', session('language_id'))->first();
            Session::put('language_name', $langauges->name);
            $currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
            $currencie_id = session::get('currencie_id', 1);
            $currency = Currency::where('currencie_id', $currencie_id)->first();
            $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
            $home_id = Home::where('language_id', session('language_id'))->first();
            $all_langauges = Language::orderByDesc('id')->get();
            $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_cats = Cat::where('is_active', 1)->where('home_id', $home_id->home_id)->orderByDesc('updated_at')->get();
            $all_babs = Bab::where('is_active', 1)->orderByDesc('is_active')->get();
            $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
            $all_posts = Post::where('is_active', 1)->orderByDesc('is_active')->get();
            $users = User::get();
            $user_id = 0;
            $carts = Cart::where('user_id', $user_id)->get();
            $favs = Like::where('user_id', $user_id)->get();
            if (session('user_login') == '1') {
                $user_id = session('user_id');
            } elseif (session('user_login') == '0') {
                $session_id = Session::getId();
                $user_id = $session_id;
            }
            $user_id = 0;
            $cart_count = 0;
            $fav_count = 0;
            if (Auth::check()) {
                $user_id = Auth::id();
                $cart_count = Cart::where('user_id', $user_id)->count();
                $fav_count = Like::where('user_id', $user_id)->count();
            }
            $coments = Coment::where('shoo', 1)->get();
            $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
            $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
            $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
            $current_lang = Language::where('id', 1)->first();
        }
        return view('home.contact_us', compact(
            'collections',
            'collection_cons',
            'langauges',
            'currencys',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'currency',
            'homes',
            'current_lang',
            'cart_count',
            'fav_count',
            'all_babs',
            'all_brands',
            'all_posts',
            'all_offars',
            'coments',
            'users',
            'user_id',
            'carts',
            'favs'
        ));
    }
}
