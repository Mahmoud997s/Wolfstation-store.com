@extends('admin.cp.head')
@section('title')
خيارات المنتجات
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

@foreach ($postcons as $postcon)
<div class="Add" id="Add">
    <div class="content">
        <div class="form_add">

<form class="form-signin" action="{{route('postcons.update',$postcon->post_con_id)}}" method="post">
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
  <select class="custom-select" name="post_id" >
    @foreach ($posts as $post)
      <?php $select=''; ?>
    <?php if($post->post_id==$postcon->post_id){
        $select='selected';
    }
    ?>
    <option <?php echo$select; ?> value="{{$post->post_id}}">{{$post->name}}</option>
    @endforeach
  </select></br></br>
                <hr>
                <input name="name" type="text" value="{{$postcon->name}}">
                <input name="add" type="text" value="{{$postcon->add}}">
                <input name="cost" type="text" value="{{$postcon->cost}}">
                <input name="le" type="text" value="{{$postcon->le}} ">
                <hr>
                <hr>
<div style='display: inline'>
  <label style="Width:30px;display:inline;" for="fontsize">حجم الخط:</label>
  <select id="fontsize">
    <option value="12px">12px</option>
    <option value="14px">14px</option>
    <option value="16px">16px</option>
    <option value="18px">18px</option>
    <option value="20px">20px</option>
    <option value="22px">22px</option>
    <option value="24px">24px</option>
    <option value="26px">26px</option>
    <option value="28px">28px</option>
    <option value="30px">30px</option>
    <option value="32px">32px</option>
    <option value="34px">34px</option>
    <option value="36px">36px</option>
    <option value="38px">38px</option>
    <option value="40px">40px</option>
    <!-- يمكنك إضافة المزيد من الخيارات حسب الحاجة -->
  </select>

  <label style="Width:30px;display:inline;" for="fontcolor">لون:</label>
  <input style="Width:30px;display:inline;" type="color" id="fontcolor" value="#000000">

  <label style="Width:30px;display:inline;" for="header">عنوان:</label>
  <select id="header">
    <option value="h1">عنوان رئيسي (h1)</option>
    <option value="h2">عنوان فرعي (h2)</option>
    <option value="h3">عنوان فرعي (h3)</option>
    <option value="h4">عنوان فرعي (h4)</option>
    <option value="h5">عنوان فرعي (h5)</option>
    <option value="h6">عنوان فرعي (h6)</option>
    <!-- يمكنك إضافة المزيد من الخيارات حسب الحاجة -->
  </select>

    <a class="btn btn-danger" onclick="applyFormatting('paragraph')"> p </a>
    <a class="btn btn-danger" onclick="applyFormatting('link')">باك لينك</a>
    <a class="btn btn-danger" onclick="applyFormatting('apply')">تطبيق</a>
    <a class="btn btn-danger" onclick="applyFormatting('emoji')" >اضف الايموجي</a>
  <select id="emojiSelect">
    <option value="😊"><a >😊</a></option>
    <option value="😃"><a option>😃</a></option>
    <option value="😄"><a option>😄</a></option>
    <option value="😁"><a option>😁</a></option>
    <option value="😆"><a option>😆</a></option>
    <option value="😉"><a option>😉</a></option>
    <option value="🎉"><a option>🎉</a></option>
    <!-- يمكنك استبدال هذه الإيموجيات بمجموعة أخرى من الإيموجيات -->
  </select>

</div>

                <textarea id="editor" name="text" required size="20" placeholder="الوصف"
                        cols="30" rows="3">{{$postcon->text}}</textarea>

                <input type="submit" value="تعديل">
            </form>

        </div>
        </div>

</div>
@endforeach

<script>
  function applyFormatting(type) {
    const editor = document.getElementById('editor');
    const header = document.getElementById('header').value;
    const fontSize = document.getElementById('fontsize').value;
    const fontColor = document.getElementById('fontcolor').value;
    const selectedText = editor.value.substring(editor.selectionStart, editor.selectionEnd);
    let replacement = '';

    switch (type) {
      case 'paragraph':
        replacement = `<p style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</p>`;
        break;
      case 'link':
        const url = prompt('رجاءا أدخل الرابط:', 'http://');
        if (url !== null && url !== '') {
          replacement = `<a href="${url}" style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</a>`;
        }
        break;
      case 'apply':
        replacement = `<${header} style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</${header}>`;
        break;
      case 'emoji':
        const emoji = document.getElementById('emojiSelect').value;
        replacement = `${emoji}`;
        break;
      default:
        break;
    }

    const newText = editor.value.substring(0, editor.selectionStart) + replacement + editor.value.substring(editor.selectionEnd);
    editor.value = newText;
  }
</script>
@endsection
