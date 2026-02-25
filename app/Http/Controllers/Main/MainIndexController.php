<?php

namespace App\Http\Controllers\Main;

use App\Models\Cat;
use App\Models\Cart;
use App\Models\Currency;
use App\Models\Home;
use App\Models\Like;
use App\Models\Language;
use App\Models\Post;
use App\Models\User;
use App\Models\Coment;
use App\Models\Banner;
use App\Models\Collection;
use App\Models\Collection_con;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Controller;



class MainIndexController extends Controller
{
    public function index()
    {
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

        $language_id = session('language_id');
        $currencie_id = session('currencie_id');
        $currency = Currency::where('currencie_id', $currencie_id)->first();
        $home_id = Home::where('language_id', $language_id)->first();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $Bannars = Banner::where('is_active', 1)->orderByDesc('updated_at')->get();
        $all_cats = Cat::where('is_active', 1)->where('home_id', optional($home_id)->id ?? 1)->orderByDesc('cat_id')->get();
        
        // Performance Fix: Eager Loading relationships and limiting collection fetches
        $collections = Collection::where('is_active', 1)
            ->with(['posts' => function($query) {
                $query->where('posts.is_active', 1)->orderByDesc('post_id');
            }])
            ->orderByDesc('collection_id')
            ->get();

        $current_lang = Language::where('id', $language_id)->first();
        $coments = Coment::where('shoo', 1)->take(5)->get(); // Limit comments
        
        // CRITICAL PERFORMANCE FIX: Removed User::get() - Never fetch all users on homepage
        // $users = User::get(); 
        
        $homes = Home::where('language_id', $language_id)->orderByDesc('updated_at')->get();
        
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

        // Performance Fix: Limit posts shown on homepage instead of fetching all
        $all_posts = Post::where('is_active', 1)->orderByDesc('post_id')->take(12)->get();
        $best_sellers = Post::where('is_active', 1)->where('is_best_seller', 1)->orderByDesc('post_id')->take(12)->get();
        
        return view('home.index', compact(
            'collections',
            'Bannars',
            'current_lang',
            'currency',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_posts',
            'best_sellers',
            'coments',
            'cart_count',
            'fav_count'
        ));
    }

    public function search(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'search' => 'required|string|max:100'
        ]);

        $searchTerm = trim($request->search);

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

    public function search(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'search' => 'required|string|max:100'
        ]);

        $searchTerm = trim($request->search);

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

        $language_id = session('language_id');
        $currencie_id = session('currencie_id');
        $currency = Currency::where('currencie_id', $currencie_id)->first();
        $home_id = Home::where('language_id', $language_id)->first();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $all_cats = Cat::where('is_active', 1)->where('home_id', optional($home_id)->id ?? 1)->orderByDesc('cat_id')->get();
        
        // Performance Fix: Eager Loading
        $collections = Collection::where('is_active', 1)
            ->with(['posts' => function($query) {
                $query->where('posts.is_active', 1);
            }])
            ->orderByDesc('collection_id')
            ->get();

        $current_lang = Language::where('id', $language_id)->first();
        $coments = Coment::where('shoo', 1)->take(5)->get();
        
        // CRITICAL PERFORMANCE FIX: Removed User::get()
        // $users = User::get();
        
        $homes = Home::where('language_id', $language_id)->orderByDesc('updated_at')->get();
        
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

        $searchWords = array_filter(explode(' ', $searchTerm));

        $all_posts = Post::with(['category', 'bab', 'userLike', 'prices'])
            ->where('is_active', 1)
            ->where(function($query) use ($searchWords) {
                foreach ($searchWords as $word) {
                    $query->orWhere('name', 'like', "%{$word}%")
                          ->orWhere('title', 'like', "%{$word}%")
                          ->orWhere('describe', 'like', "%{$word}%")
                          ->orWhere('kyword', 'like', "%{$word}%")
                          ->orWhereHas('bab', function($q) use ($word) {
                              $q->where('name', 'like', "%{$word}%")
                                ->orWhereHas('category', function($q2) use ($word) {
                                    $q2->where('name', 'like', "%{$word}%");
                                });
                          });
                }
            })
            ->orderByDesc('post_id')
            ->paginate(12);

        $suggested_posts = collect();
        if ($all_posts->isEmpty()) {
            $suggested_posts = Post::with(['category', 'bab', 'userLike', 'prices'])
                ->where('is_active', 1)
                ->orderByDesc('post_id')
                ->take(8)
                ->get();

            foreach ($suggested_posts as $post) {
                $post->converted_price = number_format($post->le / session('currencie_cost', 1), 2, '.', '');
                $is_like = false;
                if (Auth::check()) {
                    $is_like = Like::where('user_id', Auth::id())->where('post_id', $post->post_id)->exists();
                }
                $post->is_like = $is_like;
            }
        }

        // ✅ إضافة البيانات الناقصة لتصميم البطاقات الحديث
        foreach ($all_posts as $post) {
            $post->converted_price = number_format($post->le / session('currencie_cost', 1), 2, '.', '');
            $is_like = false;
            if (Auth::check()) {
                $is_like = Like::where('user_id', Auth::id())->where('post_id', $post->post_id)->exists();
            }
            $post->is_like = $is_like;
        }

        $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();

        return view('home.search', compact(
            'collections',
            'current_lang',
            'currency',
            'homes',
            'home_id',
            'all_langauges',
            'all_currencys',
            'all_cats',
            'all_posts',
            'coments',
            'cart_count',
            'fav_count',
            'searchTerm',
            'suggested_posts'
        ));
    }
}
