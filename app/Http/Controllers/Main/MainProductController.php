<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;
use App\Models\Language;
use App\Models\Currency;
use App\Models\Post;
use App\Models\Cart;
use App\Models\Home;
use App\Models\PostOption;
use Illuminate\Support\Facades\Session;

class MainProductController extends Controller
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

        $language_id = session('language_id');
        $currencie_id = session('currencie_id');
        $currency = Currency::where('currencie_id', $currencie_id)->first();
        $current_lang = Language::where('id', $language_id)->first();
        $home_id = Home::where('language_id', $language_id)->first();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('updated_at')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();

        $post = Post::where('is_active', 1)
            ->where(function ($query) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $query->orWhere('url', $term)
                        ->orWhere('name', $term);
                    
                    if (config('database.default') === 'mysql') {
                        $query->orWhereRaw('LOWER(url) = ?', [strtolower($term)])
                            ->orWhereRaw('LOWER(name) = ?', [strtolower($term)]);
                    }
                }
            })
            ->with([
                'prices' => function ($q) {
                    $q->where('is_active', 1);
                }
            ])
            ->with(['imgposts'])
            ->firstOrFail();

        $prices = $post->prices()->active()->get();
        $options = PostOption::where('post_id', $post->post_id)
            ->where('is_active', 1)
            ->select('id', 'post_id', 'type', 'name', 'depends_on_option_id', 'depends_on_value')
            ->with(['options', 'inputs', 'selects'])
            ->get();

        $hasPrices = $prices->count() > 0;
        $hasOptions = $options->count() > 0;

        $cart_count = 0;
        $fav_count = 0;
        if (Auth::check()) {
            $user = Auth::user();
            $cart_count = Cart::where('user_id', $user->user_id)->count();
            $fav_count = Like::where('user_id', $user->user_id)->count();
        }

        $currencyCost = session('currencie_cost', 1);
        $currencyName = session('currencie_name', 'USD');

        $homes = Home::where('language_id', $language_id)->orderByDesc('updated_at')->get();

        return view('home.product', compact(
            'home_id',
            'post',
            'prices',
            'options',
            'hasPrices',
            'hasOptions',
            'currency',
            'all_langauges',
            'all_currencys',
            'homes',
            'current_lang',
            'cart_count',
            'fav_count',
            'currencyCost',
            'currencyName'
        ));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $user = Auth::user();

        $request->validate([
            'post_id' => 'required|exists:posts,post_id',
        ]);

        $postId = $request->input('post_id');
        $post = Post::find($postId);

        if (!$post) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود'
            ], 404);
        }

        $existingCart = Cart::where('user_id', $user->user_id)
            ->where('post_id', $postId)
            ->first();

        if ($existingCart) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج مضاف بالفعل في السلة',
                'action' => 'already_exists'
            ]);
        }

        $cart = new Cart();
        $cart->user_id = $user->user_id;
        $cart->post_id = $postId;
        $cart->add = 1;
        $cart->save();

        $count = Cart::where('user_id', $user->user_id)->count();
        Session::put('countcart', $count);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المنتج إلى السلة',
            'count' => $count,
            'post_id' => $postId,
            'action' => 'added'
        ]);
    }
}
