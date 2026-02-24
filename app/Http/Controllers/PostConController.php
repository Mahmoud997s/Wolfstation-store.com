<?php

namespace App\Http\Controllers;

use App\Models\Post_con;
use App\Models\Post_con_in;
use App\Models\Post;
use Illuminate\Http\Request;

class PostConController extends Controller {
    public function create() {
        $posts = Post::orderByDesc('post_id')->get();
        return view('admin.cp.post.postcon.addpostcon', compact('posts'));
    }
    public function store(Request $request) {
        $request->validate([
            'post_id' => 'required',
            'name' => 'required',
            'add' => 'required',
            'cost' => 'required',
            'le' => 'required',
            'text' => 'required'
        ]);
        $Post_con = new Post_con();
        $Post_con->post_id = $request->post_id;
        $Post_con->name = $request->name;
        $Post_con->add = $request->add;
        $Post_con->cost = $request->cost;
        $Post_con->le = $request->le;
        $Post_con->text = $request->text;
        $Post_con->save();
        if ($Post_con == true) {
            return redirect()->action([PostConController::class, 'show'], ['id' => $request->post_id]);
        }
    }
    public function show($post_id) {
        $postcons = Post_con::where('post_id', $post_id)->orderByDesc('updated_at')->get();
        $post_con_ins = Post_con_in::get();
        $posts = Post::get();

        return view('admin.cp.post.postcon.postcon', compact('postcons', 'post_con_ins', 'posts'));
    }
    public function edit($post_con) {
        $postcons = Post_con::where('post_con_id', $post_con)->orderByDesc('updated_at')->get();
        $posts = Post_con::orderByDesc('updated_at')->get();
        return view('admin.cp.post.postcon.editpostcon', compact('postcons', 'posts'));
    }
    public function update(Request $request, $post_con) {
        $Post_con = Post_con::where('post_con_id', $post_con);
        $Post_con->update(
            [
                'post_id' => $request->post_id,
                'name' => $request->name,
                'cost' => $request->cost,
                'add' => $request->add,
                'le' => $request->le,
                'text' => $request->text
            ],

        );
        if ($Post_con == true) {
            return redirect()->action([PostConController::class, 'show'], ['id' => $request->post_id]);
        }
    }
    public function destroy($post_con) {
        Post_con::where('post_con_id', $post_con)->delete();
        return back();
    }
    public function shoo($id) {
        $Post_con = Post_con::where('post_con_id', $id);
        $Post_con->update(['shoo' => 1]);
        $post_cons = Post_con::where('post_con_id', $id)->get();
        return view('admin.cp.post.postcon.shoo', compact('post_cons'));
    }
    public function noshoo($id) {
        $Post_con = Post_con::where('post_con_id', $id);
        $Post_con->update(['shoo' => null]);
        $post_cons = Post_con::where('post_con_id', $id)->get();
        return view('admin.cp.post.postcon.shoo', compact('post_cons'));
    }
    public function instok($id) {
        $Post_con = Post_con::where('post_con_id', $id);
        $Post_con->update(['instok' => 1]);
        $post_cons = Post_con::where('post_con_id', $id)->get();
        return view('admin.cp.post.postcon.instok', compact('post_cons'));
    }
    public function noinstok($id) {
        $Post_con = Post_con::where('post_con_id', $id);
        $Post_con->update(['instok' => null]);
        $post_cons = Post_con::where('post_con_id', $id)->get();
        return view('admin.cp.post.postcon.instok', compact('post_cons'));
    }

    public function updated($id) {
        $Post_con = Post_con::where('post_con_id', $id);
        $Post_con->update(['updated' => time()]);
        return back();
    }
}
