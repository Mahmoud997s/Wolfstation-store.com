@extends('admin.cp.head')
@section('title')
العملات
@endsection
@section('head')
@endsection
@section('app')

<div class="Add" id="Add">
    <div class="content">
        <div class="form_add">

<form class="form-signin" action="{{route('currencys.store')}}" method="post">
@csrf
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                <h6>اسم العمله</h6>
                <input name="name" type="text" placeholder="اسم العمله">
                <h6>سعرها</h6>
                <input name="cost" type="text" placeholder="سعرها">
                <h6>الرمز</h6>
                <input name="logo" type="text" placeholder="الرمز">
                <input type="submit" value="أضف">
            </form>

        </div>

    </div>
</div>


@endsection
