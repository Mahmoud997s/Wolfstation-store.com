@extends('layouts.admin')

@section('title')
    إضافة سعر جديد
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-plus-circle me-3 text-gold"></i>
            <span>إضافة سعر جديد (مرحلة التسعير)</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.prices.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    {{-- متتبع الخطوات (Step 4) --}}
    @include('admin.shared._workflow_stepper', ['currentStep' => 4])

    <div class="salla-card p-4 mt-4">
        @if ($errors->any())
            <div class="alert alert-salla-danger mb-4 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>يوجد أخطاء في المدخلات:</strong>
                </div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.prices.store') }}" method="post">
            @csrf

            <div class="p-4 mb-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                <h5 class="salla-section-title"><i class="fas fa-dollar-sign"></i> تفاصيل السعر والعملة</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="currencie_id" class="salla-label">العملة <span class="text-danger">*</span></label>
                        <select name="currencie_id" class="salla-select w-100" id="currencie_id" required>
                            <option value="">اختر العملة...</option>
                            @foreach ($currencies as $currency)
                                <option value="{{ $currency->currencie_id }}"
                                    {{ old('currencie_id') == $currency->currencie_id ? 'selected' : '' }}>
                                    {{ $currency->name }} ({{ $currency->logo }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="post_id" class="salla-label">المنتج المستهدف <span class="text-danger">*</span></label>
                        <select name="post_id" class="salla-select w-100" id="post_id" required>
                            <option value="">اختر المنتج...</option>
                            @foreach ($posts as $post)
                                <option value="{{ $post->post_id }}"
                                    {{ (old('post_id') == $post->post_id || request('post_id') == $post->post_id) ? 'selected' : '' }}>
                                    {{ $post->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12 mb-2">
                        <label for="cost" class="salla-label">السعر النهائي <span class="text-danger">*</span></label>
                        <div class="position-relative">
                            <input name="cost" type="text" class="salla-input w-100" id="cost"
                                placeholder="مثال: 50.00" value="{{ old('cost') }}" required style="padding-left: 45px;">
                            <i class="fas fa-coins position-absolute text-gold" style="left: 15px; top: 50%; transform: translateY(-50%);"></i>
                        </div>
                        <div class="form-text text-white-50 small mt-2">يجب إدخال السعر بالوحدة الأساسية للمنتج (مثال: ريال، دولار)</div>
                    </div>
                </div>
            </div>

            <!-- أزرار الإجراءات -->
            <div class="d-flex justify-content-between gap-2 mt-4 pt-4 border-top border-dark">
                 <button type="reset" class="btn-salla-danger text-decoration-none d-flex align-items-center">
                    <i class="fas fa-redo me-2"></i> إعادة تعيين
                </button>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.prices.index') }}" class="btn-salla-danger text-decoration-none d-flex align-items-center">
                        <i class="fas fa-times me-2"></i> إلغاء
                    </a>
                    <button type="submit" class="btn-salla px-5 fw-bold">
                        <i class="fas fa-save me-2"></i> حفظ السعر الجديد
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
