<?php

namespace App\Http\Controllers;

use App\Models\Imgpost;
use App\Models\Post;
use Illuminate\Http\Request;

class ImgpostController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        //
    }

    public function addnewimg($post_id) {
        $post = Post::where('post_id', $post_id)->first();
        $imgposts = Imgpost::get();

        return view('admin.cp.img.addimg', compact('post', 'imgposts'));
    }

    public function addImage(Request $request, $post_id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // رفع الصورة وحفظها في المسار المحدد
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;

        // حفظ الصورة في مجلد public/imgs/imgposts
        $request->file('imges')->move(imgs_path('imgposts'), $imageName);

        Imgpost::create([
            'post_id' => $post_id,
            'img' => $imageName,
        ]);

        return back()->with('success', 'تم إضافة الصورة بنجاح');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Imgpost $imgpost) {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Imgpost $imgpost) {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Imgpost $imgpost) {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Imgpost $imgpost) {
        if ($imgpost) {
            $imgpost->delete();
        }

        return back()->with('success', 'تم حذف الصورة بنجاح');
    }
}
