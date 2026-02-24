<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;
use App\Models\Language;
use App\Models\Currency;
use App\Models\Order;
use App\Models\Post;
use App\Models\Post_con;
use App\Models\Cart;
use App\Models\User;
use App\Models\Home;
use Illuminate\Support\Facades\Session;


class LikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Like $like)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Like $like)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Like $like)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($like_id)
    {
        Like::where('like_id', $like_id)->delete();
        return redirect()->back();
    }
    public function addfavtpost($post_con_id)
    {
        if (session('user_login') == '1') {
            $user_id = session('user_id');
        } elseif (session('user_login') == '0') {
            $session_id = Session::getId();
            $user_id = $session_id;
        }
        $fav = new Like();
        $fav->user_id = $user_id;
        $fav->post_con_id = $post_con_id;
        $fav->save();
        $favs = Like::where('user_id', $user_id)->count();
        session()->put('countfav', $favs);
        return response()->json([
            'success' => true,
            'message' => __('تم إضافة المنتج للمفضلة بنجاح'),
            'count' => $favs
        ]);
    }
    public function view_fav()
    {
        $user_id = "";

        if (session('user_login') == '1') {
            $user_id = session('user_id');
        } elseif (session('user_login') == '0') {
            $session_id = Session::getId();
            $user_id = $session_id;
        }
        $home_id = Home::where('language_id', session('language_id'))->first();

        $carts = Cart::where('user_id', $user_id)->get();
        $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $post_cons = Post_con::get();
        $posts = Post::get();
        $orders = order::get();
        $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();

        $favs = Like::where('user_id', $user_id)->get();
        $user_id = User::where('user_id', $user_id)->first();

        return view('home.Ar.view_fav', compact('favs', 'post_cons', 'home_id', 'posts', 'orders', 'all_langauges', 'all_currencys', 'carts', 'user_id', 'homes'));
    }
}
