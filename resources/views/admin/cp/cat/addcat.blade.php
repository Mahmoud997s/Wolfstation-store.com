@extends('layouts.admin')

@section('title')
    إضافة قسم رئيسي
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
            min-height: 400px;
        }
        .char-count {
            font-size: 0.75rem;
            margin-top: 5px;
            transition: color 0.3s ease;
        }
        .char-count.warning { color: #ffc107; }
        .char-count.danger { color: #dc3545; }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-plus-circle me-3 text-gold"></i>
            <div>
                <span>إضافة قسم رئيسي جديد</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إنشاء تصنيف رئيسي جديد وتخصيص بيانات الـ SEO والمحتوى</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('cats.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4 mx-auto" style="max-width: 1000px;">
        <form class="form-signin" action="{{ route('cats.store') }}" method="post">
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
                <!-- Basic Info Section -->
                <div class="col-md-6 mb-4">
                    <label for="home_id" class="salla-label">الموقع التابع له <span class="text-danger">*</span></label>
                    <select name="home_id" id="home_id" class="salla-select w-100" required>
                        @foreach ($homes as $home)
                            <option value="{{ $home->home_id }}">{{ $home->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="name" class="salla-label">الاسم في الموقع <span class="text-danger">*</span></label>
                    <input name="name" id="name" type="text" class="salla-input w-100" placeholder="اسم القسم الرئيسي" required>
                </div>

                <hr class="border-gold-soft opacity-25 mb-4">

                <!-- SEO Section -->
                <div class="col-md-6 mb-3">
                    <label for="title" class="salla-label">العنوان في جوجل (Meta Title) <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" required class="salla-input w-100" placeholder="Meta Title" minlength="55" maxlength="70">
                    <div class="char-count text-white-50" id="title-count">0/70</div>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="url" class="salla-label">الرابط الفريد (Slug) <span class="text-danger">*</span></label>
                    <input name="url" id="url" type="text" class="salla-input w-100" placeholder="slug-path" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="kyword" class="salla-label">الكلمات المفتاحية (Meta Keywords)</label>
                    <input name="kyword" id="kyword" type="text" class="salla-input w-100" placeholder="word1, word2, ...">
                </div>

                <div class="col-12 mb-3">
                    <label for="describe" class="salla-label">الوصف في جوجل (Meta Description) <span class="text-danger">*</span></label>
                    <textarea name="describe" id="describe" required class="salla-textarea w-100" rows="3" placeholder="وصف موجز لمحركات البحث..." minlength="145" maxlength="165"></textarea>
                    <div class="char-count text-white-50" id="describe-count">0/165</div>
                </div>

                <hr class="border-gold-soft opacity-25 mt-2 mb-4">

                <!-- Content Section -->
                <div class="col-12 mb-3">
                    <label class="salla-label mb-3">الوصف التفصيلي / المحتوى</label>
                    
                    {{-- Premium Custom Editor UI --}}
                    <div class="custom-editor-toolbar d-flex flex-wrap align-items-center gap-3 text-gold">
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
                                <option value="h2" selected>H2</option>
                                <option value="h3">H3</option>
                                <option value="h4">H4</option>
                            </select>
                        </div>

                        <div class="d-flex gap-1 border-start border-gold-soft ps-3 ms-2">
                            <button type="button" class="btn btn-dark btn-sm border-gold-soft py-1 px-3" onclick="applyFormatting('paragraph')">P</button>
                            <button type="button" class="btn btn-dark btn-sm border-gold-soft py-1 px-3" onclick="applyFormatting('link')"><i class="fas fa-link small"></i></button>
                            <button type="button" class="btn btn-gold btn-sm px-3" style="background: #aa8318; color: #000; font-weight: bold;" onclick="applyFormatting('apply')">تطبيق</button>
                        </div>

                        <div class="d-flex align-items-center gap-2 border-start border-gold-soft ps-3">
                            <select id="emojiSelect" class="salla-select py-1 px-2 small bg-dark" style="width: 60px;">
                                <option value="😊">😊</option>
                                <option value="😃">😃</option>
                                <option value="🎉">🎉</option>
                                <option value="✨">✨</option>
                            </select>
                            <button type="button" class="btn btn-dark btn-sm border-gold-soft" onclick="applyFormatting('emoji')"><i class="far fa-smile"></i></button>
                        </div>
                    </div>

                    <textarea id="editor" name="text" required class="salla-textarea w-100" placeholder="اكتب وصف القسم هنا..." rows="10"></textarea>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn-salla w-100 py-3 fw-bold fs-5">
                        <i class="fas fa-save me-2"></i> حفظ القسم الرئيسي 
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.getElementById('title');
            const describeInput = document.getElementById('describe');
            const nameInput = document.getElementById('name');
            const urlInput = document.getElementById('url');
            const editor = document.getElementById('editor');

            // Character Counters logic
            function updateCounters() {
                const tl = titleInput.value.length;
                const dl = describeInput.value.length;
                
                document.getElementById('title-count').textContent = `${tl}/70`;
                document.getElementById('title-count').className = 'char-count ' + (tl > 70 ? 'danger' : (tl > 60 ? 'warning' : 'text-white-50'));
                
                document.getElementById('describe-count').textContent = `${dl}/165`;
                document.getElementById('describe-count').className = 'char-count ' + (dl > 165 ? 'danger' : (dl > 150 ? 'warning' : 'text-white-50'));
            }

            titleInput.addEventListener('input', updateCounters);
            describeInput.addEventListener('input', updateCounters);

            // Slug Generator
            nameInput.addEventListener('blur', function() {
                if (!urlInput.value && nameInput.value) {
                    const slug = nameInput.value.toLowerCase().trim()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/[\s_-]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                    urlInput.value = slug;
                }
            });

            // Auto-save draft
            editor.addEventListener('input', () => {
                localStorage.setItem('cat_add_draft', editor.value);
            });

            const savedDraft = localStorage.getItem('cat_add_draft');
            if (savedDraft && !editor.value) {
                if(confirm('توجد مسودة محفوظة، هل تريد استعادتها؟')) {
                    editor.value = savedDraft;
                }
            }
        });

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
                        replacement = `<a href="${url}" style="font-size: ${fontSize}; color: ${fontColor};" target="_blank">${selectedText}</a>`;
                    } else { return; }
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
