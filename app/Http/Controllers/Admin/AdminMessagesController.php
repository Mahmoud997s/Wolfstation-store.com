<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Massage;

class AdminMessagesController extends Controller {
    public function index() {
        $messages = Massage::latest()->get();
        $total_messages = $messages->count();
        $unread_messages = $messages->where('is_show', 0)->count();
        $readed_messages = $messages->where('is_show', 1)->count();
        return view('admin.cp.massage.massage', compact('messages', 'total_messages', 'unread_messages'));
    }
    public function getMessagesCount() {
        $count = Massage::where('is_show', 0)->count();
        return response()->json(['count' => $count]);
    }
    public function update($id) {
        $massage = Massage::find($id);
        $massage->is_show = 1;
        $massage->save();
        return redirect()->back();
    }
}
