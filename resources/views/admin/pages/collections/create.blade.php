@extends('layouts.admin')
@section('title')
    إضافة مجموعة جديدة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-plus-circle me-3 text-gold"></i>
            <span>إضافة مجموعة جديدة</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.collections.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form action="{{ route('admin.collections.store') }}" method="POST" id="collectionForm">
            @csrf

            <!-- رسائل الأخطاء -->
            @if ($errors->any())
                <div class="alert alert-salla-danger mb-4 p-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>حدثت الأخطاء التالية:</strong>
                    </div>
                    <ul class="mt-2 mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

                <!-- بيانات SEO -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-search"></i> بيانات محركات البحث (SEO)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="salla-label">العنوان في جوجل <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title') }}" required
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
                                    required placeholder="اكتب الوصف هنا (يجب أن يكون بين 145 و 165 حرفاً)" minlength="145" maxlength="165">{{ old('describe') }}</textarea>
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

                            <div class="col-md-6 mb-3">
                                <label for="kyword" class="salla-label">الكلمات المفتاحية <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('kyword') is-invalid @enderror"
                                    id="kyword" name="kyword" value="{{ old('kyword') }}" required
                                    placeholder="أدخل الكلمات المفتاحية مفصولة بفواصل">
                                @error('kyword')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="url" class="salla-label">الرابط (URL) <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('url') is-invalid @enderror"
                                    id="url" name="url" value="{{ old('url') }}" required
                                    placeholder="أدخل الرابط (URL)">
                                @error('url')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Web Data Section -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-sitemap"></i> بيانات الموقع</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="salla-label">اسم المجموعة في الموقع <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" required
                                    placeholder="اسم المجموعة كما سيظهر في الموقع">
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="cost" class="salla-label">التكلفة</label>
                                <input type="text" class="salla-input w-100 @error('cost') is-invalid @enderror"
                                    id="cost" name="cost" value="{{ old('cost') }}"
                                    placeholder="مثال: 100">
                                @error('cost')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="le" class="salla-label">LE</label>
                                <input type="text" class="salla-input w-100 @error('le') is-invalid @enderror"
                                    id="le" name="le" value="{{ old('le') }}"
                                    placeholder="مثال: 50">
                                @error('le')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Editor Section -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-edit"></i> محتوى المجموعة</h5>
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
                                <div class="col-12">
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn-salla-sm" onclick="applyFormatting('paragraph')"><i class="fas fa-paragraph me-1"></i> فقرة</button>
                                        <button type="button" class="btn-salla-sm" onclick="applyFormatting('link')"><i class="fas fa-link me-1"></i> رابط</button>
                                        <button type="button" class="btn-salla-sm" onclick="applyFormatting('apply')"><i class="fas fa-heading me-1"></i> تطبيق النمط</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- منطقة النص -->
                        <div class="mb-3">
                            <label for="editor" class="salla-label">محتوى المجموعة <span class="text-danger">*</span></label>
                            <textarea class="salla-textarea w-100 @error('text') is-invalid @enderror" id="editor" name="text" rows="12"
                                placeholder="اكتب محتوى المجموعة هنا ...">{{ old('text') }}</textarea>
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
                        <button type="reset" class="btn-salla-danger">
                            <i class="fas fa-redo me-2"></i> إعادة تعيين
                        </button>
                        <button type="submit" class="btn-salla px-5 fw-bold">
                            <i class="fas fa-save me-2"></i> حفظ المجموعة
                        </button>
                    </div>
                </div>
            </form>
        </div>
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
            titleProgress.style.width = `${percentage}%`;

            // تحديث اللون والحالة
            if (length < 55) {
                titleProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                titleStatus.innerHTML =
                    '<span class="text-danger ms-2"><i class="fas fa-times-circle me-1"></i>قصير جداً</span>';
            } else if (length > 70) {
                titleProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                titleStatus.innerHTML =
                    '<span class="text-danger ms-2"><i class="fas fa-exclamation-circle me-1"></i>طويل جداً</span>';
            } else {
                titleProgress.style.backgroundColor = 'var(--salla-gold, #aa8318)';
                titleStatus.innerHTML =
                    '<span class="text-gold ms-2"><i class="fas fa-check-circle me-1"></i>ممتاز</span>';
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
            describeProgress.style.width = `${percentage}%`;

            // تحديث اللون والحالة
            if (length < 145) {
                describeProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                describeStatus.innerHTML =
                    '<span class="text-danger ms-2"><i class="fas fa-times-circle me-1"></i>قصير جداً</span>';
            } else if (length > 165) {
                describeProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                describeStatus.innerHTML =
                    '<span class="text-danger ms-2"><i class="fas fa-exclamation-circle me-1"></i>طويل جداً</span>';
            } else {
                describeProgress.style.backgroundColor = 'var(--salla-gold, #aa8318)';
                describeStatus.innerHTML =
                    '<span class="text-gold ms-2"><i class="fas fa-check-circle me-1"></i>ممتاز</span>';
            }
        });

        // تفعيل عدادات الأحرف عند التحميل
        titleInput.dispatchEvent(new Event('input'));
        describeInput.dispatchEvent(new Event('input'));

        // دالة التنسيق
        function applyFormatting(type) {
            const editor = document.getElementById('editor');
            const header = document.getElementById('header').value;
            const fontSize = document.getElementById('fontsize').value;
            const fontColor = document.getElementById('fontcolor').value;
            const selectedText = editor.value.substring(editor.selectionStart, editor.selectionEnd);
            let replacement = '';

            // الحصول على الموضع الحالي للبدء والنهاية
            const startPos = editor.selectionStart;
            const endPos = editor.selectionEnd;

            switch (type) {
                case 'paragraph':
                    replacement = `<p style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</p>`;
                    break;
                case 'link':
                    const url = prompt('رجاءً أدخل الرابط:', 'http://');
                    if (url !== null && url !== '') {
                        replacement =
                            `<a href="${url}" style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</a>`;
                    } else {
                        return;
                    }
                    break;
                case 'apply':
                    replacement =
                        `<${header} style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</${header}>`;
                    break;
                case 'emoji':
                    const emoji = document.getElementById('emojiSelect').value;
                    replacement = `${selectedText}${emoji}`;
                    break;
                default:
                    return;
            }

            // استبدال النص المحدد
            const newText = editor.value.substring(0, startPos) + replacement +
                editor.value.substring(endPos);
            editor.value = newText;

            // إعادة وضع المؤشر بعد النص المضاف
            const newCursorPos = startPos + replacement.length;
            editor.setSelectionRange(newCursorPos, newCursorPos);
            editor.focus();

            // عرض رسالة نجاح
            showToast('تم تطبيق التنسيق بنجاح', 'success');
        }

        // دالة لعرض الرسائل المؤقتة
        function showToast(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.setAttribute('role', 'alert');
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;

            document.body.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();

            toast.addEventListener('hidden.bs.toast', function() {
                document.body.removeChild(toast);
            });
        }

        // التحقق قبل الإرسال
        document.getElementById('collectionForm').addEventListener('submit', function(e) {
            const title = document.getElementById('title');
            const describe = document.getElementById('describe');
            const confirmCheck = document.getElementById('confirmData');

            // التحقق من العنوان
            const titleLength = title.value.length;
            if (titleLength < 55 || titleLength > 70) {
                e.preventDefault();
                showToast('يرجى التأكد من أن العنوان بين 55 و 70 حرفاً', 'danger');
                title.focus();
                return false;
            }

            // التحقق من الوصف
            const describeLength = describe.value.length;
            if (describeLength < 145 || describeLength > 165) {
                e.preventDefault();
                showToast('يرجى التأكد من أن الوصف بين 145 و 165 حرفاً', 'danger');
                describe.focus();
                return false;
            }

            // التحقق من التأكيد
            if (!confirmCheck.checked) {
                e.preventDefault();
                showToast('يرجى تأكيد صحة البيانات قبل الإرسال', 'warning');
                confirmCheck.focus();
                return false;
            }

            return true;
        });

        // إضافة تأثير عند التركيز على الحقول
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('border-primary', 'shadow-sm');
            });

            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('border-primary', 'shadow-sm');
            });
        });
    </script>
@endsection
