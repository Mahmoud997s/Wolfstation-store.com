<?php

namespace App\Http\Controllers;

use App\Models\Post_con_in;
use App\Models\Post_con;
use Illuminate\Http\Request;

class PostConInController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function addpost($post_con_id)
    {
        $post_con_in = Post_con::where('post_con_id',$post_con_id)->get();

        return view('admin.cp.post.postconin.addpostconin', compact('post_con_in'));


    }
    public function showpost($post_con_id)
    {
        $postconins = Post_con_in::where('post_con_id',$post_con_id)->get();
        $postcon = Post_con::where('post_con_id',$post_con_id)->get();
        $postcons = Post_con::get();
        return view('admin.cp.post.postconin.postconin', compact('postconins','postcons','postcon'));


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
    public function addpostconin(Request $request,$post_con_id)
    {
        $Post_con_in = new Post_con_in();
        $Post_con_in->post_con_id = $post_con_id;
        $Post_con_in->input = $request->input;
        $Post_con_in->placeholder = $request->placeholder;
        $Post_con_in->value = $request->value;
         if($request->input=='select'){
        $Post_con_in->selectoption = $request->placeholder;

        }
        $Post_con_in->save();
       
        return redirect()->back();

    }

    /**
     * Display the specified resource.
     */
    public function show( $post_con_in_id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post_con_in $post_con_in)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post_con_in $post_con_in)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($post_con_in_id)
    {
        Post_con_in::where('post_con_in_id',$post_con_in_id)->delete();
        return back();
    }
}
