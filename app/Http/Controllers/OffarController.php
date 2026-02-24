<?php

namespace App\Http\Controllers;

use App\Models\Cat;
use App\Models\Bab;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Offar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class OffarController extends Controller
{
    public function index()
    {
     $offars = Offar::orderByDesc('updated_at')->get();
        $cats =  Cat::orderByDesc('updated_at')->get();
        $babs =  Bab::orderByDesc('updated_at')->get();
        $brands = Brand::orderByDesc('updated_at')->get();
        return view('admin.cp.offar.offar', compact('offars','cats' , 'babs' , 'brands'));
    }
    public function create()
    {
     $cats = Cat::orderByDesc('updated_at')->get();
     $babs = Bab::orderByDesc('updated_at')->get();
     $brands = Brand::orderByDesc('updated_at')->get();
     return view('admin.cp.offar.addoffar', compact('cats','babs','brands'));
    }
    public function store(Request $request)
    {
    $request->validate([
    'cat_id' => 'required',
    'title' => 'required',
    'describe' => 'required',
    'kyword' => 'required',
    'name' => 'required',
    'url' => 'required'
    ]);
    $offar = new Offar();
    $offar->cat_id = $request->cat_id;
    $offar->bab_id = $request->bab_id;
    $offar->brand_id = $request->brand_id;
    $offar->title = $request->title;
    $offar->describe = $request->describe;
    $offar->kyword = $request->kyword;
    $offar->name = $request->name;
    $offar->text = $request->text;
    $offar->url = $request->url;
    $offar->is_active = 0;
    // $offar->instok = 0; // Removed
    // $offar->updated = time(); // updated_at handles this automatically if timestamps=true
    $offar->save();

    if($offar==true){return redirect('offars'); }
    }
    public function show(Offar $offar)
    {
    }
    public function edit($offar)
    {
        $offars = Offar::where('offar_id',$offar)->orderByDesc('updated_at')->get();
        $cats =  Cat::orderByDesc('updated_at')->get();
        $babs =  Bab::orderByDesc('updated_at')->get();
        $brands = Brand::orderByDesc('updated_at')->get();
        return view('admin.cp.offar.editoffar', compact('offars','cats' , 'babs' , 'brands'));
    }
    public function update(Request $request,  $offarid)
    {
        $offar = Offar::where('offar_id',$offarid);
        $offar->update([
            'cat_id'        =>$request->cat_id,
            'bab_id'        =>$request->bab_id,
            'brand_id'        =>$request->brand_id,
            'title'         => $request->title,
            'describe'      => $request->describe,
            'kyword'        => $request->kyword,
            'url'           =>$request->url,
            'name'          =>$request->name,
            'text'          =>$request->text,
        ],

        );
        return back();
    }
    public function destroy($id)
    {
        Offar::where('offar_id',$id)->delete();
        return redirect('offars');
    }

    public function ajax($id)
    {
        $babs = Bab::where('cat_id',$id)->get();
        $brands = brand::where('cat_id',$id)->get();
        return view('admin.cp.offar.ajax', compact('babs','brands'));
    }

    public function filter($id)
    {
        $offars = Offar::where('cat_id',$id)->orderByDesc('updated_at')->get();
        $cats =  Cat::orderByDesc('updated_at')->get();
        $babs =  Bab::orderByDesc('updated_at')->get();
        $brands = Brand::orderByDesc('updated_at')->get();
        return view('admin.cp.offar.offar', compact('offars','cats' , 'babs' , 'brands'));
    }

    public function update_image(Request $request, string $id)
    {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge=$request->file('imges')->getClientOriginalName();
        $imageName = time().'-'.$imge;
        $imgeee=$request->file('imges')->storeAs('offars',$imageName,'img');

        $offars = Offar::where('offar_id',$id)->get();
        foreach ($offars as $key => $offar) {$imgename=$offar->img;}
        $imgeeedt='imgs/offars/'.$imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $offar = Offar::where('offar_id',$id);
        $offar->update([
            'img' => $imageName
        ]);
        return back();
    }

    public function visible($id)
    {
        $offars = Offar::where('offar_id',$id);
        $offars->update(['is_active' => 1]);
        $offars = Offar::where('offar_id',$id)->get();
        return view('admin.cp.offar.shoo',compact('offars'));
    }

    public function hidden($id)
    {
        $offars = Offar::where('offar_id',$id);
        $offars->update(['is_active' => 0]);
        $offars = Offar::where('offar_id',$id)->get();
        return view('admin.cp.offar.shoo', compact('offars'));
    }
    // Instok methods removed for standardization
    public function touch($id)
    {
        $offar = Offar::where('offar_id',$id);
        $offar->update(['updated_at' => now()]);
        return back();
    }
}
