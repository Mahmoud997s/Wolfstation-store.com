<?php

namespace App\Http\Controllers;

use App\Models\Price;
use App\Models\Post;
use App\Models\Post_con;

use Illuminate\Http\Request;

class PriceController extends Controller {
    public function index() {
        $prices = Price::orderByDesc('updated_at')->get();
        $posts = Post::orderByDesc('post_id')->get();
        return view('admin.cp.post.price.price', compact('prices', 'posts'));
    }
    public function create() {
        $posts = Post::orderByDesc('post_id')->get();
        return view('admin.cp.post.price.addprice', compact('posts'));
    }
    public function store(Request $request) {
        $request->validate([
            'post_id' => 'required',
            'name' => 'required',
            'cost' => 'required',
            'le' => 'required',
        ]);
        $price = new price();
        $price->post_id = $request->post_id;
        $price->post_con_id = $request->post_con_id;
        $price->name = $request->name;
        $price->cost = $request->cost;
        $price->le = $request->le;
        $price->save();
        if ($price == true) {
            return redirect()->back();
        }
    }
    public function show($post_id) {
        $prices = Price::where('post_id', $post_id)->orderByDesc('updated_at')->get();
        $posts = Post::get();

        return view('admin.cp.post.price.show', compact('prices', 'posts'));
    }
    public function edit($price) {
        $prices = Price::where('price_id', $price)->orderByDesc('updated_at')->get();
        $posts = Post::orderByDesc('updated_at')->get();
        return view('admin.cp.post.price.editprice', compact('prices', 'posts'));
    }
    public function update(Request $request, $price) {
        $price = Price::where('price_id', $price);
        $price->update(
            [
                'post_id' => $request->post_id,
                'post_con_id' => $request->post_con_id,
                'name' => $request->name,
                'cost' => $request->cost,

                'le' => $request->le,
            ]

        );
        if ($price == true) {
            return redirect()->back();
        }
    }
    public function destroy($price) {
        Price::where('price_id', $price)->delete();
        return back();
    }
    public function shoo($id) {
        $price = Price::where('price_id', $id);
        $price->update(['shoo' => 1]);
        $prices = Price::where('price_id', $id)->get();
        return view('admin.cp.post.price.shoo', compact('prices'));
    }
    public function noshoo($id) {
        $price = Price::where('price_id', $id);
        $price->update(['shoo' => null]);
        $prices = Price::where('price_id', $id)->get();
        return view('admin.cp.post.price.shoo', compact('prices'));
    }
    public function instok($id) {
        $price = Price::where('price_id', $id);
        $price->update(['instok' => 1]);
        $prices = Price::where('price_id', $id)->get();
        return view('admin.cp.post.price.instok', compact('prices'));
    }
    public function noinstok($id) {
        $price = Price::where('price_id', $id);
        $price->update(['instok' => null]);
        $prices = Price::where('price_id', $id)->get();
        return view('admin.cp.post.price.instok', compact('prices'));
    }

    public function updated($id) {
        $price = Price::where('price_id', $id);
        $price->update(['updated' => time()]);
        return back();
    }

    public function ajax($id) {
        $post_cons = Post_con::where('post_id', $id)->get();
        return view('admin.cp.post.price.ajax', compact('post_cons'));
    }
}
