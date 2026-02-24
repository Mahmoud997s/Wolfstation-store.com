@extends('layouts.admin')

@section('title')
    إضافة ماركة جديدة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        .custom-editor-toolbar {
            background: rgba(170, 131, 24, 0.05);
            border: 1px solid rgba(170, 131, 24, 0.1);
            border-radius: 8px 8px 0 0;
            padding: 10px;
        }
        #editor {
            border-top: none !important;
            border-radius: 0 0 8px 8px !important;
            background: rgba(255, 255, 255, 0.02) !important;
            color: #fff;
            min-height: 300px;
        }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-plus-circle me-3 text-gold"></i>
            <span>إضافة ماركة جديدة</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('brands.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form action="{{ route('brands.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            
            @if ($errors->any())
                <div class="alert alert-salla-danger mb-4 p-3">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <!-- SEO Section -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-search"></i> بيانات SEO</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cat_id" class="salla-label">القسم المرتبط <span class="text-danger">*</span></label>
                                <select name="cat_id" id="cat_id" class="salla-select w-100" required>
                                    @foreach ($cats as $cat)
                                        <option value="{{ $cat->cat_id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="url" class="salla-label">الرابط الفريد (Slug) <span class="text-danger">*</span></label>
                                <input name="url" type="text" id="url" class="salla-input w-100" placeholder="example-brand-slug" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="uname" class="salla-label">العنوان في جوجل (Meta Title) <span class="text-danger">*</span></label>
                                <input type="text" id="uname" name="title" required class="salla-input w-100" placeholder="العنوان في نتائج البحث" minlength="55" maxlength="70">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kyword" class="salla-label">الكلمات المفتاحية (Meta Keywords)</label>
                                <input name="kyword" id="kyword" type="text" class="salla-input w-100" placeholder="كلمات مفتاحية مفصولة بفاصلة">
                            </div>

                            <div class="col-12 mb-3">
                                <label for="describe" class="salla-label">الوصف في جوجل (Meta Description) <span class="text-danger">*</span></label>
                                <textarea name="describe" id="describe" required class="salla-textarea w-100" rows="3" placeholder="الوصف الذي يظهر في نتائج البحث" minlength="145" maxlength="165"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-file-alt"></i> البيانات الأساسية</h5>
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label for="name" class="salla-label">اسم الماركة بالموقع <span class="text-danger">*</span></label>
                                <input name="name" id="name" type="text" class="salla-input w-100" placeholder="أدخل اسم الماركة" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="salla-label mb-3">محتوى الماركة / الوصف التفصيلي</label>
                                
                                {{-- Simple Custom Editor UI --}}
                                <div class="custom-editor-toolbar d-flex flex-wrap align-items-center gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <label class="small text-white-50 mb-0 m-0">الخط:</label>
                                        <select id="fontsize" class="salla-select py-1 px-2 small bg-dark" style="width: 80px;">
                                            @for($i=12; $i<=40; $i+=2)
                                                <option value="{{$i}}px" {{$i==16 ? 'selected' : ''}}>{{$i}}px</option>
                                            @endfor
                                        </select>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <label class="small text-white-50 mb-0 m-0">اللون:</label>
                                        <input type="color" id="fontcolor" value="#aa8318" class="border-0 bg-transparent" style="width: 30px; height: 30px; cursor: pointer;">
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <label class="small text-white-50 mb-0 m-0">العنوان:</label>
                                        <select id="header" class="salla-select py-1 px-2 small bg-dark" style="width: 120px;">
                                            <option value="h1">H1</option>
                                            <option value="h2">H2</option>
                                            <option value="h3" selected>H3</option>
                                            <option value="h4">H4</option>
                                            <option value="h5">H5</option>
                                            <option value="h6">H6</option>
                                        </select>
                                    </div>

                                    <div class="d-flex gap-1 border-start border-gold-soft ps-3 ms-2">
                                        <button type="button" class="btn btn-dark btn-sm border-gold-soft py-1 px-3" onclick="applyFormatting('paragraph')">P</button>
                                        <button type="button" class="btn btn-dark btn-sm border-gold-soft py-1 px-3" onclick="applyFormatting('link')"><i class="fas fa-link me-1 small"></i> رابط</button>
                                        <button type="button" class="btn btn-gold btn-sm py-1 px-3" style="background: #aa8318; color: #000; font-weight: bold;" onclick="applyFormatting('apply')">تطبيق التنسيق</button>
                                    </div>

                                    <div class="d-flex align-items-center gap-2 border-start border-gold-soft ps-3">
                                        <select id="emojiSelect" class="salla-select py-1 px-2 small bg-dark" style="width: 60px;">
                                            <option value="😊">😊</option>
                                            <option value="😃">😃</option>
                                            <option value="😄">😄</option>
                                            <option value="🎉">🎉</option>
                                            <option value="✨">✨</option>
                                            <option value="✅">✅</option>
                                            <option value="🔥">🔥</option>
                                        </select>
                                        <button type="button" class="btn btn-dark btn-sm border-gold-soft" onclick="applyFormatting('emoji')"><i class="far fa-smile"></i></button>
                                    </div>
                                </div>

                                <textarea id="editor" name="text" required class="salla-textarea w-100" placeholder="اكتب محتوى الماركة هنا..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4 text-end">
                    <button type="submit" class="btn-salla px-5 py-3 fw-bold">
                        <i class="fas fa-save me-2"></i> حفظ الماركة الجديدة
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function applyFormatting(type) {
            const editor = document.getElementById('editor');
            const header = document.getElementById('header').value;
            const fontSize = document.getElementById('fontsize').value;
            const fontColor = document.getElementById('fontcolor').value;
            const start = editor.selectionStart;
            const end = editor.selectionEnd;
            const selectedText = editor.value.substring(start, end);
            let replacement = '';

            switch (type) {
                case 'paragraph':
                    replacement = `<p style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</p>`;
                    break;
                case 'link':
                    const url = prompt('رجاءا أدخل الرابط:', 'https://');
                    if (url !== null && url !== '') {
                        replacement = `<a href="${url}" style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</a>`;
                    } else {
                        return;
                    }
                    break;
                case 'apply':
                    replacement = `<${header} style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</${header}>`;
                    break;
                case 'emoji':
                    const emoji = document.getElementById('emojiSelect').value;
                    replacement = emoji;
                    break;
            }

            const newText = editor.value.substring(0, start) + replacement + editor.value.substring(end);
            editor.value = newText;
            
            // Focus back on editor
            editor.focus();
        }
    </script>
@endsection

@endsection
