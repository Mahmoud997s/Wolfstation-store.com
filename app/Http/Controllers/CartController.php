<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;

use App\Models\CartCon;
use App\Models\Like;
use App\Models\Order;
use App\Models\Post;
use App\Models\Plan;
use App\Models\Post_con;
use App\Models\Post_con_in;
use App\Models\Language;
use App\Models\Currency;
use App\Models\Home;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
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
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($cart_id)
    {
        Cart::where('cart_id', $cart_id)->delete();
        return redirect()->back();
    }

    public function addcartpost($post_id)
    {
        $data = ['post_id' => $post_id, 'add' => 1];

        if (auth()->check()) {
            $user_id = auth()->id();
            $data['user_id'] = $user_id;
            session()->put('user_login', '1');
            session()->put('user_id', $user_id);
        } else {
            $session_id = \Illuminate\Support\Facades\Session::getId();
            $data['session_id'] = $session_id; // Store session_id for guests
            session()->put('user_login', '0');
        }

        $cart = new Cart();
        $cart->fill($data); // Use fill to handle both user_id and session_id safely
        $cart->save();

        if (auth()->check()) {
            $carts = Cart::where('user_id', auth()->id())->count();
        } else {
            $session_id = \Illuminate\Support\Facades\Session::getId();
            $carts = Cart::where('session_id', $session_id)->count();
        }

        session()->put('countcart', $carts);
        return response()->json([
            'success' => true,
            'message' => __('تم إضافة المنتج إلى السلة بنجاح'),
            'count' => $carts
        ]);
    }
}
