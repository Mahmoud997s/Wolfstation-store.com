<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;
use App\Models\Language;
use App\Models\Currency;
use App\Models\Order;
use App\Models\Post;
use App\Models\Post_con;
use App\Models\Cart;
use App\Models\User;
use App\Models\Home;
use Illuminate\Support\Facades\Session;

class MainFavController extends Controller {
    public function index() {
        if (!Auth::check()) {
            return redirect()->route('user.login');
        }
        $user = Auth::user();
        $user_id = $user->user_id;
        $currencie_id = session::get('currencie_id', 1);
        $currency = Currency::where('currencie_id', $currencie_id)->first();
        $language_id = session('language_id');
        $home_id = Home::where('language_id', $language_id)->first();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $current_lang = Language::where('id', $language_id)->first();
        $posts = Post::whereHas('likes', function ($query) {
            $user = Auth::user();
            $user_id = $user->user_id;
            $query->where('user_id', $user_id);
        })
            ->with(['category', 'userLike']) // إضافة العلاقات المطلوبة
            ->get();
        $orders = order::get();
        $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
        $cart_count = 0;
        $fav_count = 0;
        if (Auth::check()) {
            $user_id = Auth::id();
            $cart_count = Cart::where('user_id', $user_id)->count();
            $fav_count = Like::where('user_id', $user_id)->count();
        }
        return view('home.fav', compact(
            'home_id',
            'posts',
            'orders',
            'all_langauges',
            'all_currencys',
            'homes',
            'current_lang',
            'currency',
            'cart_count',
            'fav_count'
        ));
    }

    public function store(Request $request) {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً',
                'count' => 0
            ]);
        }

        $postId = $request->input('post_id');

        $existing = Like::where('user_id', $user->user_id)
            ->where('post_con_id', $postId)
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'تم إزالة المنتج من المفضلة';
            $action = 'removed';
        } else {
            Like::create([
                'user_id' => $user->user_id,
                'post_con_id' => $postId
            ]);
            $message = 'تم إضافة المنتج إلى المفضلة';
            $action = 'added';
        }

        $count = Like::where('user_id', $user->user_id)->count();
        session(['countfav' => $count]);

        return response()->json([
            'success' => true,
            'message' => $message,
            'count' => $count,
            'post_id' => $postId,
            'action' => $action
        ]);
    }

    public function destroy($id) {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ]);
        }

        $like = Like::where('user_id', $user->user_id)
            ->where('post_con_id', $id)
            ->first();

        if ($like) {
            $like->delete();
            $count = Like::where('user_id', $user->user_id)->count();
            session(['countfav' => $count]);

            return response()->json([
                'success' => true,
                'message' => 'تم إزالة المنتج من المفضلة',
                'count' => $count
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'المنتج غير موجود في المفضلة'
        ]);
    }
}
