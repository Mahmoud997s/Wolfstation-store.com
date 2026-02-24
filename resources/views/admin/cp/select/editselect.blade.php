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

@foreach ($selects as $select)
<div class="Add" id="Add">
    <div class="content">
        <div class="form_add">

<form class="form-signin" action="{{route('selects.update',$select->select_id)}}" method="post">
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
    @foreach ($post_cons as $post_con)
    @if($post_con->post_con_id==$select->post_con_id)
   
          <input type="text" oninput="showCustomer(this.value)" name="post_con_id" value="{{$select->post_con_id}}" >
@endif
    @endforeach
      <div id="txtHint"></div>

                <hr>
                <input name="name" type="text" value="{{$select->name}}">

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
  xhttp.open("GET","{{url('selects/ajax')}}/"+str);
  xhttp.send();
}
</script>
@endsection
