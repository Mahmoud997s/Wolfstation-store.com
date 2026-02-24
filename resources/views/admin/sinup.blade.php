@extends('admin.head')
@section('title')
انشاء مستخدم جديد
@endsection
@section('content')
<form class="form-signin" action="{{ route('admin.store') }}" method="post">
@csrf
<?php
if(isset($_GET['login'])) {
    $login= $_GET['login'];
    if($login==0){?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
الايميل او الهاتف موجود بالفعل</div>
   <?php
    }
}
?>
<h1 class="h3 mb-3 font-weight-normal">انشاء حساب</h1>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
      <input type="text"  class="form-control" name="name" placeholder="الاسم"></br>
      <input type="text"  class="form-control" name="phone" placeholder="رقم الهاتف"></br>
      <input type="text"  class="form-control" name="email" placeholder="الايميل"></br>
      <input type="password" class="form-control" name="pass" placeholder="كلمة المرور"></br>
    <button type="submit" class="btn btn-lg btn-primary btn-block">انشاء حساب</button>

</form>
@endsection

