@extends('home.Ar.head')
@php
    $user_login = session('user_login');
    if ($user_login == 0) {
        header("Location: /users/create");
        exit(0);
    }
@endphp
@section('content')

    <section class="cart_page">
        <div class="user_packeges">
            <div class="alert alert-danger" role="alert">
                تم عمليه الشراء بنجاح
            </div>
        </div>
    </section>
@endsection