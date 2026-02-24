<?php

namespace App\Http\Controllers;

use App\Models\Point;
use Illuminate\Http\Request;

class PointController extends Controller
{    public function index()
    {
    $points = Point::orderByDesc('point_id')->get();
     return view('admin.cp.point.point', compact('points'));
    }
    public function create()
    {
     return view('admin.cp.point.addpoint');
    }
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required',
        'point' => 'required',
        'rased' => 'required'
        ]);
        $point = new Point();
        $point->name = $request->name;
        $point->point = $request->point;
        $point->rased = $request->rased;
        $point->save();

       if($point==true){return redirect('points');}    }
    public function show(point $point)
    {
    }
    public function edit( $point)
    {
        $points = Point::where('point_id',$point)->get();
        return view('admin.cp.point.editpoint', compact('points'));
    }
    public function update(Request $request,  $pointid)
    {
        $point = Point::where('point_id',$pointid);
        $point->update([
            'name'         => $request->name,
            'point'      => $request->point,
            'rased'        => $request->rased,

        ],

        );
        return back();
    }
    public function destroy($id)
    {
        Point::where('point_id',$id)->delete();
        return redirect('points');
    }

    public function visible($id)
    {
        $points = point::where('point_id',$id);
        $points->update(['shoo' => 1]);
        $points = point::where('point_id',$id)->get();
        return view('admin.cp.point.shoo',compact('points'));
    }

    public function hidden($id)
    {
        $points = point::where('point_id',$id);
        $points->update(['shoo' => null]);
        $points = point::where('point_id',$id)->get();
        return view('admin.cp.point.shoo', compact('points'));
    }
    public function in_stock($id)
    {
        $points = point::where('point_id',$id);
        $points->update(['instok' => 1]);
        $points = point::where('point_id',$id)->get();
        return view('admin.cp.point.instok',compact('points'));
    }
    public function out_of_stock($id)
    {
        $points = point::where('point_id',$id);
        $points->update(['instok' => null]);
        $points = point::where('point_id',$id)->get();
        return view('admin.cp.point.instok',compact('points'));
    }
    public function touch($id)
    {
        $point = Point::where('point_id',$id);
        $point->update(['updated' => time()]);
        return back();
    }
}
