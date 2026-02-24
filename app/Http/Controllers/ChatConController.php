<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Chat;
use App\Models\Chat_con;
use Illuminate\Http\Request;

class ChatConController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request , $chat_id , $user_to)
    {
        $chat_con= new Chat_con();
        $chat_con->user_send = session()->get('admin_id');
        $chat_con->user_to = $user_to;
        $chat_con->chat_id = $chat_id;
        $chat_con->tayb = 'text';
        $chat_con->text = $request->text;
        $chat_con->save();
        return back();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store($id)
    {
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $admins = Admin::where('admin_id',$id)->get();
        $all_admins = Admin::get();
        $user_to = Chat::where('user_send',session()->get('admin_id'))->where('user_to',$id)->count();
        $user_send = Chat::where('user_send',$id)->where('user_to',session()->get('admin_id'))->count();
        if ($user_to >= 1|| $user_send >=1){
            if ($user_to >=1){
                $chats = Chat::where('user_send',session()->get('admin_id'))->where('user_to',$id)->get();
                foreach ($chats as $chat){
                    $id_chat = $chat->chat_id;
                    $chat_cs = Chat_con::where('chat_id',$id_chat)->where('user_send',$id)->where('see',null)->get();
                    foreach ($chat_cs as $chat_c){
                        $chat_a = Chat_con::where('chat_con_id',$chat_c->chat_con_id);
                        $chat_a->update([
                            'see' => 1,
                            'see_at'=>now()
                        ]);
                    }
                    $chat_cons = Chat_con::where('chat_id',$id_chat)->orderByDesc('created_at')->get();
                }
            }
            elseif($user_send >= 1){
                $chats = Chat::where('user_send',$id)->where('user_to',session()->get('admin_id'))->get();
                foreach ($chats as $chat){
                   $id_chat = $chat->chat_id;
                    $chat_cs = Chat_con::where('chat_id',$id_chat)->where('user_send',$id)->where('see',null)->get();
                    foreach ($chat_cs as $chat_c){
                        $chat_a = Chat_con::where('chat_con_id',$chat_c->chat_con_id);
                        $chat_a->update([
                            'see' => 1,
                            'see_at'=>now()
                        ]);
                    }
                    $chat_cons = Chat_con::where('chat_id',$id_chat)->orderByDesc('created_at')->get();
                }
            }
        }else{
            $chat= new chat();
            $chat->user_send = session()->get('admin_id');
            $chat->user_to = $id;
            $chat->save();
            $chats = Chat::where('user_send',session()->get('admin_id'))->where('user_to',$id)->get();
            foreach ($chats as $chat){
                $id_chat = $chat->chat_id;
                $chat_cons = Chat_con::where('chat_id',$id_chat)->orderByDesc('created_at')->get();
            }
        }
        $all_chatcon_cs = Chat_con::where('user_to',session()->get('admin_id'))->where('see',null)->get();
        return view('admin.cp.chat.chat_con',compact('admins','all_admins' ,'chats' ,'chat_cons','all_chatcon_cs'));


    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chat_con $chat_con)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chat_con $chat_con)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chat_con $chat_con)
    {
        //
    }

    public function countmessage()
    {
        $chat_con = Chat_con::where('user_to',session('admin_id'))->where('see',null)->count();
        return Response($chat_con);
    }
}
