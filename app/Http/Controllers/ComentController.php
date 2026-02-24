<?php

namespace App\Http\Controllers;

use App\Models\Coment;
use App\Models\Bab;
use App\Models\Currency;
use App\Models\Language;
use App\Models\Post;
use App\Models\User;

use Illuminate\Support\Facades\File;

use Illuminate\Http\Request;

class ComentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coments = Coment::orderByDesc('coment_id')->get();
        return view('admin.cp.Coment.Coment', compact('coments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $all_langauges = Language::where('is_active', 1)->orderByDesc('id')->get();
        $all_currencys = Currency::where('is_active', 1)->orderByDesc('currencie_id')->get();

        return view('home.ar.Proudect', compact('all_langauges', 'all_currencys', 'user_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function add(Request $request, $post_id, $tayeb)
    {
        $imageName = '';
        $request->validate([
            'img' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        if ($request->img != null) {
            $imge = $request->file('img')->getClientOriginalName();
            $imageName = time() . '-' . $imge;
            $imgeee = $request->file('img')->storeAs('coments', $imageName, 'img');
        }
        $coment = new Coment();
        $coment->user_id = session('user_id');
        $coment->post_id = $post_id;
        $coment->tayeb = $tayeb;
        $coment->text = $request->text;
        $coment->rate = $request->rate;
        $coment->img = $imageName;
        $coment->save();

        return back();
    }
    public function visible($id)
    {
        $coments = Coment::where('coment_id', $id);
        $coments->update(['shoo' => 1]);
        $coments = Coment::where('coment_id', $id)->get();
        return view('admin.cp.coment.shoo', compact('coments'));
    }

    public function hidden($id)
    {
        $coments = Coment::where('coment_id', $id);
        $coments->update(['shoo' => null]);
        $coments = Coment::where('coment_id', $id)->get();
        return view('admin.cp.coment.shoo', compact('coments'));
    }
    public function in_stock($id)
    {
        $coments = Coment::where('coment_id', $id);
        $coments->update(['instok' => 1]);
        $coments = Coment::where('coment_id', $id)->get();
        return view('admin.cp.coment.instok', compact('coments'));
    }
    public function out_of_stock($id)
    {
        $coments = Coment::where('coment_id', $id);
        $coments->update(['instok' => null]);
        $coments = Coment::where('coment_id', $id)->get();
        return view('admin.cp.coment.instok', compact('coments'));
    }
    public function update_image(Request $request, string $id)
    {
        $request->validate([
            'img' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge = $request->file('img')->getClientOriginalName();
        $imageName = time() . '-' . $imge;
        $imgeee = $request->file('img')->storeAs('coments', $imageName, 'img');

        $coments = Coment::where('coment_id', $id)->get();
        foreach ($coments as $key => $coment) {
            $imgename = $coment->img;
        }
        $imgeeedt = 'imgs/coment/' . $imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $coment = Coment::where('coment_id', $id);
        $coment->update([
            'img' => $imageName
        ]);
        return back();
    }
    public function touch($id)
    {
        $coment = coment::where('coment_id', $id);
        $coment->update(['updated' => time()]);
        return back();
    }


    /**
     * Display the specified resource.
     */
    public function show(Coment $coment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coment $coment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Coment $coment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($coment_id)
    {
        Coment::where('coment_id', $coment_id)->delete();
        return redirect()->back();
    }
}
