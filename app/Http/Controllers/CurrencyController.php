<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index()
    {
     $currencys = Currency::orderByDesc('updated_at')->get();
     return view('admin.cp.currency.currency', compact('currencys'));
    }
    public function create()
    {
     return view('admin.cp.currency.addcurrency');
    }
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required',
        'cost' => 'required',
        'logo' => 'required'
        ]);
        $currency = new currency();
        $currency->name = $request->name;
        $currency->cost = $request->cost;
        $currency->logo = $request->logo;
        $currency->save();

       if($currency==true){return redirect('currencys');}
    }
    public function show(currency $currency)
    {
    }
    public function edit($currency)
    {
        $currencys = Currency::where('currencie_id',$currency)->get();
        return view('admin.cp.currency.editcurrency', compact('currencys'));
    }
    public function update(Request $request,  $currency)
    {
        $currency = Currency::where('currencie_id',$currency);
        $currency->update([

            'name'          =>$request->name,
            'cost'          =>$request->cost,
            'logo'          =>$request->logo,
        ],

        );
        return back();
    }
    public function destroy($id)
    {
        currency::where('currencie_id',$id)->delete();
        return redirect('currencys');
    }
    public function visible($id)
    {
        $currency = Currency::where('currencie_id',$id);
        $currency->update(['is_active' => 1]);
        $currencys = Currency::where('currencie_id',$id)->get();
        return view('admin.cp.currency.shoo',compact('currencys'));

    }
    public function hidden($id)
    {
    $currency = Currency::where('currencie_id',$id);
    $currency->update(['is_active' => 0]);
    $currencys = Currency::where('currencie_id',$id)->get();
    return view('admin.cp.currency.shoo', compact('currencys'));
    }

    public function touch($id)
    {
        $currency = Currency::where('currencie_id',$id);
        $currency->update(['updated_at' => now()]);
        return back();
    }

}
