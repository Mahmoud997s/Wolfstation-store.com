@extends('layouts.admin')

@section('title')
    تعديل المنتج
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editor.note-frame {
            border: 1px solid rgba(170, 131, 24, 0.2) !important;
            background: rgba(255, 255, 255, 0.02) !important;
            border-radius: 8px !important;
            overflow: hidden;
        }
        .note-toolbar {
            background: rgba(170, 131, 24, 0.05) !important;
            border-bottom: 1px solid rgba(170, 131, 24, 0.1) !important;
        }
        .note-btn {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
        }
        .note-editable {
            background: transparent !important;
            color: #fff !important;
        }
        .note-placeholder {
            color: rgba(255, 255, 255, 0.3) !important;
        }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-edit me-3 text-gold"></i>
            <span>تعديل المنتج: {{ $post->name }}</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.posts.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form action="{{ route('admin.posts.update', $post->post_id) }}" method="post" id="productForm" enctype="multipart/form-data">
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
                <!-- قسم التصنيف -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-folder"></i> التصنيف</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cat_id" class="salla-label">القسم الرئيسي <span class="text-danger">*</span></label>
                                <select class="salla-select w-100 @error('cat_id') is-invalid @enderror" id="cat_id" name="cat_id" required>
                                    <option value="">اختر القسم...</option>
                                    @foreach ($cats as $cat)
                                        <option value="{{ $cat->cat_id }}"
                                            {{ (old('cat_id') ?? ($post->bab && $post->bab->category ? $post->bab->category->cat_id : '')) == $cat->cat_id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('cat_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-white-50 small mt-1">اختر القسم الرئيسي أولاً لظهور الأقسام الفرعية</div>
                            </div>

                            <div class="col-md-6 mb-3" id="bab_container">
                                <label for="bab_select" class="salla-label">القسم الفرعي <span class="text-danger">*</span></label>
                                <select class="salla-select w-100 @error('bab_id') is-invalid @enderror" id="bab_select" name="bab_id" required>
                                    <option value="">اختر القسم الفرعي...</option>
                                    @foreach ($babs as $bab)
                                        <option value="{{ $bab->bab_id }}" data-cat-id="{{ $bab->cat_id }}"
                                            {{ (old('bab_id') ?? $post->bab_id) == $bab->bab_id ? 'selected' : '' }}>
                                            {{ $bab->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="noBabsMessage" style="display: none;">
                                    <div class="alert alert-salla-info mb-0 py-2">
                                        <i class="fas fa-info-circle me-2"></i> لا توجد أقسام فرعية لهذا القسم
                                    </div>
                                </div>
                                @error('bab_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بيانات SEO -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-search"></i> بيانات محركات البحث (SEO)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="salla-label">العنوان في جوجل <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title', $post->title) }}" required
                                    placeholder="اكتب العنوان هنا (55-70 حرفاً)" minlength="55" maxlength="70">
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
                                    required placeholder="اكتب الوصف هنا (145-165 حرفاً)" minlength="145" maxlength="165">{{ old('describe', $post->describe) }}</textarea>
                                <div class="mt-2" style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                                    <div class="progress-bar" id="descProgress" role="progressbar" style="width: 0%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1 text-white-50 small">
                                    <span><span id="descCount">0</span>/165 حرفاً</span>
                                    <span id="descStatus"></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kyword" class="salla-label">الكلمات المفتاحية (Keywords) <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('kyword') is-invalid @enderror"
                                    id="kyword" name="kyword" value="{{ old('kyword', $post->kyword) }}" required
                                    placeholder="كلمات مفتاحية مفصولة بفاصلة">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="url" class="salla-label">رابط المنتج (URL Slug) <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('url') is-invalid @enderror"
                                    id="url" name="url" value="{{ old('url', $post->url) }}" required
                                    placeholder="مثال: example-product-name">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- المحتوى والبيانات الرئيسية -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-file-alt"></i> محتوى المنتج</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="salla-label">اسم المنتج في الموقع <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $post->name) }}" required
                                    placeholder="أدخل اسم المنتج">
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="old_price" class="salla-label">السعر قبل الخصم ($)</label>
                                <input type="number" step="0.01" min="0" class="salla-input w-100 @error('old_price') is-invalid @enderror"
                                    id="old_price" name="old_price" value="{{ old('old_price', $post->old_price) }}"
                                    placeholder="اختياري">
                                @error('old_price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="le" class="salla-label">السعر بعد الخصم ($) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="salla-input w-100 @error('le') is-invalid @enderror"
                                    id="le" name="le" value="{{ old('le', $post->le) }}" required
                                    placeholder="السعر الحالي">
                                @error('le')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="ask" class="salla-label">وصف المنتج للكرت (اختياري)</label>
                                <input type="text" class="salla-input w-100"
                                    id="ask" name="ask" value="{{ old('ask', $post->ask) }}"
                                    placeholder="وصف صغير يظهر تحت اسم المنتج">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="sales_count" class="salla-label">عدد مرات الشراء (وهمي)</label>
                                <input type="number" min="0" class="salla-input w-100"
                                    id="sales_count" name="sales_count" value="{{ old('sales_count', $post->sales_count) }}"
                                    placeholder="مثال: 150">
                            </div>

                            <div class="col-md-6 mb-3 d-flex align-items-center gap-4 pt-4">
                                <div class="form-check form-switch custom-switch-salla">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                        value="1" {{ old('is_active', $post->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label text-white-50" for="is_active">تفعيل المنتج (متاح للبيع)</label>
                                </div>
                                
                                <div class="form-check form-switch custom-switch-salla">
                                    <input class="form-check-input" type="checkbox" id="is_best_seller" name="is_best_seller" 
                                        value="1" {{ old('is_best_seller', $post->is_best_seller) ? 'checked' : '' }}>
                                    <label class="form-check-label text-white-50" for="is_best_seller">إضافة للمفضلة (الأكثر مبيعاً)</label>
                                </div>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="summernote" class="salla-label">الوصف التفصيلي <span class="text-danger">*</span></label>
                                <textarea id="summernote" name="text" class="@error('text') is-invalid @enderror">{{ old('text', $post->text) }}</textarea>
                                @error('text')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- الوسائط المتعددة -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-images"></i> الوسائط المتعددة</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">الصورة الرئيسية</label>
                                @if($post->img)
                                    <div class="mb-2 p-2" style="background: rgba(0,0,0,0.2); border-radius: 8px; border: 1px dashed rgba(212,175,55,0.3);">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ url('imgs/posts/' . $post->img) }}" alt="Main" class="rounded" style="max-height: 80px; max-width: 120px; object-fit: cover;">
                                            <div>
                                                <small class="text-white-50 d-block">الصورة الحالية</small>
                                                <label class="d-flex align-items-center gap-2 text-danger mt-1" style="cursor: pointer;">
                                                    <input type="checkbox" name="delete_img" value="1" style="width: 16px; height: 16px; accent-color: #dc3545;">
                                                    <span class="small"><i class="fas fa-trash-alt me-1"></i> حذف</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="salla-file-input">
                                    <input type="file" name="img" accept="image/*" id="imgInput">
                                    <label for="imgInput" class="w-100">
                                        <i class="fas fa-cloud-upload-alt me-2"></i>
                                        <span id="imgName">{{ $post->img ? 'تغيير الصورة الرئيسية...' : 'رفع صورة رئيسية...' }}</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="salla-label">صورة التفاصيل (Banner)</label>
                                @if($post->imgdes)
                                    <div class="mb-2 p-2" style="background: rgba(0,0,0,0.2); border-radius: 8px; border: 1px dashed rgba(212,175,55,0.3);">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ url('imgs/posts/' . $post->imgdes) }}" alt="Banner" class="rounded" style="max-height: 80px; max-width: 120px; object-fit: cover;">
                                            <div>
                                                <small class="text-white-50 d-block">البانر الحالي</small>
                                                <label class="d-flex align-items-center gap-2 text-danger mt-1" style="cursor: pointer;">
                                                    <input type="checkbox" name="delete_imgdes" value="1" style="width: 16px; height: 16px; accent-color: #dc3545;">
                                                    <span class="small"><i class="fas fa-trash-alt me-1"></i> حذف</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="salla-file-input">
                                    <input type="file" name="imgdes" accept="image/*" id="imgDesInput">
                                    <label for="imgDesInput" class="w-100">
                                        <i class="fas fa-image me-2"></i>
                                        <span id="imgDesName">{{ $post->imgdes ? 'تغيير صورة البانر...' : 'رفع صورة بانر...' }}</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="iframe" class="salla-label">كود Iframe 1 (يوتيوب/فيديو)</label>
                                <input type="text" class="salla-input w-100" id="iframe" name="iframe" value="{{ old('iframe', $post->iframe) }}" placeholder="أدخل كود iframe">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="iframe2" class="salla-label">كود Iframe 2</label>
                                <input type="text" class="salla-input w-100" id="iframe2" name="iframe2" value="{{ old('iframe2', $post->iframe2) }}" placeholder="أدخل كود iframe إضافي">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-dark gap-3">
                    <div class="form-check custom-checkbox-salla">
                        <input class="px-checkbox" type="checkbox" id="confirmData" required>
                        <label class="text-white-50 small ms-2" for="confirmData">
                            أؤكد أن جميع التعديلات صحيحة والمراجعة اكتملت
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.posts.index') }}" class="btn-salla-danger text-decoration-none d-flex align-items-center">
                            <i class="fas fa-times me-2"></i> إلغاء
                        </a>
                        <button type="submit" class="btn-salla px-5 fw-bold">
                            <i class="fas fa-save me-2"></i> حفظ التعديلات
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            // Summernote initialization with Salla Style
            $('#summernote').summernote({
                placeholder: 'اكتب الوصف التفصيلي للمنتج هنا...',
                tabsize: 2,
                height: 350,
                lang: 'ar-AR',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            // File input name update
            $('#imgInput').change(function() {
                $('#imgName').text(this.files[0].name);
            });
            $('#imgDesInput').change(function() {
                $('#imgDesName').text(this.files[0].name);
            });

            // Category Filtering
            const allBabsJson = @json($babs);
            const currentBabIdFromPost = "{{ $post->bab_id ?? '' }}";

            function updateBabs() {
                const catId = $('#cat_id').val();
                const babSelect = $('#bab_select');
                const noBabsMessage = $('#noBabsMessage');
                const babContainer = $('#bab_container');

                babSelect.hide().find('option:not([value=""])').remove();
                noBabsMessage.hide();

                if (catId) {
                    const filteredBabs = allBabsJson.filter(bab => bab.cat_id == catId);
                    
                    if (filteredBabs.length > 0) {
                        filteredBabs.forEach(bab => {
                            babSelect.append(`<option value="${bab.bab_id}" ${bab.bab_id == ({{ old('bab_id') ?? 'null' }} ?? currentBabIdFromPost) ? 'selected' : ''}>${bab.name}</option>`);
                        });
                        babSelect.show().attr('required', true);
                    } else {
                        noBabsMessage.show();
                        babSelect.attr('required', false);
                    }
                }
            }

            $('#cat_id').on('change', function() {
                updateBabs();
            });
            updateBabs();

            // SEO Counters & Progress Bars
            function updateSEO(inputSelector, countSelector, progressSelector, statusSelector, min, max) {
                const input = $(inputSelector);
                const count = $(countSelector);
                const progress = $(progressSelector);
                const status = $(statusSelector);

                input.on('input', function() {
                    const len = $(this).val().length;
                    count.text(len);

                    const percent = Math.min((len / max) * 100, 100);
                    progress.css('width', percent + '%');

                    if (len < min) {
                        progress.css('background', '#dc3545');
                        status.text('قصير جداً').css('color', '#dc3545');
                    } else if (len <= max) {
                        progress.css('background', '#aa8318');
                        status.text('مثالي').css('color', '#aa8318');
                    } else {
                        progress.css('background', '#dc3545');
                        status.text('طويل جداً').css('color', '#dc3545');
                    }
                });
                input.trigger('input');
            }

            updateSEO('#title', '#titleCount', '#titleProgress', '#titleStatus', 55, 70);
            updateSEO('#describe', '#descCount', '#descProgress', '#descStatus', 145, 165);
        });
    </script>
@endsection
