@extends('admin.cp.head')
@section('title')
اللغة
@endsection
@section('head')

@endsection
@section('app')

<div class="Add" id="Add">
    <div class="content">
        <div class="form_add">

<form class="form-signin" action="{{route('languages.store')}}" method="post">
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
                <div class="sasas">
                 <input type="text" name="ramz" required  placeholder="رمز اللغة" />
                </div>
                <div class="sasas">
                 <input type="text" name="name" required  placeholder="الاسم اللغة" />
                </div>
                <div class="sasas">
                 <input type="text" name="name_site" required  placeholder="الاسم الموقع" />
                </div>
                <input type="submit" value="أضف">
            </form>

        </div>

    </div>
</div>

@endsection
