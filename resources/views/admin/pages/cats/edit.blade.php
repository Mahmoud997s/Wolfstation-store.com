@extends('layouts.admin')
@section('title')
    تعديل قسم
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-edit me-3 text-gold"></i>
            <span>تعديل قسم: {{ $cat->name }}</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.cats.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form class="form-signin" action="{{ route('admin.cats.update', $cat->cat_id) }}" method="post" id="catForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- رسائل الأخطاء -->
            @if ($errors->any())
                <div class="alert alert-salla-danger mb-4 p-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>يوجد أخطاء في المدخلات:</strong>
                    </div>
                    <ul class="mt-2 mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <!-- بيانات SEO -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-search"></i> بيانات محركات البحث (SEO)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="salla-label">العنوان في جوجل <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title', $cat->title) }}" required
                                    placeholder="اكتب العنوان هنا (يجب أن يكون بين 55 و 70 حرفاً)" minlength="55"
                                    maxlength="70">
                                @error('title')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="mt-2" style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                                    <div class="progress-bar" id="titleProgress" role="progressbar" style="width: 0%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1 text-white-50 small">
                                    <span><span id="titleCount">0</span>/70 حرفاً</span>
                                    <span id="titleStatus"></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="describe" class="salla-label">الوصف في جوجل <span class="text-danger">*</span></label>
                                <textarea class="salla-textarea w-100 @error('describe') is-invalid @enderror" id="describe" name="describe" rows="3"
                                    required placeholder="اكتب الوصف هنا (يجب أن يكون بين 145 و 165 حرفاً)" minlength="145" maxlength="165">{{ old('describe', $cat->describe) }}</textarea>
                                @error('describe')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="mt-2" style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                                    <div class="progress-bar" id="describeProgress" role="progressbar" style="width: 0%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1 text-white-50 small">
                                    <span><span id="describeCount">0</span>/165 حرفاً</span>
                                    <span id="describeStatus"></span>
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="kyword" class="salla-label">الكلمات المفتاحية <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('kyword') is-invalid @enderror"
                                    id="kyword" name="kyword" value="{{ old('kyword', $cat->kyword) }}" required
                                    placeholder="مثال: كلمة1, كلمة2, كلمة3">
                                @error('kyword')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-white-50 small">افصل الكلمات بفواصل</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بيانات الموقع -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-sitemap"></i> بيانات القسم (Site Data)</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="home_id" class="salla-label">الموقع <span class="text-danger">*</span></label>
                                <select name="home_id" id="home_id" class="salla-select w-100">
                                    @foreach ($homes as $home)
                                        <option value="{{ $home->id }}" {{ $cat->home_id == $home->id ? 'selected' : '' }}>{{ $home->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="name" class="salla-label">اسم القسم في الموقع <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $cat->name) }}" required
                                    placeholder="أدخل اسم القسم">
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="url" class="salla-label">الرابط (URL) <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('url') is-invalid @enderror"
                                    id="url" name="url" value="{{ old('url', $cat->url) }}" required
                                    placeholder="مثال: category-name">
                                @error('url')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- صورة القسم -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-image"></i> صورة القسم</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="img" class="salla-label">تغيير صورة القسم</label>
                                <input type="file" class="salla-input w-100 @error('img') is-invalid @enderror"
                                    id="img" name="img" accept="image/*">
                                @error('img')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-white-50 small">الصيغ المدعومة: JPG, PNG, WEBP (أقصى حجم: 2MB) - اتركه فارغاً للاحتفاظ بالصورة الحالية</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                @if($cat->img)
                                    <div class="text-center p-3" style="background: rgba(0,0,0,0.2); border-radius: 12px; border: 1px dashed rgba(212,175,55,0.3);">
                                        <p class="text-white-50 small mb-2">الصورة الحالية:</p>
                                        <img src="{{ url('imgs/cats', $cat->img) }}" alt="{{ $cat->name }}" style="max-height: 180px; max-width: 100%; border-radius: 8px;" id="currentImg">
                                        <div class="mt-2">
                                            <label class="d-flex align-items-center justify-content-center gap-2 text-danger" style="cursor: pointer;">
                                                <input type="checkbox" name="delete_img" value="1" id="deleteImgCheck" 
                                                    style="width: 18px; height: 18px; accent-color: #dc3545;">
                                                <span class="small"><i class="fas fa-trash-alt me-1"></i> حذف الصورة الحالية</span>
                                            </label>
                                        </div>
                                    </div>
                                @endif
                                <div id="imgPreview" class="d-none text-center p-3 mt-2" style="background: rgba(0,0,0,0.2); border-radius: 12px; border: 1px dashed rgba(212,175,55,0.3);">
                                    <p class="text-white-50 small mb-2">الصورة الجديدة:</p>
                                    <img id="imgPreviewSrc" src="" alt="معاينة" style="max-height: 180px; max-width: 100%; border-radius: 8px;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Editor Section -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-edit"></i> محتوى القسم</h5>
                        <div class="mb-4 p-3 border border-dark rounded bg-dark bg-opacity-25">
                            <div class="row align-items-end">
                                <div class="col-md-3 mb-3">
                                    <label class="salla-label small text-white-50">حجم الخط</label>
                                    <select id="fontsize" class="salla-select w-100 py-1 px-2 small">
                                        <option value="12px">12px</option>
                                        <option value="14px">14px</option>
                                        <option value="16px">16px</option>
                                        <option value="18px" selected>18px</option>
                                        <option value="20px">20px</option>
                                        <option value="22px">22px</option>
                                        <option value="24px">24px</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="salla-label small text-white-50">اللون</label>
                                    <input type="color" id="fontcolor" class="form-control form-control-color w-100 bg-transparent border-0" value="#ffffff" style="height: 38px;">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="salla-label small text-white-50">نوع العنوان</label>
                                    <select id="header" class="salla-select w-100 py-1 px-2 small">
                                        <option value="h1">h1 - عنوان رئيسي</option>
                                        <option value="h2">h2 - عنوان فرعي</option>
                                        <option value="h3" selected>h3 - عنوان فرعي</option>
                                        <option value="h4">h4 - عنوان فرعي</option>
                                        <option value="h5">h5 - عنوان فرعي</option>
                                        <option value="h6">h6 - عنوان فرعي</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="salla-label small text-white-50">الإيموجيات</label>
                                    <div class="d-flex gap-1">
                                        <select id="emojiSelect" class="salla-select flex-grow-1 py-1 px-2 small">
                                            <option value="😊">😊 ابتسامة</option>
                                            <option value="😃">😃 سعادة</option>
                                            <option value="😄">😄 ضحك</option>
                                            <option value="😁">😁 مرح</option>
                                            <option value="😆">😆 ضحك بصوت</option>
                                            <option value="😉">😉 غمزة</option>
                                            <option value="🎉">🎉 احتفال</option>
                                        </select>
                                        <button type="button" class="btn-salla-sm px-2" onclick="applyFormatting('emoji')">إضافة</button>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <button type="button" class="btn-salla-sm" onclick="applyFormatting('paragraph')"><i class="fas fa-paragraph me-1"></i> فقرة</button>
                                <button type="button" class="btn-salla-sm" onclick="applyFormatting('link')"><i class="fas fa-link me-1"></i> رابط</button>
                                <button type="button" class="btn-salla-sm" onclick="applyFormatting('apply')"><i class="fas fa-heading me-1"></i> تطبيق النمط</button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editor" class="salla-label">محتوى القسم <span class="text-danger">*</span></label>
                            <textarea class="salla-textarea w-100 @error('text') is-invalid @enderror" id="editor" name="text" rows="12"
                                placeholder="اكتب محتوى القسم هنا ...">{{ old('text', $cat->text) }}</textarea>
                            @error('text')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-dark gap-3">
                    <div class="form-check custom-checkbox-salla">
                        <input class="px-checkbox" type="checkbox" id="confirmData" required>
                        <label class="text-white-50 small ms-2" for="confirmData">
                            أؤكد أن جميع البيانات صحيحة واكتملت المراجعة
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.cats.index') }}" class="btn-salla-danger text-decoration-none d-flex align-items-center">
                            <i class="fas fa-times me-2"></i> إلغاء
                        </a>
                        <button type="submit" class="btn-salla px-5 fw-bold">
                            <i class="fas fa-save me-2"></i> تحديث القسم
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // متابعة عدد الأحرف للعنوان
        const titleInput = document.getElementById('title');
        const titleCount = document.getElementById('titleCount');
        const titleProgress = document.getElementById('titleProgress');
        const titleStatus = document.getElementById('titleStatus');

        titleInput.addEventListener('input', function() {
            const length = this.value.length;
            titleCount.textContent = length;

            // حساب النسبة المئوية
            const percentage = (length / 70) * 100;
            titleProgress.style.width = `${Math.min(percentage, 100)}%`;

            // تحديث اللون والحالة
            if (length < 55) {
                titleProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                titleStatus.innerHTML = '<span class="text-danger ms-2"><i class="fas fa-times-circle me-1"></i>قصير جداً</span>';
            } else if (length > 70) {
                titleProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                titleStatus.innerHTML = '<span class="text-danger ms-2"><i class="fas fa-exclamation-circle me-1"></i>طويل جداً</span>';
            } else {
                titleProgress.style.backgroundColor = 'var(--salla-gold, #aa8318)';
                titleStatus.innerHTML = '<span class="text-gold ms-2"><i class="fas fa-check-circle me-1"></i>ممتاز</span>';
            }
        });

        // متابعة عدد الأحرف للوصف
        const describeInput = document.getElementById('describe');
        const describeCount = document.getElementById('describeCount');
        const describeProgress = document.getElementById('describeProgress');
        const describeStatus = document.getElementById('describeStatus');

        describeInput.addEventListener('input', function() {
            const length = this.value.length;
            describeCount.textContent = length;

            // حساب النسبة المئوية
            const percentage = (length / 165) * 100;
            describeProgress.style.width = `${Math.min(percentage, 100)}%`;

            // تحديث اللون والحالة
            if (length < 145) {
                describeProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                describeStatus.innerHTML = '<span class="text-danger ms-2"><i class="fas fa-times-circle me-1"></i>قصير جداً</span>';
            } else if (length > 165) {
                describeProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                describeStatus.innerHTML = '<span class="text-danger ms-2"><i class="fas fa-exclamation-circle me-1"></i>طويل جداً</span>';
            } else {
                describeProgress.style.backgroundColor = 'var(--salla-gold, #aa8318)';
                describeStatus.innerHTML = '<span class="text-gold ms-2"><i class="fas fa-check-circle me-1"></i>ممتاز</span>';
            }
        });

        // تفعيل العدادات عند التحميل
        titleInput.dispatchEvent(new Event('input'));
        describeInput.dispatchEvent(new Event('input'));

        // URL slug generator from name
        const nameInput = document.getElementById('name');
        const urlInput = document.getElementById('url');

        nameInput.addEventListener('blur', function() {
            if (!urlInput.value && nameInput.value) {
                const slug = nameInput.value
                    .toLowerCase()
                    .replace(/[^\w\u0600-\u06FF\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/--+/g, '-')
                    .trim();
                urlInput.value = slug;
            }
        });

        // دالة التنسيق
        function applyFormatting(type) {
            const editor = document.getElementById('editor');
            const header = document.getElementById('header').value;
            const fontSize = document.getElementById('fontsize').value;
            const fontColor = document.getElementById('fontcolor').value;
            const selectedText = editor.value.substring(editor.selectionStart, editor.selectionEnd);
            let replacement = '';

            const startPos = editor.selectionStart;
            const endPos = editor.selectionEnd;

            switch (type) {
                case 'paragraph':
                    replacement = `<p style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</p>`;
                    break;
                case 'link':
                    const url = prompt('الرجاء إدخال الرابط:', 'http://');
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
                    replacement = `${selectedText}${emoji}`;
                    break;
                default:
                    return;
            }

            const newText = editor.value.substring(0, startPos) + replacement + editor.value.substring(endPos);
            editor.value = newText;

            const newCursorPos = startPos + replacement.length;
            editor.setSelectionRange(newCursorPos, newCursorPos);
            editor.focus();
        }

        // التحقق قبل الإرسال
        document.getElementById('catForm').addEventListener('submit', function(e) {
            const title = document.getElementById('title');
            const describe = document.getElementById('describe');
            const name = document.getElementById('name');
            const confirmCheck = document.getElementById('confirmData');

            if (!name.value.trim()) {
                e.preventDefault();
                alert('يرجى إدخال اسم القسم');
                name.focus();
                return false;
            }

            if (title.value.length < 55 || title.value.length > 70) {
                e.preventDefault();
                alert('يرجى التأكد من أن العنوان بين 55 و 70 حرفاً');
                title.focus();
                return false;
            }

            if (describe.value.length < 145 || describe.value.length > 165) {
                e.preventDefault();
                alert('يرجى التأكد من أن الوصف بين 145 و 165 حرفاً');
                describe.focus();
                return false;
            }

            if (!confirmCheck.checked) {
                e.preventDefault();
                alert('يرجى تأكيد صحة البيانات قبل الإرسال');
                confirmCheck.focus();
                return false;
            }

            return true;
        });
        // معاينة الصورة الجديدة
        document.getElementById('img').addEventListener('change', function(e) {
            const preview = document.getElementById('imgPreview');
            const previewImg = document.getElementById('imgPreviewSrc');
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    previewImg.src = ev.target.result;
                    preview.classList.remove('d-none');
                };
                reader.readAsDataURL(e.target.files[0]);
            } else {
                preview.classList.add('d-none');
            }
        });
    </script>
@endsection
