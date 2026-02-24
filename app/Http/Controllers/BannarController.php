<?php

namespace App\Http\Controllers;
use App\Models\Cat;
use App\Models\Bab;
use App\Models\Brand;
use App\Models\Post;
use App\Models\Collection_con;
use App\Models\Bannar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;


class BannarController extends Controller
{
    public function index()
    {
     $cats = Cat::orderByDesc('updated_at')->get();
     $babs = Bab::orderByDesc('updated_at')->get();
     $brands = Brand::orderByDesc('updated_at')->get();
     $Bannars = Bannar::orderByDesc('updated_at')->get();
     return view('admin.cp.Bannar.Bannar', compact('cats','babs','brands','Bannars'));
    }
    public function create()
    {
     $cats = Cat::orderByDesc('updated_at')->get();
     $babs = Bab::orderByDesc('updated_at')->get();
     $brands = Brand::orderByDesc('updated_at')->get();
     return view('admin.cp.Bannar.addBannar', compact('cats','babs','brands'));
    }
    public function store(Request $request)
    {
    $request->validate([
    'link' => 'required',
    'describe' => 'required',
  
    ]);
    $Bannar = new Bannar();
    $Bannar->link = $request->link;
    $Bannar->describe = $request->describe;
    $Bannar->updated = time();

    $Bannar->is_active = 0;
    // $Bannar->instok = 0; // Removed
    $Bannar->save();

    if($Bannar==true){return redirect('Bannars'); }
    }
    public function show(Bannar $Bannar)
    {
    }
    public function edit($Bannar_id)
    {
        $cats = Cat::get();
        $Bannars = Bannar::where('Bannar_id',$Bannar_id)->orderByDesc('updated_at')->get();
        return view('admin.cp.Bannar.editBannar', compact('Bannars','cats'));
    }
    public function update(Request $request,  $Bannar_id)
    {
        $Bannar = Bannar::where('Bannar_id',$Bannar_id);

        $Bannar->update([
            'link'         => $request->link,
            'describe'      => $request->describe,
    
        ]

        );
        return back();
    }
    public function destroy($id)
    {
        Bannar::where('Bannar_id',$id)->delete();
        return redirect('Bannars');
    }
    public function ajax($id)
    {
    $babs = Bab::where('cat_id',$id)->get();
    $brands = brand::where('cat_id',$id)->get();
      return view('admin.cp.Bannar.ajax', compact('babs','brands'));
    }

    public function filtar($id)
    {
        $cats = Cat::orderByDesc('updated_at')->get();
        $babs = Bab::orderByDesc('updated_at')->get();
        $brands = Brand::orderByDesc('updated_at')->get();
        $Bannars = Bannar::where('Bannar_id',$id)->orderByDesc('updated_at')->get();
        return view('admin.cp.Bannar.Bannar', compact('cats','babs','brands','Bannars'));
    }

    public function img(Request $request, string $id)
    {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge=$request->file('imges')->getClientOriginalName();
        $imageName = time().'-'.$imge;
        $imgeee=$request->file('imges')->storeAs('Bannars',$imageName,'img');

        $Bannars = Bannar::where('Bannar_id',$id)->get();
        foreach ($Bannars as $key => $Bannar) {$imgename=$Bannar->img;}
        $imgeeedt='imgs/Bannars/'.$imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $Bannar = Bannar::where('Bannar_id',$id);
        $Bannar->update([
            'img' => $imageName
        ]);
        return back();
    }

    public function visible($id)
    {
        $Bannars = Bannar::where('Bannar_id',$id);
        $Bannars->update(['is_active' => 1]);
        $Bannars = Bannar::where('Bannar_id',$id)->get();
        return view('admin.cp.Bannar.shoo',compact('Bannars'));
    }

    public function hidden($id)
    {
        $Bannars = Bannar::where('Bannar_id',$id);
        $Bannars->update(['is_active' => 0]);
        $Bannars = Bannar::where('Bannar_id',$id)->get();
        return view('admin.cp.Bannar.shoo', compact('Bannars'));
    }
    // Instok methods removed for standardization

    public function touch($id)
    {
        $Bannar = Bannar::where('Bannar_id',$id);
        $Bannar->update(['updated_at' => now()]);
        return back();
    }

}
