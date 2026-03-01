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
        $user_id = auth()->id() ?? session('user_id');
        $session_id = Session::getId();

        $currencie_id = Session::get('currencie_id', 1);
        $currency = Currency::where('currencie_id', $currencie_id)->first();
        $language_id = session('language_id');
        $home_id = Home::where('language_id', $language_id)->first();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $current_lang = Language::where('id', $language_id)->first();
        
        $posts = Post::whereHas('likes', function ($query) use ($user_id, $session_id) {
            $query->where(function($q) use ($user_id, $session_id) {
                if ($user_id) {
                    $q->where('user_id', $user_id);
                } else {
                    $q->where('session_id', $session_id);
                }
            });
        })
            ->with(['category', 'userLike'])
            ->get();

        $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();
        
        $cart_count = Cart::where(function($q) use ($user_id, $session_id) {
            if ($user_id) {
                $q->where('user_id', $user_id);
            } else {
                $q->where('session_id', $session_id);
            }
        })->count();

        $fav_count = Like::where(function($q) use ($user_id, $session_id) {
            if ($user_id) {
                $q->where('user_id', $user_id);
            } else {
                $q->where('session_id', $session_id);
            }
        })->count();

        session(['countfav' => $fav_count, 'countcart' => $cart_count]);

        return view('home.fav', compact(
            'home_id',
            'posts',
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
        $user_id = auth()->id() ?? session('user_id');
        $session_id = Session::getId();
        $postId = $request->input('post_id');

        $existing = Like::where('post_id', $postId)
            ->where(function ($query) use ($user_id, $session_id) {
                if ($user_id) {
                    $query->where('user_id', $user_id);
                } else {
                    $query->where('session_id', $session_id);
                }
            })
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'تم إزالة المنتج من المفضلة';
            $action = 'removed';
        } else {
            $pc = Post_con::where('post_id', $postId)->first();
            Like::create([
                'user_id' => $user_id,
                'session_id' => $session_id,
                'post_id' => $postId,
                'post_con_id' => $pc ? $pc->post_con_id : null
            ]);
            $message = 'تم إضافة المنتج إلى المفضلة';
            $action = 'added';
        }

        $count = Like::where(function ($query) use ($user_id, $session_id) {
            if ($user_id) {
                $query->where('user_id', $user_id);
            } else {
                $query->where('session_id', $session_id);
            }
        })->count();
        
        session(['countfav' => $count]);

        return response()->json([
            'success' => true,
            'message' => $message,
            'count' => $count,
            'action' => $action
        ]);
    }

    public function destroy($id) {
        $user_id = auth()->id() ?? session('user_id');
        $session_id = Session::getId();

        $like = Like::where('post_id', $id)
            ->where(function ($query) use ($user_id, $session_id) {
                if ($user_id) {
                    $query->where('user_id', $user_id);
                } else {
                    $query->where('session_id', $session_id);
                }
            })
            ->first();

        if ($like) {
            $like->delete();
            $count = Like::where(function ($query) use ($user_id, $session_id) {
                if ($user_id) {
                    $query->where('user_id', $user_id);
                } else {
                    $query->where('session_id', $session_id);
                }
            })->count();
            
            session(['countfav' => $count]);

            return response()->json([
                'success' => true,
                'message' => 'تم إزالة المنتج من المفضلة',
                'count' => $count
            ]);
        }

        return response()->json(['success' => false, 'message' => 'المنتج غير موجود']);
    }
}
