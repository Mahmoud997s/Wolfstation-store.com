@extends('admin.cp.head')
@section('title')
    النقاط
@endsection
@section('head')

@endsection
@section('app')

    @foreach ($points  as $point )
    <form class="form-signin" action="{{route('points.update',$point->point_id)}}" method="post">
        @csrf
        @method('PUT')
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <label class="formGroupExampleInput">الاسم</label>
        <input type="text"  class="form-control" name="name" placeholder="الاسم" value="{{$point->name}}">
        <label class="formGroupExampleInput">النقاط</label>
        <input type="text"  class="form-control" name="point" placeholder="النقاط" value="{{$point->point}}">
        <label class="formGroupExampleInput">الرصيد</label>
        <input type="text"  class="form-control" name="rased" placeholder="الرصيد" value="{{$point->rased}}">
        </br>
        <button type="submit" class="btn btn-lg btn-primary btn-block">اضافة</button></br></br>

    </form>
    @endforeach
@endsection
