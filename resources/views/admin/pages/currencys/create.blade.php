@extends('layouts.admin')

@section('title')
    إضافة عملة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-coins me-3 text-gold"></i>
            <span>إضافة عملة جديدة</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.currencys.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form class="form-signin" action="{{ route('admin.currencys.store') }}" method="post" id="currencyForm">
            @csrf

            <!-- رسائل النجاح والأخطاء -->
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
                        <h5 class="salla-section-title"><i class="fas fa-info-circle"></i> تفاصيل العملة</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="name" class="salla-label">اسم العملة <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" required
                                    placeholder="مثال: الدولار الأمريكي">
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="cost" class="salla-label">سعر العملة <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('cost') is-invalid @enderror"
                                    id="cost" name="cost" value="{{ old('cost') }}" required
                                    placeholder="أدخل سعر العملة">
                                @error('cost')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-white-50 small mt-1">السعر بالنسبة للعملة الأساسية</div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="logo" class="salla-label">أو رمز العملة (Logo) <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('logo') is-invalid @enderror"
                                    id="logo" name="logo" value="{{ old('logo') }}" required
                                    placeholder="مثال: $, USD, GBP">
                                @error('logo')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- نصائح للعملات -->
                <div class="col-12 mb-4">
                    <div class="p-3 bg-dark bg-opacity-25 border border-dark rounded-3">
                        <h6 class="text-gold mb-2"><i class="fas fa-lightbulb me-2"></i>توجيهات الإدخال</h6>
                        <ul class="text-white-50 small mb-0">
                            <li>تأكد من دقة سعر الصرف المضاف لتجنب أخطاء التسعير.</li>
                            <li>الرمز (Logo) سيظهر للعميل بجانب الأسعار في المتجر.</li>
                            <li>العملات تساهم في توسع متجرك للوصول لعملاء دوليين.</li>
                        </ul>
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
                        <button type="reset" class="btn-salla-danger text-decoration-none d-flex align-items-center">
                            <i class="fas fa-redo me-2"></i> إعادة تعيين
                        </button>
                        <button type="submit" class="btn-salla px-5 fw-bold">
                            <i class="fas fa-plus-circle me-2"></i> إضافة العملة
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // التحقق قبل الإرسال
        document.getElementById('currencyForm').addEventListener('submit', function(e) {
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
