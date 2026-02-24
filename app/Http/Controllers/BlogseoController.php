<?php

namespace App\Http\Controllers;

use App\Models\Blogseo;
use App\Models\Cat;
use App\Models\Bab;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Offar;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Currency;
use App\Models\Home;
use App\Models\Like;
use App\Models\Language;

use App\Models\User;
use App\Models\Coment;
use App\Models\Collection;
use App\Models\Collection_con;
use Illuminate\Support\Facades\File;

class BlogseoController extends Controller
{
    public function index()
    {
        $blogseos = Blogseo::orderByDesc('updated_at')->get();
        return view('admin.cp.blogseo.blogseo', compact('blogseos'));
    }
    public function singleblog($id)
    {
        $blogseos = Blogseo::where('blogseo_id', $id)->get();
        $allblogseos = Blogseo::get();
        $langauges = Language::where('id', 1)->orderByDesc('id')->get();
        $currencys = Currency::where('currencie_id', 1)->orderByDesc('currencie_id')->get();
        $homes = Home::where('language_id', 1)->orderByDesc('updated_at')->get();
        $home_id = Home::where('language_id', 1)->first();
        $all_langauges = Language::orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
        $all_cats = Cat::orderByDesc('updated_at')->get();

        // $babs = Bab::where('instok',1)->where('user_id',$user_id)->orderByDesc('updated_at')->get();
        $carts = Cart::where('user_id', session('user_id'))->get();

        $favs = Like::where('user_id', session('user_id'))->get();

        $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
        $users = User::get();
        $user_id = User::where('user_id', session('user_id'))->first();

        $coments = Coment::where('shoo', 1)->get();
        $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
        $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
        $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
        return view('home.En.singleblog', compact('blogseos', 'langauges', 'currencys', 'homes', 'home_id', 'all_langauges', 'all_currencys', 'all_cats', 'carts', 'favs', 'all_brands', 'users', 'user_id', 'coments', 'all_offars', 'collections', 'collection_cons', 'allblogseos'));
    }
    public function Bloghome()
    {
        $blogseos = Blogseo::orderByDesc('updated_at')->get();
        $langauges = Language::where('id', 1)->orderByDesc('id')->get();
        $currencys = Currency::where('currencie_id', 1)->orderByDesc('currencie_id')->get();
        $homes = Home::where('language_id', 1)->orderByDesc('updated_at')->get();
        $home_id = Home::where('language_id', 1)->first();
        $all_langauges = Language::orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('is_active')->get();
        $all_cats = Cat::orderByDesc('updated_at')->get();

        // $babs = Bab::where('instok',1)->where('user_id',$user_id)->orderByDesc('updated_at')->get();
        $carts = Cart::where('user_id', session('user_id'))->get();

        $favs = Like::where('user_id', session('user_id'))->get();

        $all_brands = Brand::where('instok', 1)->orderByDesc('updated_at')->get();
        $users = User::get();
        $user_id = User::where('user_id', session('user_id'))->first();

        $coments = Coment::where('shoo', 1)->get();
        $all_offars = Offar::where('instok', 1)->orderByDesc('updated_at')->get();
        $collections = Collection::where('is_active', 1)->orderByDesc('is_active')->get();
        $collection_cons = Collection_con::where('instok', 1)->orderByDesc('updated_at')->get();
        return view('home.En.blog', compact('blogseos', 'langauges', 'currencys', 'homes', 'home_id', 'all_langauges', 'all_currencys', 'all_cats', 'carts', 'favs', 'all_brands', 'users', 'user_id', 'coments', 'all_offars', 'collections', 'collection_cons'));
    }
    public function create()
    {
        $cats = Cat::orderByDesc('updated_at')->get();
        $babs = Bab::orderByDesc('updated_at')->get();
        $brands = Brand::orderByDesc('updated_at')->get();
        return view('admin.cp.blogseo.addblogseo', compact('cats', 'babs', 'brands'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'tayeb' => 'required',
            'link' => 'required',
            'title' => 'required',
            'describe' => 'required',
            'kyword' => 'required',
            'name' => 'required',
            'url' => 'required'
        ]);
        $blogseo = new Blogseo();
        $blogseo->tayeb = $request->tayeb;
        $blogseo->link = $request->link;
        $blogseo->title = $request->title;
        $blogseo->describe = $request->describe;
        $blogseo->kyword = $request->kyword;
        $blogseo->name = $request->name;
        $blogseo->text = $request->text;
        $blogseo->url = $request->url;
        $blogseo->is_active = 0;
        // $blogseo->instok = 0; // Removed
        // $blogseo->updated = time(); // updated_at handles this automatically
        $blogseo->save();

        if ($blogseo == true) {
            return redirect('blogseos');
        }
    }
    public function show(Blogseo $blogseo)
    {
    }
    public function edit($blogseo)
    {
        $blogseos = Blogseo::where('blogseo_id', $blogseo)->orderByDesc('updated_at')->get();
        return view('admin.cp.blogseo.editblogseo', compact('blogseos'));
    }
    public function update(Request $request, $blogseoid)
    {
        $blogseo = Blogseo::where('blogseo_id', $blogseoid);
        $blogseo->update(
            [
                'link' => $request->link,
                'tayeb' => $request->tayeb,
                'title' => $request->title,
                'describe' => $request->describe,
                'kyword' => $request->kyword,
                'url' => $request->url,
                'name' => $request->name,
                'text' => $request->text,
            ],

        );
        return back();
    }
    public function destroy($id)
    {
        Blogseo::where('blogseo_id', $id)->delete();
        return redirect('blogseos');
    }
    public function ajax($id)
    {
        if ($id == 'cat') {
            $cats = Cat::orderByDesc('updated_at')->get();
        } elseif ($id == 'bab') {
            $cats = Bab::orderByDesc('updated_at')->get();
        } elseif ($id == 'brand') {
            $cats = brand::orderByDesc('updated_at')->get();
        } elseif ($id == 'post') {
            $cats = Post::orderByDesc('updated_at')->get();
        } elseif ($id == 'offar') {
            $cats = Offar::orderByDesc('updated_at')->get();
        }
        return view('admin.cp.blogseo.ajax', compact('cats'));
    }

    public function filter($id)
    {
        $blogseos = Blogseo::where('tayeb', 'cat')->where('link', $id)->orderByDesc('updated_at')->get();

        return view('admin.cp.blogseo.blogseo', compact('blogseos'));
    }

    public function update_image(Request $request, string $id)
    {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('imges')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('imges')->storeAs('blogseos', $imageName, 'img');

        $blogseos = Blogseo::where('blogseo_id', $id)->get();
        foreach ($blogseos as $key => $blogseo) {
            $imgename = $blogseo->img;
        }
        $imgeeedt = 'imgs/blogseos/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $blogseo = Blogseo::where('blogseo_id', $id);
        $blogseo->update([
            'img' => $imageName
        ]);
        return back();
    }

    public function visible($id)
    {
        $blogseos = Blogseo::where('blogseo_id', $id);
        $blogseos->update(['is_active' => 1]);
        $blogseos = Blogseo::where('blogseo_id', $id)->get();
        return view('admin.cp.blogseo.shoo', compact('blogseos'));
    }

    public function hidden($id)
    {
        $blogseos = Blogseo::where('blogseo_id', $id);
        $blogseos->update(['is_active' => 0]);
        $blogseos = Blogseo::where('blogseo_id', $id)->get();
        return view('admin.cp.blogseo.shoo', compact('blogseos'));
    }
    // Instok methods removed for standardization

    public function touch($id)
    {
        $blogseo = Blogseo::where('blogseo_id', $id);
        $blogseo->update(['updated_at' => now()]);
        return back();
    }
}
