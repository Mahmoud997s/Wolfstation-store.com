<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use function Symfony\Component\String\b;

class LanguageController extends Controller {
    public function index() {
        $languages = Language::orderByDesc('id')->get();
        return view('admin.cp.language.language', compact('languages'));
    }
    public function create() {
        return view('admin.cp.language.addlanguage');
    }
    public function store(Request $request) {
        $request->validate([
            'ramz' => 'required',
            'name' => 'required',
            'name_site' => 'required'
        ]);
        $language = new Language();
        $language->ramz = $request->ramz;
        $language->name = $request->name;
        $language->name_site = $request->name_site;
        $language->save();

        if ($language == true) {
            return redirect('languages');
        }
    }
    public function show(Language $language) {
    }
    public function edit($language) {
        $languages = Language::where('id', $language)->orderByDesc('updated_at')->get();
        return view('admin.cp.language.editelanguage', compact('languages'));
    }
    public function update(Request $request, $languageid) {
        $language = Language::where('id', $languageid);
        $language->update(['ramz' => $request->ramz]);
        return back();
    }
    public function destroy($id) {
        $languages = Language::where('id', $id)->get();
        foreach ($languages as $key => $language) {
            $imgename = $language->img;
        }
        $imgeeedt = 'imgs/languages/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        Language::where('id', $id)->delete();
        return redirect('languages');
    }
    public function img(Request $request, string $id) {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('imges')->storeAs('languages', $imageName, 'img');

        $languages = Language::where('id', $id)->get();
        foreach ($languages as $key => $language) {
            $imgename = $language->img;
        }
        $imgeeedt = 'imgs/languages/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $language = Language::where('id', $id);
        $language->update([
            'img' => $imageName
        ]);
        return back();
    }

    public function shoo($id) {
        $languages = Language::where('id', $id);
        $languages->update(['shoo' => 1]);
        $languages = Language::where('id', $id)->get();
        return view('admin.cp.language.shoo', compact('languages'));
    }

    public function noshoo($id) {
        $languages = Language::where('id', $id);
        $languages->update(['shoo' => null]);
        $languages = Language::where('id', $id)->get();
        return view('admin.cp.language.shoo', compact('languages'));
    }
    public function instok($id) {
        $languages = Language::where('id', $id);
        $languages->update(['instok' => 1]);
        $languages = Language::where('id', $id)->get();
        return view('admin.cp.language.instok', compact('languages'));
    }
    public function noinstok($id) {
        $languages = Language::where('id', $id);
        $languages->update(['instok' => null]);
        $languages = Language::where('id', $id)->get();
        return view('admin.cp.language.instok', compact('languages'));
    }

    public function updated($id) {
        $language = Language::where('id', $id);
        $language->update(['updated' => time()]);
        return back();
    }
}
