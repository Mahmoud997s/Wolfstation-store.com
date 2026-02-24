@extends('admin.cp.head')
@section('title')
الاسعار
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

<div class="Add" id="Add">
    <div class="content">
        <div class="form_add">

<form class="form-signin" action="{{route('options.store')}}" method="post">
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

  <select onchange="showCustomer(this.value)" class="custom-select" name="select_id" >
      <option value="">اختار القسم</option>
    @foreach ($selects as $select)
    <option value="{{$select->select_id}}">{{$select->name}}</option>
    @endforeach
  </select>

                <hr>
                <input name="name" type="text" placeholder="الاسم">
         
              


                <input type="submit" value="أضف">
            </form>

        </div>
        </div>

</div>


<script>
  function applyFormatting(type) {
    const editor = document.getElementById('editor');
    const header = document.getElementById('header').value;
    const fontSize = document.getElementById('fontsize').value;
    const fontColor = document.getElementById('fontcolor').value;
    const optionedText = editor.value.substring(editor.optionionStart, editor.optionionEnd);
    let replacement = '';

    switch (type) {
      case 'paragraph':
        replacement = `<p style="font-size: ${fontSize}; color: ${fontColor};">${optionedText}</p>`;
        break;
      case 'link':
        const url = prompt('رجاءا أدخل الرابط:', 'http://');
        if (url !== null && url !== '') {
          replacement = `<a href="${url}" style="font-size: ${fontSize}; color: ${fontColor};">${optionedText}</a>`;
        }
        break;
      case 'apply':
        replacement = `<${header} style="font-size: ${fontSize}; color: ${fontColor};">${optionedText}</${header}>`;
        break;
      case 'emoji':
        const emoji = document.getElementById('emojioption').value;
        replacement = `${emoji}`;
        break;
      default:
        break;
    }

    const newText = editor.value.substring(0, editor.optionionStart) + replacement + editor.value.substring(editor.optionionEnd);
    editor.value = newText;
  }
</script>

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
  xhttp.open("GET","{{url('options/ajax')}}/"+str);
  xhttp.send();
}
</script>
@endsection
