<?php

namespace App\Http\Controllers;

use App\Models\Select;
use App\Models\Post_con;
use Illuminate\Http\Request;

class SelectController extends Controller
{
    public function index()
    {
        $selects = Select::orderByDesc('updated_at')->get();
        $post_cons = Post_con::orderByDesc('updated_at')->get();

        return view('admin.cp.select.select', compact('selects','post_cons'));
    }
    public function create()
    {
     $post_cons = Post_con::orderByDesc('updated_at')->get();
     return view('admin.cp.select.addselect', compact('post_cons'));
    }
    public function store(Request $request)
    {
    $request->validate([
    'post_con_id' => 'required',
    'name' => 'required',
    ]);
    $select = new select();
    $select->post_con_id = $request->post_con_id;
    $select->name = $request->name;
    $select->save();
    if($select==true){return redirect()->back();
    }
    }
    public function show($post_con_id)
    {
    $selects = Select::where('post_con_id',$post_con_id)->orderByDesc('updated_at')->get();
    $post_cons=Post_con::get();

    return view('admin.cp.post.select.show', compact('selects','post_cons'));
    }
    public function edit($select)
    {
    $selects = Select::where('select_id',$select)->orderByDesc('updated_at')->get();
    $post_cons = Post_con::orderByDesc('updated_at')->get();
    return view('admin.cp.select.editselect', compact('selects','post_cons'));
    }
    public function update(Request $request,$select)
    {
       $select = Select::where('select_id',$select);
       $select->update([
            'post_con_id' => $request->post_con_id,
            'name' => $request->name,
          
        ]

        );
        if($select==true){return redirect()->back();}
    }
    public function destroy($select)
    {
        Select::where('select_id',$select)->delete();
        return back();
    }
    public function visible($id)
    {
        $select = Select::where('select_id',$id);
        $select->update(['shoo' => 1]);
        $selects = Select::where('select_id',$id)->get();
        return view('admin.cp.post.select.shoo', compact('selects'));
    }
    public function hidden($id)
    {
        $select = Select::where('select_id',$id);
        $select->update(['shoo' => null]);
        $selects = Select::where('select_id',$id)->get();
        return view('admin.cp.select.shoo', compact('selects'));

    }
    public function in_stock($id)
    {
        $select = Select::where('select_id',$id);
        $select->update(['instok' => 1]);
        $selects = Select::where('select_id',$id)->get();
        return view('admin.cp.select.instok',compact('selects'));

    }
    public function out_of_stock($id)
    {
        $select = Select::where('select_id',$id);
        $select->update(['instok' => null]);
        $selects = Select::where('select_id',$id)->get();
        return view('admin.cp.select.instok',compact('selects'));

    }

    public function touch($id)
    {
        $select = Select::where('select_id',$id);
        $select->update(['updated' => time()]);
        return back();
    }

        public function ajax($id)
    {
        $post_cons = Post_con::where('post_con_id',$id)->get();
      return view('admin.cp.select.ajax' , compact('post_cons'));
    }
}
