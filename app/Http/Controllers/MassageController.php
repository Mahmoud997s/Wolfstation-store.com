<?php

namespace App\Http\Controllers;

use App\Models\Massage;
use Illuminate\Http\Request;

class MassageController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $massages = Massage::get();
        return view('admin.cp.massage.massage', compact('massages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        //
    }
    public function store(Request $request) {
        $massage = new Massage();
        $massage->massage = $request->massage;
        $massage->email = $request->email;
        $massage->name = $request->name;
        $massage->phone = $request->phone;
        $massage->save();
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Massage $massage) {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Massage $massage) {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Massage $massage) {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Massage $massage) {
        //
    }
}
