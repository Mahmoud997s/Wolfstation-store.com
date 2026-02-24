@extends('layouts.admin')

@section('title')
    تعديل لغة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-edit me-3 text-gold"></i>
            <span>تعديل اللغة: {{ $language->name }}</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.languages.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form action="{{ route('admin.languages.update', $language->id) }}" method="POST" id="langForm" novalidate>
            @csrf
            @method('PUT')

            <!-- رسائل النجاح والأخطاء -->
            @if (session('success'))
                <div class="alert alert-salla mb-4 p-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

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
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-info-circle"></i> تفاصيل اللغة</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="name" class="salla-label">اسم اللغة <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $language->name) }}" required
                                    placeholder="مثال: العربية">
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="ramz" class="salla-label">رمز اللغة <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('ramz') is-invalid @enderror"
                                    id="ramz" name="ramz" value="{{ old('ramz', $language->ramz) }}" required
                                    placeholder="مثال: ar, en">
                                @error('ramz')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="name_site" class="salla-label">اسم الموقع بهذه اللغة <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('name_site') is-invalid @enderror"
                                    id="name_site" name="name_site" value="{{ old('name_site', $language->name_site) }}" required
                                    placeholder="أدخل اسم الموقع بهذه اللغة">
                                @error('name_site')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- نصائح للغات -->
                <div class="col-12 mb-4">
                    <div class="p-3 bg-dark bg-opacity-25 border border-dark rounded-3">
                        <h6 class="text-gold mb-2"><i class="fas fa-lightbulb me-2"></i>توجيهات التعديل</h6>
                        <ul class="text-white-50 small mb-0">
                            <li>تأكد من أن رمز اللغة (Code) لم يتغير بشكل غير مقصود، حيث يعتمد عليه النظام في ربط البيانات.</li>
                            <li>تغيير اسم الموقع سيظهر للعملاء الذين يستخدمون هذه اللغة فور الحفظ.</li>
                        </ul>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-dark gap-3">
                    <div class="form-check custom-checkbox-salla">
                        <input class="px-checkbox" type="checkbox" id="confirmData" required>
                        <label class="text-white-50 small ms-2" for="confirmData">
                            أؤكد أن جميع التعديلات صحيحة
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.languages.index') }}" class="btn-salla-danger text-decoration-none d-flex align-items-center">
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

    <script>
        // التحقق قبل الإرسال
        document.getElementById('langForm').addEventListener('submit', function(e) {
            const confirmCheck = document.getElementById('confirmData');
            if (!confirmCheck.checked) {
                e.preventDefault();
                alert('يرجى تأكيد صحة البيانات قبل الإرسال');
                confirmCheck.focus();
                return false;
            }
            return true;
        });
    </script>
@endsection
