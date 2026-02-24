<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Select;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    public function index()
    {
        $options = Option::orderByDesc('updated_at')->get();
        $selects = Select::orderByDesc('updated_at')->get();

        return view('admin.cp.option.option', compact('options','selects'));
    }
    public function create()
    {
     $selects = Select::orderByDesc('updated_at')->get();
     return view('admin.cp.option.addoption', compact('selects'));
    }
    public function store(Request $request)
    {
    $request->validate([
    'select_id' => 'required',
    'name' => 'required',
    ]);
    $option = new option();
    $option->select_id = $request->select_id;
    $option->name = $request->name;
    $option->save();
    if($option==true){return redirect()->back();
    }
    }
    public function show($select_id)
    {
    $options = Option::where('select_id',$select_id)->orderByDesc('updated_at')->get();
    $selects=Select::get();

    return view('admin.cp.post.option.show', compact('options','selects'));
    }
    public function edit($option)
    {
    $options = Option::where('option_id',$option)->orderByDesc('updated_at')->get();
    $selects = Select::orderByDesc('updated_at')->get();
    return view('admin.cp.option.editoption', compact('options','selects'));
    }
    public function update(Request $request,$option)
    {
       $option = Option::where('option_id',$option);
       $option->update([
            'select_id' => $request->select_id,
            'name' => $request->name,
          
        ]

        );
        if($option==true){return redirect()->back();}
    }
    public function destroy($option)
    {
        Option::where('option_id',$option)->delete();
        return back();
    }
    public function visible($id)
    {
        $option = Option::where('option_id',$id);
        $option->update(['shoo' => 1]);
        $options = Option::where('option_id',$id)->get();
        return view('admin.cp.post.option.shoo', compact('options'));
    }
    public function hidden($id)
    {
        $option = Option::where('option_id',$id);
        $option->update(['shoo' => null]);
        $options = Option::where('option_id',$id)->get();
        return view('admin.cp.option.shoo', compact('options'));

    }
    public function in_stock($id)
    {
        $option = Option::where('option_id',$id);
        $option->update(['instok' => 1]);
        $options = Option::where('option_id',$id)->get();
        return view('admin.cp.option.instok',compact('options'));

    }
    public function out_of_stock($id)
    {
        $option = Option::where('option_id',$id);
        $option->update(['instok' => null]);
        $options = Option::where('option_id',$id)->get();
        return view('admin.cp.option.instok',compact('options'));

    }

    public function touch($id)
    {
        $option = Option::where('option_id',$id);
        $option->update(['updated' => time()]);
        return back();
    }

        public function ajax($id)
    {
        $selects = Select::where('select_id',$id)->get();
      return view('admin.cp.option.ajax' , compact('selects'));
    }
}
