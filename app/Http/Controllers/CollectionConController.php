<?php

namespace App\Http\Controllers;

use App\Models\Collection_con;
use App\Models\Collection;
use App\Models\Post;
use Illuminate\Http\Request;

class CollectionConController extends Controller
{
    public function index()
    {
    }
    public function selct($collection_id)
    {
      $posts = Post::orderByDesc('updated_at')->get();
     $collectioncons = Collection_con::where('collection_id',$collection_id)->orderByDesc('updated_at')->get();
     return view('admin.cp.collection.collectioncon.collectioncon', compact('collectioncons','posts'));
    }
    public function create()
    {

     $collections = Collection::orderByDesc('updated_at')->get();
     return view('admin.cp.collection.collectioncon.addcollectioncon',compact('collections'));
    }
    public function store(Request $request)
    {
    $request->validate([
    'collection_id' => 'required',
    'post_id' => 'required'
    ]);
    $collectioncon = new Collection_con();
    $collectioncon->collection_id = $request->collection_id;
    $collectioncon->post_id = $request->post_id;
    $collectioncon->shoo = 0;
    $collectioncon->instok = 0;
    // $collectioncon->updated = time(); // removed as unnecessary with standard timestamps
    $collectioncon->save();
        return redirect()->action([CollectionConController::class,'selct'],['id' => $request->collection_id]);

    }
    public function show(collectioncon $collectioncon)
    {
    }
    public function edit($collectioncon)
    {
        $collections = Collection::orderByDesc('updated_at')->get();
        $collectioncons = Collection_con::where('collectioncon_id',$collectioncon)->orderByDesc('updated_at')->get();
        return view('admin.cp.collection.collectioncon.editcollectioncon', compact('collections','collectioncons'));
    }
    public function update(Request $request,  $collectioncon_id)
    {
        $collectioncon = Collection_con::where('collectioncon_id',$collectioncon_id);
        $collectioncon->update([
            'collection_id'=> $request->collection_id,
            'post_id' => $request->post_id,
        ]);
        return redirect()->action([CollectionConController::class,'selct'],['id' => $request->collection_id]);
    }
    public function destroy($id)
    {
        Collection_con::where('collectioncon_id',$id)->delete();
        return back();
    }
    public function update_image(Request $request, string $id)
    {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge=$request->file('imges')->getClientOriginalName();
        $imageName = time().'-'.$imge;
        $imgeee=$request->file('imges')->storeAs('collectioncons',$imageName,'img');

        $collectioncons = Collection_con::where('collectioncon_id',$id)->get();
        foreach ($collectioncons as $key => $collectioncon) {$imgename=$collectioncon->img;}
        $imgeeedt='imgs/collectioncons/'.$imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $collectioncon = Collection_con::where('collectioncon_id',$id);
        $collectioncon->update([
            'img' => $imageName
        ]);
        return back();
    }
    public function visible($id)
    {
        $collectioncons = Collection_con::where('collectioncon_id',$id);
        $collectioncons->update(['shoo' => 1]);
        $collectioncons = Collection_con::where('collectioncon_id',$id)->get();
        return view('admin.cp.collection.collectioncon.shoo',compact('collectioncons'));
    }
    public function hidden($id)
    {
        $collectioncons = Collection_con::where('collectioncon_id',$id);
        $collectioncons->update(['shoo' => null]);
        $collectioncons = Collection_con::where('collectioncon_id',$id)->get();
        return view('admin.cp.collection.collectioncon.shoo', compact('collectioncons'));
    }
    public function in_stock($id)
    {
        $collectioncons = Collection_con::where('collectioncon_id',$id);
        $collectioncons->update(['instok' => 1]);
        $collectioncons = Collection_con::where('collectioncon_id',$id)->get();
        return view('admin.cp.collection.collectioncon.instok',compact('collectioncons'));
    }
    public function out_of_stock($id)
    {
        $collectioncons = Collection_con::where('collectioncon_id',$id);
        $collectioncons->update(['instok' => null]);
        $collectioncons = Collection_con::where('collectioncon_id',$id)->get();
        return view('admin.cp.collection.collectioncon.instok',compact('collectioncons'));
    }
    public function touch($id)
    {
        $collectioncon = Collection_con::where('collectioncon_id',$id);
        $collectioncon->touch(); // Use touch() to update updated_at timestamp
        return back();
    }
}
