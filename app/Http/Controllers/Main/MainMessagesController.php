<?php

namespace App\Http\Controllers;

use App\Models\Massage;
use Illuminate\Http\Request;

class MainMessagesController extends Controller {
    public function store(Request $request) {
        $massage = new Massage();
        $massage->massage = $request->massage;
        $massage->email = $request->email;
        $massage->name = $request->name;
        $massage->phone = $request->phone;
        $massage->save();
        return redirect()->back();
    }
}
