@extends('admin.cp.head')
@section('title')
    إضافة منتج جديد
@endsection
@section('head')
    <!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .custom-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            border: none;
        }

        .custom-card-header {
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            border-radius: 12px 12px 0 0 !important;
            padding: 15px 20px;
            font-weight: bold;
            color: #333;
            font-size: 1.1rem;
        }

        .form-control, .custom-select {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .custom-select:focus {
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
            border-color: #80bdff;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #0056b3, #007bff);
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }

        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-upload-wrapper input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            height: 100%;
        }

        .file-upload-box {
            border: 2px dashed #007bff;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            background: #f8fbff;
            color: #007bff;
            font-weight: 600;
            transition: background 0.3s;
        }

        .file-upload-box:hover {
            background: #e9f2ff;
        }
        
        .note-editor {
            border-radius: 8px !important;
            overflow: hidden;
        }
    </style>
@endsection
@section('app')

<div class="container-fluid py-4" dir="rtl">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-dark"><i class="fas fa-plus-circle text-primary me-2"></i> إضافة منتج جديد</h2>
            <p class="text-muted">املأ البيانات أدناه لإضافة منتج وتفعيله في المتجر</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" style="border-radius: 8px;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <!-- الجزء الأيمن (البيانات الأساسية والوصف) -->
            <div class="col-lg-8">
                <!-- Data Card -->
                <div class="card custom-card">
                    <div class="card-header custom-card-header">
                        <i class="fas fa-box-open me-2"></i> البيانات الأساسية للمنتج
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">اسم المنتج في الموقع (للعملاء) <span class="text-danger">*</span></label>
                                <input name="name" type="text" class="form-control" placeholder="مثال: اشتراك نتفليكس شهر" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">القسم الرئيسي <span class="text-danger">*</span></label>
                                <select onchange="showCustomer(this.value)" class="form-select custom-select" name="cat_id" required>
                                    <option value="" selected disabled>اختار القسم...</option>
                                    @foreach ($cats as $cat)
                                        <option value="{{ $cat->cat_id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12" id="txtHint">
                                <!-- سيتم جلب الأقسام الفرعية والماركات هنا عبر الـ AJAX -->
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">وصف المنتج في الموقع (مُنسق) <span class="text-danger">*</span></label>
                                <textarea id="summernote" name="text" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEO Card -->
                <div class="card custom-card">
                    <div class="card-header custom-card-header">
                        <i class="fas fa-search me-2"></i> إعدادات محركات البحث (SEO)
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">العنوان في محرك البحث (Google Title) <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" required placeholder="عنوان جذاب للبحث" maxlength="150" />
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">الوصف في محرك البحث (Meta Description) <span class="text-danger">*</span></label>
                                <textarea name="describe" required class="form-control" maxlength="1000" rows="3" placeholder="وصف موجز يظهر في نتائج بحث جوجل"></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الكلمات المفتاحية (Meta Keywords) <span class="text-danger">*</span></label>
                                <input name="kyword" type="text" class="form-control" placeholder="كلمة1, كلمة2, كلمة3" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">رابط مميز (URL Slug) <span class="text-danger">*</span></label>
                                <input name="url" type="text" class="form-control" placeholder="ex: netflix-1-month" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الجزء الأيسر (الصور والإعدادات الإضافية) -->
            <div class="col-lg-4">
                <!-- Images Card -->
                <div class="card custom-card">
                    <div class="card-header custom-card-header">
                        <i class="fas fa-images me-2"></i> صور المنتج
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label">الصورة الرئيسية (Thumbnail)</label>
                            <div class="file-upload-wrapper">
                                <div class="file-upload-box" id="mainImgBox">
                                    <i class="fas fa-cloud-upload-alt text-primary mb-2" style="font-size: 2rem;"></i><br>
                                    اسحب أو اضغط لرفع الصورة
                                </div>
                                <input type="file" name="img" accept="image/*" onchange="previewText('mainImgBox', this.files[0].name)">
                            </div>
                        </div>

                        <div>
                            <label class="form-label">صورة التفاصيل الإضافية (اختياري)</label>
                            <div class="file-upload-wrapper">
                                <div class="file-upload-box" id="desImgBox" style="border-color:#6c757d; color:#6c757d; background:#fff;">
                                    <i class="fas fa-image mb-2" style="font-size: 2rem;"></i><br>
                                    رفع صورة داخلية
                                </div>
                                <input type="file" name="imgdes" accept="image/*" onchange="previewText('desImgBox', this.files[0].name)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pricing Card -->
                <div class="card custom-card">
                    <div class="card-header custom-card-header">
                        <i class="fas fa-tags me-2"></i> التسعير
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label">السعر الحالي بالدولار (USD) <span class="text-danger">*</span></label>
                            <input name="le" type="number" step="0.01" min="0" class="form-control" placeholder="مثال: 9.99" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">السعر قبل الخصم (اختياري)</label>
                            <input name="old_price" type="number" step="0.01" min="0" class="form-control" placeholder="مثال: 19.99 — اتركه فارغ لو مفيش خصم">
                            <small class="text-muted">لو أدخلت قيمة هنا، السعر القديم هيظهر مشطوب عليه في كروت المنتجات</small>
                        </div>
                    </div>
                </div>

                <!-- Extras Card -->
                <div class="card custom-card">
                    <div class="card-header custom-card-header">
                        <i class="fas fa-cogs me-2"></i> إعدادات إضافية
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label">رابط فيديو Iframe 1 (اختياري)</label>
                            <input name="iframe" type="text" class="form-control" placeholder="كود الايفريم من يوتيوب">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">رابط فيديو Iframe 2 (اختياري)</label>
                            <input name="iframe2" type="text" class="form-control" placeholder="كود إضافي">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">عدد مبيعات افتراضي (اختياري)</label>
                            <input name="sales_count" type="number" class="form-control" placeholder="اتركه فارغاً ليبدأ من 0" min="0">
                        </div>
                            <label class="form-label">وصف المنتج للكرت (اختياري)</label>
                            <input name="ask" type="text" class="form-control" placeholder="وصف صغير يظهر تحت اسم المنتج">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary-custom w-100 text-white mt-3">
                    <i class="fas fa-save me-2"></i> حفظ المنتج ونشره
                </button>
            </div>
        </div>
    </form>
</div>

@endsection

@section('scripts')
    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                placeholder: 'اكتب وصف المنتج بتنسيق احترافي هنا...',
                tabsize: 2,
                height: 300,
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
        });

        // AJAX for Categories
        function showCustomer(str) {
            if (str == "") {
                document.getElementById("txtHint").innerHTML = "";
                return;
            }
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function () {
                document.getElementById("txtHint").innerHTML = this.responseText;
            }
            xhttp.open("GET", "{{ url('posts/ajax') }}/" + str);
            xhttp.send();
        }

        // Preview File Name
        function previewText(elementId, fileName) {
            document.getElementById(elementId).innerHTML = '<i class="fas fa-check-circle text-success mb-2" style="font-size: 2rem;"></i><br>' + fileName;
        }
    </script>
@endsection