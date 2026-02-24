@extends('admin.cp.head')
@section('title')
تعديل الاسعار
@endsection
@section('head')
<style>
  label {
    display: block;
    margin-bottom: 5px;
  }
  button {
    margin-right: 5px;
  }

  #editor {
    width: 100%;
    height: 400px;
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 10px;
    resize: vertical;
  }
</style>
@endsection
@section('app')

@foreach ($prices as $price)
<div class="Add" id="Add">
    <div class="content">
        <div class="form_add">

<form class="form-signin" action="{{route('prices.update',$price->price_id)}}" method="post">
@method('PUT')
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
  <label class="formGroupExampleInput">المنتج</label>
    @foreach ($posts as $post)
    @if($post->post_id==$price->post_id)
   
          <input type="text" oninput="showCustomer(this.value)" name="post_id" value="{{$price->post_id}}" >
@endif
    @endforeach
      <div id="txtHint"></div>

                <hr>
                <input name="name" type="text" value="{{$price->name}}">
                <input name="cost" type="text" value="{{$price->cost}}">
                <input name="le" type="text" value="{{$price->le}} ">
           
                <input type="submit" value="تعديل">
            </form>

        </div>
        </div>

</div>
@endforeach
<script>
function showCustomer(str) {
  if (str =="") {
    document.getElementById("txtHint").innerHTML = "";
    return;
  }
  const xhttp = new XMLHttpRequest();
  xhttp.onload = function() {
    document.getElementById("txtHint").innerHTML = this.responseText;
  }
  xhttp.open("GET","{{url('prices/ajax')}}/"+str);
  xhttp.send();
}
</script>
@endsection
