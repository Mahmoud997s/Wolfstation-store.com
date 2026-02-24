<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\Models\Home;
use App\Models\Cat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class CatController extends Controller {
    public function index() {
        $cats = Cat::orderByDesc('updated_at')->get();
        return view('admin.cp.cat.cat', compact('cats'));
    }
    public function create() {
        $homes = Home::orderByDesc('updated_at')->get();
        return view('admin.cp.cat.addcat', compact('homes'));
    }
    public function store(Request $request) {
        $request->validate([
            'home_id' => 'required',
            'title' => 'required',
            'describe' => 'required',
            'kyword' => 'required',
            'name' => 'required',
            'url' => 'required'
        ]);
        $cat = new cat();
        $cat->home_id = $request->home_id;
        $cat->title = $request->title;
        $cat->describe = $request->describe;
        $cat->kyword = $request->kyword;
        $cat->name = $request->name;
        $cat->text = $request->text;
        $cat->url = $request->url;
        $cat->shoo = 0;
        $cat->instok = 0;
        // $cat->updated = time(); // Using updated_at instead
        $cat->save();

        if ($cat == true) {
            return redirect('cats');
        }
    }

    public function edit($cat) {
        $homes = Home::orderByDesc('updated_at')->get();
        $cats = Cat::where('cat_id', $cat)->orderByDesc('updated_at')->get();
        return view('admin.cp.cat.editcat', compact('cats', 'homes'));
    }
    public function update(Request $request,  $catid) {
        $cat = Cat::where('cat_id', $catid);
        $cat->update(
            [
                'title'         => $request->title,
                'describe'      => $request->describe,
                'kyword'        => $request->kyword,
                'url'           => $request->url,
                'name'          => $request->name,
                'text'          => $request->text,
            ],

        );
        return back();
    }
    public function destroy($id) {
        Cat::where('cat_id', $id)->delete();
        return redirect('cats');
    }

    public function filter($id) {
        $cats = Cat::where('home_id', $id)->orderByDesc('updated_at')->get();
        return view('admin.cp.cat.cat', compact('cats'));
    }

    public function update_image(Request $request, string $id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('imges')->storeAs('cats', $imageName, 'img');

        $cats = Cat::where('cat_id', $id)->get();
        foreach ($cats as $key => $cat) {
            $imgename = $cat->img;
        }
        $imgeeedt = 'imgs/cats/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $cat = Cat::where('cat_id', $id);
        $cat->update([
            'img' => $imageName
        ]);
        return back();
    }

    public function visible($id) {
        $cats = Cat::where('cat_id', $id);
        $cats->update(['is_active' => 1]);
        $cats = Cat::where('cat_id', $id)->get();
        // Return view or JSON? Legacy returned a 'shoo' view partial.
        // We will assume the view logic is similar to Language/Currency.
        // We need to check if 'admin.cp.cat.shoo' exists or if we should return HTML string.
        return view('admin.cp.cat.shoo', compact('cats'));
    }
    public function hidden($id) {
        $cats = Cat::where('cat_id', $id);
        $cats->update(['is_active' => 0]);
        $cats = Cat::where('cat_id', $id)->get();
        return view('admin.cp.cat.shoo', compact('cats'));
    }

    // instok methods REMOVED as they are not supported by DB schema

    public function touch($id) {
        $cat = Cat::where('cat_id', $id);
        $cat->update(['updated_at' => now()]);
        return back();
    }
}
