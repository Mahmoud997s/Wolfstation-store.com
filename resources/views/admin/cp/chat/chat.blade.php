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
                            @foreach($all_admins as $admin)
                                @if($admin->admin_id != session()->get('admin_id'))
                                                    <?php
                                    if ($admin->img)
                                        $src = url('imgs/admins/', $admin->img);
                                    else
                                        $src = url('imgs/admins/avatar1.png');
                                    if ($admin->onlin == '1') {
                                        $online = '<div class="online-indicator"><span class="blink"></span></div>';
                                    } else {
                                        $online = '<div class="ofline-indicator"><span class="ofline-blink"></span></div>';
                                    }
                                                                    ?>
                                                    <a href="{{route('chatcons.show', $admin->admin_id)}}">
                                                        <li class="clearfix">
                                                            <img style="height:40px;width:40px;border-radius:50%;" src="{{$src}}" />
                                                            <?php        echo $online;?>
                                                            {{$admin->name}}
                                                            <?php        $navmessage = 0;?>
                                                            @foreach($all_chatcon_cs as $all_chatcon_c)
                                                                @if($all_chatcon_c->user_send == $admin->admin_id)
                                                                    <?php                $navmessage++;?>
                                                                @endif
                                                            @endforeach
                                                            @if($navmessage >= 1)
                                                                <span style="background: red; color: #fff; border-radius: 5px;">{{$navmessage}}</span>
                                                            @endif
                                                        </li>
                                                    </a>
                                @endif
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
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

        .chat-app {
            display: flex;
            flex-direction: row;
            overflow: hidden;
        }

        .chat-app .people-list {
            width: 280px;
            padding: 20px;
            z-index: 7;
            border-left: 1px solid rgba(255, 255, 255, 0.05); /* Dark Separator */
            background: transparent;
        }

        .chat-app .chat {
            flex: 1;
            border-right: 1px solid rgba(255, 255, 255, 0.05); /* Dark Separator */
        }

        /* RTL Specific Overrides */
        .card.chat-app {
            direction: rtl;
            text-align: right;
        }

        .people-list {
            -moz-transition: .5s;
            -o-transition: .5s;
            -webkit-transition: .5s;
            transition: .5s;
            order: 2;
            /* Put people list on the right visually if using flex, but strict RTL handles this usually. Let's force right positioning via order if needed or just rely on DOM order + direction rtl */
        }

        /* Since DOM order is people-list then chat, in RTL:
               items start from right. So people-list (1st child) will be on right.
               chat (2nd child) will be on left.
               Perfect.
            */

        .people-list .chat-list li {
            padding: 10px 15px;
            list-style: none;
            border-radius: 3px;
            display: flex;
            align-items: center;
        }

        .people-list .chat-list li:hover {
            background: rgba(212, 175, 55, 0.1); /* Gold Hover */
            cursor: pointer;
        }

        .people-list .chat-list li.active {
            background: rgba(212, 175, 55, 0.1);
        }

        .people-list .chat-list li .name {
            font-size: 15px;
            margin-right: 10px;
            color: #ffffff; /* Readability */
            /* Space between image and text */
        }

        .people-list .chat-list img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
        }

        /* Online indicator adjustments */
        .people-list .about {
            padding-right: 8px;
            /* RTL flip */
        }

        .chat .chat-header {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05); /* Dark Separator */
            display: flex;
            align-items: center;
        }

        .chat .chat-header img {
            border-radius: 40px;
            width: 40px;
            margin-left: 10px;
            /* Space between image and text in RTL */
        }

        .chat .chat-header .chat-about {
            padding-right: 10px;
            /* RTL flip */
            text-align: right;
            color: #ffffff;
        }

        .chat .chat-history {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05); /* Dark Separator */
            height: 600px;
            /* Fixed height for scroll */
            overflow-y: auto;
        }

        .chat .chat-history ul {
            padding: 0;
        }

        .chat .chat-history ul li {
            list-style: none;
            margin-bottom: 30px;
        }

        .chat .chat-history ul li:last-child {
            margin-bottom: 0px;
        }

        .chat .chat-history .message-data {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .chat .chat-history .message-data img {
            border-radius: 40px;
            width: 40px;
            margin-left: 10px;
        }

        .chat .chat-history .message-data-time {
            color: rgba(255, 255, 255, 0.6); /* Readability */
            padding-right: 6px;
            /* RTL flip */
        }

        .chat .chat-history .message {
            color: rgba(255, 255, 255, 0.9); /* Readability */
            padding: 18px 20px;
            line-height: 26px;
            font-size: 16px;
            border-radius: 7px;
            display: inline-block;
            position: relative;
            text-align: right;
        }

        /* Bubbles Pointer Flip */
        .chat .chat-history .message:after {
            bottom: 100%;
            right: 7%;
            /* RTL flip from left: 7% */
            left: auto;
            border: solid transparent;
            content: " ";
            height: 0;
            width: 0;
            position: absolute;
            pointer-events: none;
            border-bottom-color: rgba(212, 175, 55, 0.15); /* Match bubble */
            border-width: 10px;
            margin-right: -10px;
            /* RTL flip */
            margin-left: 0;
        }

        .chat .chat-history .my-message {
            background: rgba(212, 175, 55, 0.15); /* Gold Bubble */
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .chat .chat-history .my-message:after {
            bottom: 100%;
            right: 30px;
            /* RTL flip */
            left: auto;
            border: solid transparent;
            content: " ";
            height: 0;
            width: 0;
            position: absolute;
            pointer-events: none;
            border-bottom-color: rgba(212, 175, 55, 0.15); /* Match bubble */
            border-width: 10px;
            margin-right: -10px;
        }

        .chat .chat-history .other-message {
            background: rgba(255, 255, 255, 0.05); /* Grey Bubble */
            border: 1px solid rgba(255, 255, 255, 0.1);
            text-align: right;
        }

        .chat .chat-history .other-message:after {
            border-bottom-color: rgba(255, 255, 255, 0.05); /* Match Bubble */
            right: 93%;
            /* RTL flip */
            left: auto;
        }

        /* Flex utilities for message alignment */
        .clearfix {
            display: block;
        }

        .clearfix.message-data {
            /* Adjust based on who sent it */
        }

        /* Alignment for different senders if needed. 
               Usually "My Message" is one side, "Other" is another.
               In standard RTL: 
               Me (Right) -> Other (Left) OR
               Me (Left) -> Other (Right)? 
               Usually "Me" is the "User", "Other" is the "Guest".
               If we want "Me" on Right (starting point):
            */

        .float-right {
            float: left !important;
            /* Flip logical direction */
        }

        .float-left {
            float: right !important;
            /* Flip logical direction */
        }

        @media only screen and (max-width: 767px) {
            .chat-app {
                flex-direction: column;
            }

            .chat-app .people-list {
                width: 100%;
                border-left: 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05); /* Dark Separator */
                height: auto;
                max-height: 200px;
                overflow-y: auto;
            }

            .chat-app .chat {
                margin: 0;
            }
        }
    </style>
@endsection