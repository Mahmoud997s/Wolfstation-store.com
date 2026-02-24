<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Cat;
use App\Models\Point;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $brands = Brand::orderByDesc('updated_at')->get();
     $cats = Cat::orderByDesc('updated_at')->get();
     return view('admin.cp.brand.brand', compact('cats','brands'));
    }
    public function create()
    {
     $cats = Cat::orderByDesc('updated_at')->get();
     return view('admin.cp.brand.addbrand', compact('cats'));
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
        $brand = new Brand();
        $brand->cat_id = $request->cat_id;
        $brand->title = $request->title;
        $brand->describe = $request->describe;
        $brand->kyword = $request->kyword;
        $brand->name = $request->name;
        $brand->text = $request->text;
        $brand->url = $request->url;
        $brand->shoo = 0;
        $brand->instok = 0;
        $brand->updated = time();
        $brand->save();

       if($brand==true){return redirect('brands');}
    }
    public function show(brand $brand)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $brand)
    {
        $brands = Brand::where('brand_id',$brand)->orderByDesc('updated_at')->get();
        return view('admin.cp.brand.editbrand', compact('brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $brandid)
    {
        $brand = Brand::where('brand_id',$brandid);
        $brand->update([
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Brand::where('brand_id',$id)->delete();
        return redirect('brands');
    }
    public function filter($id)
    {
        $brands = Brand::where('cat_id',$id)->orderByDesc('updated_at')->get();
        $cats = Cat::orderByDesc('updated_at')->get();
        return view('admin.cp.brand.brand', compact('cats','brands'));
    }

    public function update_image(Request $request, string $id)
    {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge=$request->file('imges')->getClientOriginalName();
        $imageName = time().'-'.$imge;
        $imgeee=$request->file('imges')->storeAs('brands',$imageName,'img');

        $brands = Brand::where('brand_id',$id)->get();
        foreach ($brands as $key => $brand) {$imgename=$brand->img;}
        $imgeeedt='imgs/brands/'.$imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $brand = Brand::where('brand_id',$id);
        $brand->update([
            'img' => $imageName
        ]);
        return back();
    }

    public function visible($id)
    {
        $brands = Brand::where('brand_id',$id);
        $brands->update(['is_active' => 1]);
        $brands = Brand::where('brand_id',$id)->get();
        return view('admin.cp.brand.shoo',compact('brands'));
    }
    public function hidden($id)
    {
        $brands = Brand::where('brand_id',$id);
        $brands->update(['is_active' => 0]);
        $brands = Brand::where('brand_id',$id)->get();
        return view('admin.cp.brand.shoo',compact('brands'));
    }

    // Instok methods removed as per standardization logic audit
    public function touch($id)
    {
        $brands = Brand::where('brand_id',$id);
        $brands->update(['updated_at' => now()]);
        return back();
    }
}
