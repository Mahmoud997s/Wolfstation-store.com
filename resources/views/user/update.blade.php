@extends('layouts.home')
@php
    $user_login = session('user_login');
    if ($user_login == 0) {
        header("Location: /users/create");
        exit(0);
    }
@endphp
@section('content')
    <section class="Login update_forma" id="Login_in_login" style="height: 643px!important; width:46%!important; margin: 40px auto; background: #000; border: 1px solid #d4af37; border-radius: 12px; padding: 20px;">
        <div class="container text-center">
            <div class="images mb-4">
                <img class="open_e" src="{{url('homecss/img/wolf.gif')}}" alt="" style="width: 150px;">
            </div>

            <div class="switch mb-4">
                <h2 style="color: #d4af37"> تعديل حساب </h2>
            </div>
            @if ($user_id->img != null)
                <img style="height:120px; width:120px; border-radius:50%; border: 3px solid #d4af37; margin-bottom: 20px;" src="{{url('imgs/users/', $user_id->img)}}" />
            @else
                <img style="width:120px; border-radius:50%; border: 3px solid #d4af37; margin-bottom: 20px;" src="{{url('homecss/img/user.webp')}}" />
            @endif
            
            <form class="form-signin mb-4" action="{{route('users.update_image', $user_id->user_id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <input type="file" name="imges" class="form-control mb-2" style="background: transparent; color: white; border: 1px solid #444;">
                    <button type="submit" class="btn btn-warning w-100 fw-bold">تعديل الصورة</button>
                </div>
            </form>

            <form class="update text-start" action="{{route('updatemyuser')}}" method="post">
                @csrf
                <div class="mb-3">
                    <label class="text-gold d-block mb-1">الاسم</label>
                    <input type="text" name="name" class="form-control" value="{{ $user_id->name }}" style="background: #111; color: white; border: 1px solid #444;">
                </div>

                <div class="mb-3">
                    <label class="text-gold d-block mb-1">الايميل</label>
                    <input type="email" name="email" class="form-control" value="{{ $user_id->email }}" style="background: #111; color: white; border: 1px solid #444;">
                </div>

                <div class="mb-3">
                    <label class="text-gold d-block mb-1">رقم الهاتف</label>
                    <input type="number" name="phone" class="form-control" value="{{ $user_id->phone }}" style="background: #111; color: white; border: 1px solid #444;">
                </div>

                <div class="mb-4">
                    <label class="text-gold d-block mb-1">كلمه السر</label>
                    <input type="password" name="pass" class="form-control" placeholder="New Password" style="background: #111; color: white; border: 1px solid #444;">
                </div>

                <button class="btn btn-primary w-100 fw-bold py-2" style="background: #d4af37; border: none; color: black;">تعديل</button>
            </form>
        </div>
    </section>
@endsection
