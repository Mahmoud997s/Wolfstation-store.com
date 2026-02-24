@extends('layouts.admin')
@section('title')
    chat
    @endsection
    @section('app')

        </br>
    <div class="container">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card chat-app">
                    <div id="plist" class="people-list">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            </div>
                        </div>
                        <ul class="list-unstyled chat-list mt-2 mb-0">
                            @foreach($all_admins as $all_admin)
                                @if($all_admin->admin_id != session()->get('admin_id'))
                                        <?php
                                        if ($all_admin->img)
                                            $src = url('imgs/admins/',$all_admin->img);
                                        else
                                            $src = url('imgs/admins/avatar1.png');
                                        if($all_admin->onlin=='1'){
                                            $online = '<div class="online-indicator"><span class="blink"></span></div>';
                                        }else{
                                            $online = '<div class="ofline-indicator"><span class="ofline-blink"></span></div>';
                                        }
                                        ?>
                                    <a href="{{route('chatcons.show',$all_admin->admin_id)}}">
                                        <li class="clearfix">
                                            <img style="height:40px;width:40px;border-radius:50%;" src="{{$src}}" />
                                                <?php echo $online ;?>
                                            {{$all_admin->name}}
                                                <?php $navmessage = 0 ;?>
                                            @foreach($all_chatcon_cs as $all_chatcon_c)
                                                @if($all_chatcon_c->user_send == $all_admin->admin_id)
                                                        <?php $navmessage++;?>
                                                @endif
                                            @endforeach
                                            @if($navmessage>=1)
                                                <span  style="background: red; color: #fff; border-radius: 5px;">{{$navmessage}}</span>
                                            @endif                                        </li>
                                    </a>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    @foreach($admins as $admin)
                    @foreach($chats as $chat)
                    <div class="chat">
                        <div class="chat-header clearfix">
                            <div class="row">
                                    <?php
                                    if ($admin->img) {
                                        $src = url('imgs/admins/', $admin->img);
                                    }else {
                                        $src = url('imgs/admins/avatar1.png');
                                    }
                                        if($admin->onlin=='1'){
                                            $online = '<div class="online-indicator"><span class="blink"></span></div>';
                                        }else{
                                            $online = '<div class="ofline-indicator"><span class="ofline-blink"></span></div>';
                                        }
                                    ?>
                                <div class="chat-about">
                                    <img style="height:50px;width:50px;border-radius:50%;" src="{{$src}}" />
                                        <?php echo $online ;?>
                                        {{$admin->name}}
                                    <br>
                                    {{$admin->updated_at}}
                                </div>
                            </div>
                        </div>
                        <div style="height:300px;" class="chat-history overflow-auto">
                            <ul  class="m-b-0 ">
                                @foreach($chat_cons as $chat_con)
                                    @if($chat_con->user_send == session('admin_id'))
                                            <?php
                                            if (session('img_admin'))
                                                $srcs = url('imgs/admins/',session('img_admin'));
                                            else
                                                $srcs = url('imgs/admins/avatar1.png');
                                            ?>
                                        <li class="clearfix">
                                            <div class="message-data ">
                                                <span class="message-data-time ">
                                                    <img style="height:40px;width:40px;border-radius:50%;" src="{{$srcs}}">
                                                    {{session('name')}}
                                                </span> </br>
                                            </div>
                                            <div class="message other-message "></br>
                                                {{$chat_con->text}}
                                                <hr>
                                                    <span style="font-size:12px;">تاريخ الارسال: {{$chat_con->created_at}}
                                                    حالة الرسالة:
                                                            @if (!$chat_con->see)
                                                                <i class="fa-regular fa-envelope"></i>
                                                            @else
                                                                <i class="fa-regular fa-envelope-open"></i>

                                                                وقت فتح الرسالة:
                                                                {{$chat_con->see_at}}
                                                           @endif
                                                    </span>
                                            </div>
                                        </li>
                                    @elseif($chat_con->user_to == session('admin_id'))
                                        <li class="clearfix">
                                            <div class="message-data">
                                                <span class="message-data-time float-left">
                                                    {{$admin->name}}
                                                    <img style="height:50px;width:50px;border-radius:50%;" src="{{$src}}" />
                                                </span></br>
                                            </div>
                                            </br> <div class="message my-message float-left">
                                                {{$chat_con->text}}
                                                <hr>
                                                <span style="font-size:12px;">تاريخ الارسال: {{$chat_con->created_at}} </span>
                                            </div>
                                        </li>
                                    @endif


                                @endforeach
                            </ul>
                        </div>
                        <div class="chat-message clearfix">
                            <div class="input-group mb-0">
                                <form  action="{{route('chatcons_create',['chat_id' => $chat->chat_id, 'user_to' => $admin->admin_id] )}}" method="post" style="width:100%;">
                                    @method('GET')
                                    @csrf
                                    <input type="text" name="text" class="form-control" placeholder="اكتب رسالتك هنا" style="width:100%; bottom: 0px !important; " autocomplete="off">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    @endforeach
    <style type="text/css">
        body {
            /* Handled by global dashboard theme */
        }
        .card {
            background: rgba(21, 21, 21, 0.75); /* Glassmorphism Base */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: .5s;
            border: 1px solid rgba(212, 175, 55, 0.15); /* Premium Border */
            margin-bottom: 30px;
            border-radius: 12px;
            position: relative;
            width: 100%;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
        }
        .chat-app .people-list {
            width: 280px;
            position: absolute;
            left: 0;
            top: 0;
            padding: 20px;
            z-index: 7;
            background: transparent;
        }

        .chat-app .chat {
            margin-left: 280px;
            border-left: 1px solid rgba(255, 255, 255, 0.05); /* Dark Separator */
        }

        .people-list {
            -moz-transition: .5s;
            -o-transition: .5s;
            -webkit-transition: .5s;
            transition: .5s
        }

        .people-list .chat-list li {
            padding: 10px 15px;
            list-style: none;
            border-radius: 3px
        }

        .people-list .chat-list li:hover {
            background: rgba(212, 175, 55, 0.1); /* Gold Hover */
            cursor: pointer
        }

        .people-list .chat-list li.active {
            background: rgba(212, 175, 55, 0.1); /* Gold Active */
        }

        .people-list .chat-list li .name {
            font-size: 15px;
            color: #ffffff;
        }

        .people-list .chat-list img {
            width: 45px;
            border-radius: 50%
        }

        .people-list img {
            float: left;
            border-radius: 50%
        }

        .people-list .about {
            float: left;
            padding-left: 8px
        }

        .people-list .status {
            color: #999;
            font-size: 13px
        }

        .chat .chat-header {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05); /* Dark Separator */
        }

        .chat .chat-header img {
            float: left;
            border-radius: 40px;
            width: 40px
        }

        .chat .chat-header .chat-about {
            float: left;
            padding-left: 10px;
            color: #ffffff;
        }

        .chat .chat-history {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05); /* Dark Separator */
        }

        .chat .chat-history ul {
            padding: 0
        }

        .chat .chat-history ul li {
            list-style: none;
            margin-bottom: 30px
        }

        .chat .chat-history ul li:last-child {
            margin-bottom: 0px
        }

        .chat .chat-history .message-data {
            margin-bottom: 15px
        }

        .chat .chat-history .message-data img {
            border-radius: 40px;
            width: 40px
        }

        .chat .chat-history .message-data-time {
            color: rgba(255, 255, 255, 0.6);
            padding-left: 6px
        }

        .chat .chat-history .message {
            color: rgba(255, 255, 255, 0.9);
            padding: 18px 20px;
            line-height: 26px;
            font-size: 16px;
            border-radius: 7px;
            display: inline-block;
            position: relative
        }

        .chat .chat-history .message:after {
            bottom: 100%;
            left: 7%;
            border: solid transparent;
            content: " ";
            height: 0;
            width: 0;
            position: absolute;
            pointer-events: none;
            border-bottom-color: rgba(212, 175, 55, 0.15); /* Match bubble */
            border-width: 10px;

        .chat .chat-history .my-message {
            background: rgba(212, 175, 55, 0.15); /* Gold Bubble */
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .chat .chat-history .my-message:after {
            bottom: 100%;
            left: 30px;
            border: solid transparent;
            content: " ";
            height: 0;
            width: 0;
            position: absolute;
            pointer-events: none;
            border-bottom-color: rgba(212, 175, 55, 0.15); /* Match bubble */
            border-width: 10px;

        .chat .chat-history .other-message {
            background: rgba(255, 255, 255, 0.05); /* Grey Bubble */
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: right;
        }

        .chat .chat-history .other-message:after {
            border-bottom-color: rgba(255, 255, 255, 0.05); /* Match Bubble */
            left: 93%
        }

        .chat .chat-message {
            padding: 20px
        }

        .online,
        .offline,
        .me {
            margin-left: 2px;
            font-size: 8px;
            vertical-align: middle
        }

        .online {
            color: #86c541
        }

        .offline {
            color: #e47297
        }

        .me {
            color: #1d8ecd
        }

        .float-left {
            float: left
        }

        .clearfix:after {
            visibility: hidden;
            display: block;
            font-size: 0;
            content: " ";
            clear: both;
            height: 0
        }

        @media only screen and (max-width: 767px) {
            .chat-app .people-list {
                height: 465px;
                width: 100%;
                overflow-x: auto;
                background: rgba(21, 21, 21, 0.95);
                left: -400px;
                display: none
            }
            .chat-app .people-list.open {
                left: 0
            }
            .chat-app .chat {
                margin: 0
            }
            .chat-app .chat .chat-header {
                border-radius: 0.55rem 0.55rem 0 0
            }
            .chat-app .chat-history {
                height: 300px;
                overflow-x: auto
            }
        }

        @media only screen and (min-width: 768px) and (max-width: 992px) {
            .chat-app .chat-list {
                height: 650px;
                overflow-x: auto
            }
            .chat-app .chat-history {
                height: 600px;
                overflow-x: auto
            }
        }

        @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: landscape) and (-webkit-min-device-pixel-ratio: 1) {
            .chat-app .chat-list {
                height: 480px;
                overflow-x: auto
            }
            .chat-app .chat-history {
                height: calc(100vh - 350px);
                overflow-x: auto
            }
        }
    </style>
@endsection
