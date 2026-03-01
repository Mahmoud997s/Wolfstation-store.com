<?php

namespace App\Http\Controllers;

use App\Models\Cat;
use App\Models\Bab;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Imgpost;
use App\Models\Collection_con;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PostController extends Controller {
    public function index() {
        $cats = Cat::orderByDesc('updated_at')->get();
        $babs = Bab::orderByDesc('bab_id')->get();
        $brands = Brand::orderByDesc('updated_at')->get();
        $posts = Post::orderByDesc('updated_at')->get();

        return view('admin.cp.post.post', compact('cats', 'babs', 'brands', 'posts'));
    }
    public function create() {
        $cats = Cat::orderByDesc('updated_at')->get();
        $babs = Bab::orderByDesc('updated_at')->get();
        $brands = Brand::orderByDesc('updated_at')->get();
        return view('admin.cp.post.addpost', compact('cats', 'babs', 'brands'));
    }
    public function store(Request $request) {
        $request->validate([
            'cat_id' => 'required',
            'title' => 'required',
            'describe' => 'required',
            'kyword' => 'required',
            'name' => 'required',
            'url' => 'required',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4048',
            'imgdes' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4048',
        ]);
        
        $post = new Post();
        $post->cat_id = $request->cat_id;
        $post->bab_id = $request->bab_id;
        $post->brand_id = $request->brand_id;
        $post->title = $request->title;
        $post->nashr = $request->nashr;
        $post->describe = $request->describe;
        $post->kyword = $request->kyword;
        $post->name = $request->name;
        $post->text = $request->text;
        $post->url = $request->url;
        $post->iframe = $request->iframe;
        $post->iframe2 = $request->iframe2;
        $post->ask = $request->ask;
        $post->le = $request->le ?? 0;
        $post->old_price = $request->old_price;
        $post->is_active = 0;

        if ($request->hasFile('img')) {
            $imge = $request->file('img')->getClientOriginalName();
            $imageName = time() . '-' . $imge;
            $request->file('img')->storeAs('posts', $imageName, 'img');
            $post->img = $imageName;
        }

        if ($request->hasFile('imgdes')) {
            $imge2 = $request->file('imgdes')->getClientOriginalName();
            $imageName2 = time() . '-des-' . $imge2;
            $request->file('imgdes')->storeAs('posts', $imageName2, 'img');
            $post->imgdes = $imageName2;
        }

        $post->save();

        return redirect('admin/posts')->with('success', 'تم إضافة المنتج بنجاح');
    }
    public function show( Post  $post) {
    }
    public function edit($post) {
        $cats = Cat::get();
        // Use first() instead of get() to retrieve a single model object
        $postData = Post::where('post_id', $post)->firstOrFail();
        return view('admin.cp.post.editpost', compact('postData', 'cats'));
    }
    public function update(Request $request,  $postid) {
        $post = Post::where('post_id', $postid)->firstOrFail();

        $post->update(
            [
                'cat_id'        => $request->cat_id,
                'title'         => $request->title,
                'describe'      => $request->describe,
                'kyword'        => $request->kyword,
                'nashr'         => $request->nashr,
                'url'           => $request->url,
                'name'          => $request->name,
                'text'          => $request->text,
                'iframe'        => $request->iframe,
                'iframe2'       => $request->iframe2,
                'ask'           => $request->ask,
                'le'            => $request->le ?? $post->le,
                'old_price'     => $request->old_price,
                'sales_count'   => $request->sales_count,
            ]
        );

        if ($request->hasFile('img')) {
            $imge = $request->file('img')->getClientOriginalName();
            $imageName = time() . '-' . $imge;
            $request->file('img')->storeAs('posts', $imageName, 'img');
            $post->img = $imageName;
        }

        if ($request->hasFile('imgdes')) {
            $imge2 = $request->file('imgdes')->getClientOriginalName();
            $imageName2 = time() . '-des-' . $imge2;
            $request->file('imgdes')->storeAs('posts', $imageName2, 'img');
            $post->imgdes = $imageName2;
        }

        $post->save();

        return redirect('admin/posts')->with('success', 'تم تعديل المنتج بنجاح');
    }
    public function destroy($id) {
        Post::where('post_id', $id)->delete();
        $con = Collection_con::where('post_id', $id)->get();
        if ($con) {
            Collection_con::where('post_id', $id)->delete();
        }
        return redirect('posts');
    }
    public function ajax($id) {
        $babs = Bab::where('cat_id', $id)->get();
        $brands = brand::where('cat_id', $id)->get();
        return view('admin.cp.post.ajax', compact('babs', 'brands'));
    }

    public function filter($id) {
        $cats = Cat::orderByDesc('updated_at')->get();
        $babs = Bab::orderByDesc('updated_at')->get();
        $brands = Brand::orderByDesc('updated_at')->get();
        $posts = Post::where('cat_id', $id)->orderByDesc('updated_at')->get();
        return view('admin.cp.post.post', compact('cats', 'babs', 'brands', 'posts'));
    }

    public function img(Request $request, string $id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('imges')->storeAs('posts', $imageName, 'img');

        $posts = Post::where('post_id', $id)->get();
        foreach ($posts as $key => $post) {
            $imgename = $post->img;
        }
        $imgeeedt = 'imgs/posts/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $post = Post::where('post_id', $id);
        $post->update([
            'img' => $imageName
        ]);
        return back();
    }

    public function imgdes(Request $request, string $id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('imges')->storeAs('posts', $imageName, 'img');

        $posts = Post::where('post_id', $id)->get();
        foreach ($posts as $key => $post) {
            $imgename = $post->imgdes;
        }
        $imgeeedt = 'imgs/posts/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $post = Post::where('post_id', $id);
        $post->update([
            'imgdes' => $imageName
        ]);
        return back();
    }

    public function visible($id) {
        $posts = Post::where('post_id', $id);
        $posts->update(['is_active' => 1]);
        $posts = Post::where('post_id', $id)->get();
        return view('admin.cp.post.shoo', compact('posts'));
    }

    public function hidden($id) {
        $posts = Post::where('post_id', $id);
        $posts->update(['is_active' => 0]);
        $posts = Post::where('post_id', $id)->get();
        return view('admin.cp.post.shoo', compact('posts'));
    }
    public function instok($id) {
        $posts = Post::where('post_id', $id);
        $posts->update(['instok' => 1]);
        $posts = Post::where('post_id', $id)->get();
        return view('admin.cp.post.instok', compact('posts'));
    }
    public function noinstok($id) {
        $posts = Post::where('post_id', $id);
        $posts->update(['instok' => null]);
        $posts = Post::where('post_id', $id)->get();
        return view('admin.cp.post.instok', compact('posts'));
    }

    public function updated($id) {
        $post = Post::where('post_id', $id);
        $post->touch(); // Use touch() for manual update
        return back();
    }

    public function best_seller($id) {
        $posts = Post::where('post_id', $id);
        $posts->update(['is_best_seller' => 1]);
        $posts = Post::where('post_id', $id)->get();
        return view('admin.cp.post.best_seller', compact('posts'));
    }

    public function no_best_seller($id) {
        $posts = Post::where('post_id', $id);
        $posts->update(['is_best_seller' => 0]);
        $posts = Post::where('post_id', $id)->get();
        return view('admin.cp.post.best_seller', compact('posts'));
    }
}
