<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plans=Plan::get();
        return view('admin.cp.plan.plan',compact('plans'));
    }
    public function visible($plan_id)
    {
        $plans = Plan::where('plan_id',$plan_id);
        $plans->update(['shoo' => 1]);
        $plans = Plan::where('plan_id',$plan_id)->get();
        return view('admin.cp.plan.shoo',compact('plans'));
    }

    public function hidden($plan_id)
    {
        $plans = Plan::where('plan_id',$plan_id);
        $plans->update(['shoo' => null]);
        $plans = Plan::where('plan_id',$plan_id)->get();
        return view('admin.cp.plan.shoo', compact('plans'));
    }
    public function in_stock($plan_id)
    {
        $plans = Plan::where('plan_id',$plan_id);
        $plans->update(['instok' => 1]);
        $plans = Plan::where('plan_id',$plan_id)->get();
        return view('admin.cp.plan.instok',compact('plans'));
    }
    public function out_of_stock($plan_id)
    {
        $plans = Plan::where('plan_id',$plan_id);
        $plans->update(['instok' => null]);
        $plans = Plan::where('plan_id',$plan_id)->get();
        return view('admin.cp.plan.instok',compact('plans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cp.plan.addplan');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'describe' => 'required',
            'Quantity' => 'required',
            'discount' => 'required',
            'add' => 'required',
            'end' => 'required',
            'code' => 'required'
            ]);
            $plan = new plan();
       
            $plan->title = $request->title;
            $plan->describe = $request->describe;
            $plan->Quantity = $request->Quantity;
            
            $plan->discount = $request->discount;
            $plan->add = $request->add;
            $plan->end = $request->end;
            $plan->code = $request->code;
            $plan->shoo = 0;
            $plan->instok = 0;
            $plan->updated = time();
            $plan->save();
            return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Plan $plan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($plan_id)
    {
        $plans = Plan::where('plan_id',$plan_id)->orderByDesc('updated_at')->get();
        return view('admin.cp.plan.editplan', compact('plans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $plan_id)
    {
        $plan = Plan::where('plan_id',$plan_id);

        $plan->update([
            'title' => $request->title,
            'describe' => $request->describe,
            'Quantity' => $request->Quantity,
            'add' => $request->add,
            'end' => $request->end,
            'discount' => $request->discount,
            'code' => $request->code
        ],

        );
        return back();
    }
    public function update_image(Request $request, string $plan_id)
    {
        $request->validate([
            'imges' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);
        $imge=$request->file('imges')->getClientOriginalName();
        $imageName = time().'-'.$imge;
        $imgeee=$request->file('imges')->storeAs('plans',$imageName,'img');

        $plans = Plan::where('plan_id',$plan_id)->get();
        foreach ($plans as $key => $plan) {$imgename=$plan->img;}
        $imgeeedt='imgs/posts/'.$imgename;
        if (File::exists($imgeeedt)) {
            File::delete($imgeeedt);
        } else {
        }
        $plan = Plan::where('plan_id',$plan_id);
        $plan->update([
            'img' => $imageName
        ]);
        return back();
    }
    public function touch($plan_id)
    {
        $plan = Plan::where('plan_id',$plan_id);
        $plan->update(['updated' => time()]);
        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($plan_id)
    {
       Plan::where('plan_id',$plan_id)->delete();
        return redirect()->back();
    }
}
