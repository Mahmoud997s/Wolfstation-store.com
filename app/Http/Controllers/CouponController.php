<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::orderByDesc('coupon_id')->get();
        return view('admin.cp.coupon.coupon', compact('coupons'));
    }
    public function create()
    {
        return view('admin.cp.coupon.addcoupon');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            'cost' => 'required',
            'had' => 'required',
            'add' => 'required',
            'end' => 'required',
            'type' => 'required|in:percentage,fixed'
        ]);
        $coupon = new Coupon();
        $coupon->name = $request->name;
        $coupon->code = $request->code;
        $coupon->cost = $request->cost;
        $coupon->had = $request->had;
        $coupon->group = $request->group;
        $coupon->add = $request->add;
        $coupon->end = $request->end;
        $coupon->type = $request->type;
        $coupon->save();

        if ($coupon == true) {
            return redirect('coupons');
        }
    }
    public function show(coupon $coupon)
    {
    }
    public function edit($coupon)
    {
        $coupons = Coupon::where('coupon_id', $coupon)->get();
        return view('admin.cp.coupon.editcoupon', compact('coupons'));
    }
    public function update(Request $request, $couponid)
    {
        $coupon = Coupon::where('coupon_id', $couponid);
        $coupon->update(
            [
                'name' => $request->name,
                'code' => $request->code,
                'cost' => $request->cost,
                'had' => $request->had,
                'add' => $request->add,
                'end' => $request->end,
                'type' => $request->type,
            ],

        );
        return back();
    }
    public function destroy($id)
    {
        Coupon::where('coupon_id', $id)->delete();
        return redirect('coupons');
    }

    public function visible($id)
    {
        $coupons = coupon::where('coupon_id', $id);
        $coupons->update(['shoo' => 1]);
        $coupons = coupon::where('coupon_id', $id)->get();
        return view('admin.cp.coupon.shoo', compact('coupons'));
    }

    public function hidden($id)
    {
        $coupons = coupon::where('coupon_id', $id);
        $coupons->update(['shoo' => null]);
        $coupons = coupon::where('coupon_id', $id)->get();
        return view('admin.cp.coupon.shoo', compact('coupons'));
    }
    public function in_stock($id)
    {
        $coupons = coupon::where('coupon_id', $id);
        $coupons->update(['instok' => 1]);
        $coupons = coupon::where('coupon_id', $id)->get();
        return view('admin.cp.coupon.instok', compact('coupons'));
    }
    public function out_of_stock($id)
    {
        $coupons = coupon::where('coupon_id', $id);
        $coupons->update(['instok' => null]);
        $coupons = coupon::where('coupon_id', $id)->get();
        return view('admin.cp.coupon.instok', compact('coupons'));
    }
    public function touch($id)
    {
        $coupon = Coupon::where('coupon_id', $id);
        $coupon->update(['updated' => time()]);
        return back();
    }
}
