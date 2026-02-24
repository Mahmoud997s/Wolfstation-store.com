<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\Cat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BabController extends Controller
{
    public function index()
    {
     $babs = Bab::orderByDesc('updated_at')->get();
     $cats = Cat::orderByDesc('updated_at')->get();
     return view('admin.cp.bab.bab', compact('babs' , 'cats'));
    }
    public function create()
    {
     $cats = Cat::orderByDesc('updated_at')->get();
     return view('admin.cp.bab.addbab', compact('cats'));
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
        $bab = new Bab();
        $bab->cat_id = $request->cat_id;
        $bab->title = $request->title;
        $bab->describe = $request->describe;
        $bab->kyword = $request->kyword;
        $bab->name = $request->name;
        $bab->text = $request->text;
        $bab->url = $request->url;
        $bab->shoo = 0;
        $bab->instok = 0;
        // $bab->updated = time(); // Column 'updated' does not exist in 'babs'
        $bab->save();

       if($bab==true){return redirect('babs');}
    }
    public function show(Bab $bab)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $bab)
    {
        $babs = Bab::where('bab_id',$bab)->orderByDesc('updated_at')->get();
        $cats = Cat::orderByDesc('updated_at')->get();
        return view('admin.cp.bab.editbab', compact('babs','cats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $babid)
    {
        $bab = Bab::where('bab_id',$babid);
        $bab->update([
            'cat_id'        =>$request->cat_id,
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
        Bab::where('bab_id',$id)->delete();
        return redirect('babs');
    }
    public function filter($id)
    {
        $babs = Bab::where('cat_id',$id)->orderByDesc('updated_at')->get();
        $cats = Cat::orderByDesc('updated_at')->get();
        return view('admin.cp.bab.bab', compact('babs' , 'cats'));
    }

    public function img(Request $request, string $id)
    {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge=$request->file('imges')->getClientOriginalName();
        $imageName = time().'-'.$imge;
        $imgeee=$request->file('imges')->storeAs('babs',$imageName,'img');

        $babs = Bab::where('bab_id',$id)->get();
        foreach ($babs as $key => $bab) {$imgename=$bab->img;}
        $imgeeedt='imgs/babs/'.$imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $bab = Bab::where('bab_id',$id);
        $bab->update([
            'img' => $imageName
        ]);
        return back();
    }

    public function visible($id)
    {
        $babs = Bab::where('bab_id',$id);
        $babs->update(['is_active' => 1]);
        $babs = Bab::where('bab_id',$id)->get();
        // Return view or HTML consistent with standardized verification audit
        return view('admin.cp.bab.shoo',compact('babs'));
    }
    public function hidden($id)
    {
        $babs = Bab::where('bab_id',$id);
        $babs->update(['is_active' => 0]);
        $babs = Bab::where('bab_id',$id)->get();
        return view('admin.cp.bab.shoo',compact('babs'));
    }

    // Instok methods removed as per standardization logic audit


    public function touch($id)
    {
        $babs = Bab::where('bab_id',$id);
        $babs->update(['updated_at' => now()]);
        return back();
    }
}
