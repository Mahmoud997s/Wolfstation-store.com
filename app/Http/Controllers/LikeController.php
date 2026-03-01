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
    public function addfavtpost($id)
    {
        $user_id = auth()->id() ?? session('user_id');
        $session_id = Session::getId();

        // Try to identify if $id is post_id or post_con_id
        $post_con_id = null;
        $post_id = null;

        $post_con = Post_con::where('post_con_id', $id)->first();
        if ($post_con) {
            $post_con_id = $id;
            $post_id = $post_con->post_id;
        } else {
            $post = Post::where('post_id', $id)->first();
            if ($post) {
                $post_id = $id;
                $pc = Post_con::where('post_id', $id)->first();
                $post_con_id = $pc ? $pc->post_con_id : null;
            }
        }

        if (!$post_id) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }

        // Check for duplicates across both identifiers
        $exists = Like::where('post_id', $post_id)
            ->where(function ($query) use ($user_id, $session_id) {
                if ($user_id) $query->where('user_id', $user_id);
                if ($session_id) $query->orWhere('session_id', $session_id);
            })->exists();

        if (!$exists) {
            $fav = new Like();
            $fav->user_id = $user_id;
            $fav->session_id = $session_id;
            $fav->post_id = $post_id;
            $fav->post_con_id = $post_con_id;
            $fav->save();
        }

        $favsCount = Like::where(function ($query) use ($user_id, $session_id) {
            if ($user_id) $query->where('user_id', $user_id);
            if ($session_id) $query->orWhere('session_id', $session_id);
        })->count();

        session()->put('countfav', $favsCount);

        return response()->json([
            'success' => true,
            'message' => __('تم إضافة المنتج للمفضلة بنجاح'),
            'count' => $favsCount
        ]);
    }

    public function view_fav()
    {
        $user_id = auth()->id() ?? session('user_id');
        $session_id = Session::getId();
        
        $home_id = Home::where('language_id', session('language_id'))->first();

        $carts = Cart::where(function($q) use ($user_id, $session_id) {
            if ($user_id) $q->where('user_id', $user_id);
            if ($session_id) $q->orWhere('session_id', $session_id);
        })->get();

        $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();
        $post_cons = Post_con::get();
        $posts = Post::get();
        $orders = order::get();
        $homes = Home::where('language_id', session('language_id'))->orderByDesc('updated_at')->get();

        $favs = Like::where(function($query) use ($user_id, $session_id) {
            if ($user_id) $query->where('user_id', $user_id);
            if ($session_id) $query->orWhere('session_id', $session_id);
        })->get();
        
        $user_data = $user_id ? User::where('user_id', $user_id)->first() : null;

        return view('home.Ar.view_fav', compact('favs', 'post_cons', 'home_id', 'posts', 'orders', 'all_langauges', 'all_currencys', 'carts', 'user_data', 'homes'));
    }
}
