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
    @foreach ($selects as $select)
    @if($select->select_id==$option->option_id)
   
          <input type="text" oninput="showCustomer(this.value)" name="select_id" value="{{$select->select_id}}" >
@endif
    @endforeach

                <hr>
                <input name="name" type="text" value="{{$option->name}}">

           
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
