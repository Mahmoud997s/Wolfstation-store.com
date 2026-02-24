@extends('admin.cp.head')
@section('title')
النقاط
@endsection
@section('head')

@endsection
@section('app')


<form class="form-signin" action="{{route('points.store')}}" method="post">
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
   <label class="formGroupExampleInput">الاسم</label>
   <input type="text"  class="form-control" name="name" placeholder="الاسم">
   <label class="formGroupExampleInput">النقاط</label>
   <input type="text"  class="form-control" name="point" placeholder="النقاط">
   <label class="formGroupExampleInput">الرصيد</label>
   <input type="text"  class="form-control" name="rased" placeholder="الرصيد">
</br>
    <button type="submit" class="btn btn-lg btn-primary btn-block">اضافة</button></br></br>

</form>

@endsection
