@extends('layouts.admin')
@section('title')
    تعديل المقال
@endsection
@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        #txtHint { margin-bottom: 1rem; }
        #editor {
            width: 100%;
            height: 400px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 15px;
            background: rgba(30, 30, 30, 0.4);
            color: #fff;
            resize: vertical;
        }
    </style>
@endsection
@section('app')

    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-file-alt me-3 text-gold"></i>
            <span>تعديل المقال</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('blogseos.index') }}" class="btn-salla-danger">
                <i class="fas fa-arrow-right me-2"></i> عودة
            </a>
        </div>
    </div>

    @foreach ($blogseos as $blogseo)
    <div class="salla-card p-4 mx-4 mb-4">
        <form class="form-signin" action="{{ route('blogseos.update', $blogseo->blogseo_id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            @if ($errors->any())
                <div class="alert alert-danger border-danger-glass bg-danger-glass text-danger rounded-3 p-3 mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label text-white-50">القسم (نوع المقال)</label>
                    <select onchange="showCustomer(this.value)" class="form-select salla-input" name="tayeb">
                        <option value="">اختر نوع المقال</option>
                        <option value="cat" {{ $blogseo->tayeb == 'cat' ? 'selected' : '' }}>قسم</option>
                        <option value="bab" {{ $blogseo->tayeb == 'bab' ? 'selected' : '' }}>قسم فرعي</option>
                        <option value="brand" {{ $blogseo->tayeb == 'brand' ? 'selected' : '' }}>ماركة</option>
                        <option value="post" {{ $blogseo->tayeb == 'post' ? 'selected' : '' }}>منتج</option>
                        <option value="offar" {{ $blogseo->tayeb == 'offar' ? 'selected' : '' }}>عرض</option>
                    </select>
                </div>
                
                <div class="col-12" id="txtHint"></div>

                <div class="col-md-6">
                    <label class="form-label text-white-50">الاسم في جوجل</label>
                    <input type="text" name="title" class="form-control salla-input" required placeholder="الاسم في جوجل" minlength="55" maxlength="70" value="{{ $blogseo->title }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-white-50">الكلمات الدلالية (Meta Keywords)</label>
                    <input name="kyword" type="text" class="form-control salla-input" placeholder="Meta Keyword" value="{{ $blogseo->kyword }}">
                </div>

                <div class="col-12">
                    <label class="form-label text-white-50">الوصف في جوجل</label>
                    <textarea name="describe" class="form-control salla-input" required placeholder="الوصف في جوجل" minlength="145" maxlength="165" rows="3">{{ $blogseo->describe }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-white-50">الرابط (URL)</label>
                    <input name="url" type="text" class="form-control salla-input" placeholder="url" value="{{ $blogseo->link }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label text-white-50">الاسم في الموقع</label>
                    <input name="name" type="text" class="form-control salla-input" required placeholder="الاسم في الموقع" value="{{ $blogseo->name }}">
                </div>
                
                <div class="col-12">
                     <label class="form-label text-white-50">الصورة الحالية</label>
                     <div class="mb-2">
                        @if($blogseo->img!=null)
                            <img src="{{ url('imgs/blogseos/', $blogseo->img) }}" class="rounded img-fluid" style="max-height: 150px; border: 1px solid rgba(255,255,255,0.1)">
                        @else
                            <img src="{{ url('imgs/blogseos/avatar1.png') }}" class="rounded img-fluid" style="max-height: 150px; border: 1px solid rgba(255,255,255,0.1)">
                        @endif
                     </div>
                     <input type="file" name="img" class="form-control salla-input">
                </div>

                <div class="col-12 mt-4">
                    <h6 class="text-gold mb-3 border-bottom border-dark pb-2">محتوى المقال</h6>
                    
                    <div class="d-flex flex-wrap gap-2 mb-3 bg-dark p-2 rounded-3 border border-dark align-items-center">
                        <select id="fontsize" class="form-select salla-input py-1 px-2 text-white" style="width: auto;">
                            @for($i=12; $i<=40; $i+=2)
                                <option value="{{$i}}px">{{$i}}px</option>
                            @endfor
                        </select>

                        <input type="color" id="fontcolor" class="form-control form-control-color bg-dark border-secondary p-1" value="#ffffff" title="اختر اللون">

                        <select id="header" class="form-select salla-input py-1 px-2 text-white" style="width: auto;">
                            <option value="h1">عنوان H1</option>
                            <option value="h2">عنوان H2</option>
                            <option value="h3">عنوان H3</option>
                            <option value="h4">عنوان H4</option>
                            <option value="h5">عنوان H5</option>
                            <option value="h6">عنوان H6</option>
                        </select>

                        <button type="button" class="btn-salla py-1 px-2" onclick="applyFormatting('apply')">تطبيق العنوان</button>
                        <button type="button" class="btn-salla py-1 px-2" onclick="applyFormatting('paragraph')">نص عادي (P)</button>
                        <button type="button" class="btn-salla py-1 px-2" onclick="applyFormatting('link')">إضافة رابط (Link)</button>
                        
                        <div class="d-flex align-items-center gap-1 border-start border-secondary ps-3 ms-2">
                            <select id="emojiSelect" class="form-select salla-input py-1 px-2" style="width: auto;">
                                <option value="😊">😊</option>
                                <option value="😃">😃</option>
                                <option value="😄">😄</option>
                                <option value="😁">😁</option>
                                <option value="😆">😆</option>
                                <option value="😉">😉</option>
                                <option value="🎉">🎉</option>
                            </select>
                            <button type="button" class="btn-salla py-1 px-2" onclick="applyFormatting('emoji')">أضف مجسم</button>
                        </div>
                    </div>

                    <textarea id="editor" name="text" required placeholder="المحتوى في الموقع">{{ $blogseo->text }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4 pt-3 border-top border-dark">
                <button type="submit" class="btn-salla px-5">
                    <i class="fas fa-save me-2"></i> حفظ التعديلات
                </button>
            </div>
        </form>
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

  function showCustomer(str) {
    if (str =="") {
      document.getElementById("txtHint").innerHTML = "";
      return;
    }
    const xhttp = new XMLHttpRequest();
    xhttp.onload = function() {
      document.getElementById("txtHint").innerHTML = this.responseText;
    }
    xhttp.open("GET","{{url('blogseos/ajax')}}/"+str);
    xhttp.send();
  }
</script>
@endsection
