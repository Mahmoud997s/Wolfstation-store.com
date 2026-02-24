@extends('layouts.admin')

@section('title')
    تعديل الماركة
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
        .current-brand-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 3px solid rgba(170, 131, 24, 0.3);
            border-radius: 50%;
            padding: 5px;
            background: rgba(0,0,0,0.2);
        }
    </style>
@endsection

@section('app')
    @foreach ($brands as $brand)
        <div class="salla-header">
            <h4 class="salla-title d-flex align-items-center">
                <i class="fas fa-edit me-3 text-gold"></i>
                <div>
                    <span>تعديل الماركة: <span class="text-gold">{{ $brand->name }}</span></span>
                    <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">تحديث بيانات الماركة وخصائص الـ SEO</div>
                </div>
            </h4>
            <div class="d-flex gap-2">
                <a href="{{ route('brands.index') }}" class="btn-salla">
                    <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Image Update Section -->
            <div class="col-md-4 mb-4">
                <div class="salla-card p-4 text-center">
                    <h5 class="salla-section-title text-start mb-4"><i class="fas fa-image"></i> صورة الماركة</h5>
                    <div class="mb-4 d-flex justify-content-center">
                        @if($brand->img)
                            <img src="{{ url('imgs/brands/', $brand->img) }}" class="current-brand-img shadow-lg" />
                        @else
                            <img src="{{ url('imgs/brands/avatar1.png') }}" class="current-brand-img shadow-lg" />
                        @endif
                    </div>
                    
                    <form action="{{ route('brands.update_image', $brand->brand_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="salla-file-input w-100">
                                <input type="file" name="imges" onchange="this.parentElement.querySelector('.file-name').textContent = this.files[0].name">
                                <i class="fas fa-cloud-upload-alt mb-2 fa-2x"></i>
                                <div class="file-name small text-white-50">اختر صورة جديدة...</div>
                            </label>
                        </div>
                        <button type="submit" class="btn-salla w-100 py-2">
                             تحديث الصورة <i class="fas fa-sync-alt ms-2 small"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Main Data Section -->
            <div class="col-md-8 mb-4">
                <div class="salla-card p-4">
                    <form action="{{ route('brands.update', $brand->brand_id) }}" method="post">
                        @csrf
                        @method('PUT')
                        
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
                            <!-- Category Selection -->
                            <div class="col-12 mb-4">
                                <label for="cat_id" class="salla-label">القسم المرتبط <span class="text-danger">*</span></label>
                                <select name="cat_id" id="cat_id" class="salla-select w-100" required>
                                    @foreach ($brands as $b)
                                        <option value="{{ $b->brand_id }}" {{ $brand->brand_id == $b->brand_id ? 'selected' : '' }}>{{ $b->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <hr class="border-gold-soft opacity-25 mb-4">

                            <!-- SEO Fields -->
                            <div class="col-md-6 mb-3">
                                <label for="uname" class="salla-label">العنوان في جوجل (Meta Title) <span class="text-danger">*</span></label>
                                <input type="text" id="uname" name="title" required class="salla-input w-100" placeholder="Meta Title" minlength="55" maxlength="70" value="{{ $brand->title }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="url" class="salla-label">الرابط الفريد (Slug) <span class="text-danger">*</span></label>
                                <input name="url" id="url" type="text" class="salla-input w-100" placeholder="brand-slug" value="{{ $brand->url }}" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="kyword" class="salla-label">الكلمات المفتاحية (Meta Keywords)</label>
                                <input name="kyword" id="kyword" type="text" class="salla-input w-100" placeholder="keywords" value="{{ $brand->kyword }}">
                            </div>

                            <div class="col-12 mb-3">
                                <label for="describe" class="salla-label">الوصف في جوجل (Meta Description) <span class="text-danger">*</span></label>
                                <textarea name="describe" id="describe" required class="salla-textarea w-100" rows="3" minlength="145" maxlength="165">{{ $brand->describe }}</textarea>
                            </div>

                            <hr class="border-gold-soft opacity-25 mt-2 mb-4">

                            <!-- Website Content -->
                            <div class="col-12 mb-4">
                                <label for="name" class="salla-label">الاسم في الموقع <span class="text-danger">*</span></label>
                                <input name="name" id="name" type="text" class="salla-input w-100" placeholder="اسم الماركة" value="{{ $brand->name }}" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="salla-label mb-3">محتوى الماركة / الوصف التفصيلي</label>
                                
                                {{-- Simple Custom Editor UI --}}
                                <div class="custom-editor-toolbar d-flex flex-wrap align-items-center gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <label class="small text-white-50 m-0">الخط:</label>
                                        <select id="fontsize" class="salla-select py-1 px-2 small bg-dark" style="width: 80px;">
                                            @for($i=12; $i<=40; $i+=2)
                                                <option value="{{$i}}px" {{$i==16 ? 'selected' : ''}}>{{$i}}px</option>
                                            @endfor
                                        </select>
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <label class="small text-white-50 m-0">اللون:</label>
                                        <input type="color" id="fontcolor" value="#aa8318" class="border-0 bg-transparent" style="width: 30px; height: 30px; cursor: pointer;">
                                    </div>

                                    <div class="d-flex align-items-center gap-2">
                                        <label class="small text-white-50 m-0">العنوان:</label>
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
                                        <button type="button" class="btn btn-gold btn-sm py-1 px-3" style="background: #aa8318; color: #000; font-weight: bold;" onclick="applyFormatting('apply')">تطبيق</button>
                                    </div>

                                    <div class="d-flex align-items-center gap-2 border-start border-gold-soft ps-3">
                                        <select id="emojiSelect" class="salla-select py-1 px-2 small bg-dark" style="width: 60px;">
                                            <option value="😊">😊</option>
                                            <option value="😃">😃</option>
                                            <option value="😄">😄</option>
                                            <option value="🎉">🎉</option>
                                            <option value="✨">✨</option>
                                        </select>
                                        <button type="button" class="btn btn-dark btn-sm border-gold-soft" onclick="applyFormatting('emoji')"><i class="far fa-smile"></i></button>
                                    </div>
                                </div>

                                <textarea id="editor" name="text" required class="salla-textarea w-100" placeholder="اكتب محتوى الماركة هنا...">{{ $brand->text }}</textarea>
                            </div>

                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn-salla px-5 py-3 fw-bold">
                                    <i class="fas fa-save me-2"></i> حفظ التغييرات 
                                </button>
                            </div>
                        </div>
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
            editor.focus();
        }
    </script>
@endsection
