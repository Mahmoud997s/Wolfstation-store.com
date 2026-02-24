@extends('admin.cp.head')
@section('title')
 اضافة 
@endsection
@section('app')
@foreach($post_con_in as $item)
<?php $post_con_id=$item->post_con_id ?>
@endforeach
<div class="sasas">

<form class="form-signin" action="{{route('addpostconin',$post_con_id)}}" method="post">
    @csrf

<select class="custom-select" name="input" style="Width:200px;display:inline;">
    <option value="text">Text</option>
    <option value="checkbox">Checkbox</option>
    <option value="password">Password</option>
    <option value="textarea">Textarea</option>  
    <option value="select">Select</option>  
  </select>
  <br>
  <hr>
  <input  name="placeholder" style="Width:200px;display:inline;" type="text" placeholder="Placeholder">  <br></br>

  <input name="value" style="Width:200px;display:inline;" type="text" placeholder="Value"><br></br>
  <input class="btn btn-secondary" type="submit" value="أضف">
</form>
</div>

@endsection