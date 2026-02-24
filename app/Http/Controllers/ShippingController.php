<?php

namespace App\Http\Controllers;

use App\Models\Home;
use App\Models\Shipping;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
     $shippings = Shipping::orderByDesc('shipping_id')->get();
     return view('admin.cp.shipping.shipping', compact('shippings'));
    }
    public function create()
    {
     $homes = Home::orderByDesc('updated_at')->get();
     return view('admin.cp.shipping.addshipping', compact('homes'));
    }
    public function store(Request $request)
    {
        $request->validate([
        'home_id' => 'required',
        'mohafza' => 'required',
        'cost' => 'required',
        'le' => 'required',
        'moda' => 'required'
        ]);
        $shipping = new Shipping();
        $shipping->home_id = $request->home_id;
        $shipping->mohafza = $request->mohafza;
        $shipping->cost = $request->cost;
        $shipping->le = $request->le;
        $shipping->moda = $request->moda;
        $shipping->save();

       if($shipping==true){return redirect('shippings');}
    }
    public function show(Shipping $shipping)
    {
    }
    public function edit($shipping)
    {
        $homes = Home::orderByDesc('updated_at')->get();
        $shippings = Shipping::where('shipping_id',$shipping)->get();
        return view('admin.cp.shipping.editshiping', compact('shippings','homes'));
    }
    public function update(Request $request, $shippingid)
    {
        $shipping = Shipping::where('shipping_id',$shippingid);
        $shipping->update([
            'mohafza'         => $request->mohafza,
            'cost'      => $request->cost,
            'le'        => $request->le,
            'moda'           =>$request->moda,

        ],

        );
        return back();
    }
    public function destroy($id)
    {
        Shipping::where('shipping_id',$id)->delete();
        return redirect('shippings');
    }

    public function visible($id)
    {
        $shippings = Shipping::where('shipping_id',$id);
        $shippings->update(['shoo' => 1]);
        $shippings = Shipping::where('shipping_id',$id)->get();
        return view('admin.cp.shipping.shoo',compact('shippings'));
    }

    public function hidden($id)
    {
        $shippings = Shipping::where('shipping_id',$id);
        $shippings->update(['shoo' => null]);
        $shippings = Shipping::where('shipping_id',$id)->get();
        return view('admin.cp.shipping.shoo', compact('shippings'));
    }
    public function in_stock($id)
    {
        $shippings = Shipping::where('shipping_id',$id);
        $shippings->update(['instok' => 1]);
        $shippings = Shipping::where('shipping_id',$id)->get();
        return view('admin.cp.shipping.instok',compact('shippings'));
    }
    public function out_of_stock($id)
    {
        $shippings = Shipping::where('shipping_id',$id);
        $shippings->update(['instok' => null]);
        $shippings = Shipping::where('shipping_id',$id)->get();
        return view('admin.cp.shipping.instok',compact('shippings'));
    }
    public function touch($id)
    {
        $shipping = Shipping::where('shipping_id',$id);
        $shipping->update(['updated' => time()]);
        return back();
    }
}
