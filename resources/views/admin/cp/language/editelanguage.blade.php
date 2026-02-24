@extends('admin.cp.head')
@section('title')
اللغة
@endsection
@section('head')

@endsection
@section('app')
@foreach ($languages as $language)      
<?php if($language->img!=null){?>       
    <img style="height:100px;width:100px;border-radius:50%;" src="{{url('imgs/languages/',$language->img)}}" />
<?php
}else {?>
    <img style="width:100px;border-radius:50%;" src="{{url('imgs/languages/avatar1.png')}}" />
<?php
}
?></br></br>
<form class="form-signin" action="{{route('languages.update_image',$language->language_id)}}" method="POST" enctype="multipart/form-data">
@csrf
  <div class="form-group">
    <input type="file" name="imges" class="form-control-file" ></br>
    <button type="submit" class="btn btn-lg btn-primary btn-block">تعديل الصورة</button>
  </div>
</form>
</br>
@endforeach


<div class="Add" id="Add">
    <div class="content">
        <div class="form_add">
@foreach ($languages as $language)      

<form class="form-signin" action="{{route('languages.update',$language->language_id)}}" method="post">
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
@method('PUT')

                <div class="sasas">     
                 <input type="text" name="ramz" required  value="{{$language->ramz}}" />
                </div>
                <div class="sasas">
                 <input type="text" name="name" required  value="{{$language->name}}" />
                </div>
                <div class="sasas">     
                 <input type="text" name="name_site" required  value="{{$language->name_site}}" />
                </div>
                <input type="submit" value="تحديث">
            </form>

        </div>

    </div>
</div>
@endforeach

@endsection
