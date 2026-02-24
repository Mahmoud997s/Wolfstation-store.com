<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\User;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Auth;

class PromotionController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $promotions = Promotion::get();
        $plans = Plan::get();
        $users = User::get();
        return view('admin.cp.Promotion.Promotion')->with(compact('promotions', 'plans', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        //
    }

    public function add($plan_id) {
        if (!Auth::check()) {
            return redirect('/user/login');
        }
        $user = Auth::user();
        $user_id = $user->user_id;
        $promotions = new Promotion();
        $promotions->plan_id = $plan_id;
        $promotions->user_id = $user_id;
        $promotions->shoo = 0;
        $promotions->instok = 0;
        $promotions->updated = time();
        $promotions->save();
        $plan_id = Plan::where('plan_id', $plan_id);
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Promotion $promotion) {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */


    /**
     * Update the specified resource in storage.
     */
    public function edit($promotion) {
        $promotions = Promotion::where('promotion_id', $promotion)->orderByDesc('updated_at')->get();

        return view('admin.cp.Promotion.editpromotion', compact('promotions'));
    }
    public function update(Request $request,  $promotion_id) {
        $promotions = Promotion::where('promotion_id', $promotion_id);

        $promotions->update(
            [
                'count'         => $request->count,
                'pay'        => $request->pay,
                'start'           => $request->start,
                'end'           => $request->end,
            ],


        );

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        Promotion::where('promotion_id', $id)->delete();
        return redirect()->back();
    }
    public function visible($id) {
        $promotions = Promotion::where('promotion_id', $id);
        $promotions->update(['shoo' => 1]);
        $promotions = Promotion::where('promotion_id', $id)->get();
        return view('admin.cp.Promotion.shoo', compact('promotions'));
    }

    public function hidden($id) {
        $promotions = Promotion::where('promotion_id', $id);
        $promotions->update(['shoo' => null]);
        $promotions = Promotion::where('promotion_id', $id)->get();
        return view('admin.cp.Promotion.shoo', compact('promotions'));
    }

    public function touch($id) {
        $promotion = Promotion::where('promotion_id', $id);
        $promotion->update(['updated' => time()]);
        return back();
    }
    public function active($promotion_id, $plan_id, $user_id) {
        $user = User::where('user_id', $user_id);
        $user->update([
            'plan_id' => $plan_id,
            'promotion_id' => $promotion_id
        ]);
        return back();
    }
}
