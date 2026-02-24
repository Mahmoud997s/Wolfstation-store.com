<?php

namespace App\Http\Controllers;

use App\Models\Cat;
use App\Models\Bab;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class collectionController extends Controller {
    public function index() {
        $collections = Collection::orderByDesc('updated_at')->get();
        return view('admin.cp.collection.collection', compact('collections'));
    }
    public function create() {
        return view('admin.cp.collection.addcollection');
    }
    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'describe' => 'required',
            'kyword' => 'required',
            'name' => 'required',
            'url' => 'required'
        ]);
        $collection = new collection();
        $collection->title = $request->title;
        $collection->describe = $request->describe;
        $collection->kyword = $request->kyword;
        $collection->name = $request->name;
        $collection->text = $request->text;
        $collection->url = $request->url;
        $collection->shoo = 0;
        $collection->instok = 0;
        // $collection->updated = time(); // Removed manual update
        $collection->save();

        if ($collection == true) {
            return redirect('collections');
        }
    }
    public function show(collection $collection) {
    }
    public function edit($collection) {
        $collections = Collection::where('collection_id', $collection)->orderByDesc('updated_at')->get();
        return view('admin.cp.collection.editcollection', compact('collections'));
    }
    public function update(Request $request,  $collectionid) {
        $collection = Collection::where('collection_id', $collectionid);
        $collection->update([
            'title'         => $request->title,
            'describe'      => $request->describe,
            'kyword'        => $request->kyword,
            'url'           => $request->url,
            'name'          => $request->name,
            'text'          => $request->text,
        ]);
        return back();
    }
    public function destroy($id) {
        Collection::where('collection_id', $id)->delete();
        return redirect('collections');
    }
    public function img(Request $request, string $id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('imges')->storeAs('collections', $imageName, 'img');

        $collections = Collection::where('collection_id', $id)->get();
        foreach ($collections as $key => $collection) {
            $imgename = $collection->img;
        }
        $imgeeedt = 'imgs/collections/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $collection = Collection::where('collection_id', $id);
        $collection->update([
            'img' => $imageName
        ]);
        return back();
    }
}
