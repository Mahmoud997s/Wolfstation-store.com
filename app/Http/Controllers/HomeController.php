<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Home;
use App\Models\Language;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller {
    public function index() {
        $homes = Home::orderByDesc('updated_at')->get();
        $languages = Language::orderByDesc('id')->get();
        return view('admin.cp.home.home', compact('homes', 'languages'));
    }
    public function create() {
        $languages = Language::orderByDesc('id')->get();
        return view('admin.cp.home.addhome', compact('languages'));
    }
    public function store(Request $request) {
        $request->validate([
            'language_id' => 'required'
        ]);
        $home = new home();
        $home->language_id = $request->language_id;
        $home->title = $request->title;
        $home->describe = $request->describe;
        $home->kyword = $request->kyword;
        $home->phone = $request->phone;
        $home->email = $request->email;
        $home->adress = $request->adress;
        $home->facebook = $request->facebook;
        $home->instagram = $request->instagram;
        $home->twitter = $request->twitter;
        $home->linkedin = $request->linkedin;
        $home->pinterest = $request->pinterest;
        $home->youtube = $request->youtube;
        $home->googleplay = $request->googleplay;
        $home->updated = time();
        $home->save();

        if ($home == true) {
            return redirect('homes');
        }
    }
    public function show(Home $home) {
    }
    public function edit($home) {
        $homes = Home::where('home_id', $home)->orderByDesc('updated_at')->get();
        $languages = Language::orderByDesc('id')->get();
        return view('admin.cp.home.edithome', compact('homes', 'languages'));
    }
    public function update(Request $request,  $homeid) {
        $home = Home::where('home_id', $homeid);
        $home->update(
            [
                'language_id'   => $request->language_id,
                'title'         => $request->title,
                'describe'      => $request->describe,
                'kyword'        => $request->kyword,
                'phone'         => $request->phone,
                'email'         => $request->email,
                'adress'        => $request->adress,
                'facebook'      => $request->facebook,
                'instagram'     => $request->instagram,
                'twitter'       => $request->twitter,
                'linkedin'      => $request->linkedin,
                'pinterest'     => $request->pinterest,
                'youtube'       => $request->youtube,
                'googleplay'    => $request->googleplay,
            ],

        );
        return back();
    }
    public function destroy($id) {
        Home::where('home_id', $id)->delete();
        return redirect('homes');
    }
    public function filter($id) {
        $homes = Home::where('language_id', $id)->orderByDesc('updated_at')->get();
        $languages = Language::orderByDesc('id')->get();
        return view('admin.cp.home.home', compact('homes', 'languages'));
    }



    public function img(Request $request, string $id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('imges')->storeAs('homes', $imageName, 'img');

        $homes = Home::where('home_id', $id)->get();
        foreach ($homes as $key => $home) {
            $imgename = $home->img;
        }
        $imgeeedt = 'imgs/homes/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $home = Home::where('home_id', $id);
        $home->update([
            'img' => $imageName
        ]);
        return back();
    }
    public function shoo($id) {
        $homes = Home::where('home_id', $id);
        $homes->update(['shoo' => 1]);
        $homes = Home::where('home_id', $id)->get();
        return view('admin.cp.home.shoo', compact('homes'));
    }
    public function noshoo($id) {
        $homes = Home::where('home_id', $id);
        $homes->update(['shoo' => null]);
        $homes = Home::where('home_id', $id)->get();
        return view('admin.cp.home.shoo', compact('homes'));
    }
    public function instok($id) {
        $homes = Home::where('home_id', $id);
        $homes->update(['instok' => 1]);
        $homes = Home::where('home_id', $id)->get();
        return view('admin.cp.home.instok', compact('homes'));
    }
    public function noinstok($id) {
        $homes = Home::where('home_id', $id);
        $homes->update(['instok' => null]);
        $homes = Home::where('home_id', $id)->get();
        return view('admin.cp.home.instok', compact('homes'));
    }

    public function updated($id) {
        $home = Home::where('home_id', $id);
        $home->update(['updated' => time()]);
        return back();
    }
}
