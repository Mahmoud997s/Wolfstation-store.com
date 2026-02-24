@extends('layouts.admin')

@section('title')
    إضافة كوبون جديد
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-plus-circle me-3 text-gold"></i>
            <div>
                <span>إضافة كوبون جديد</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إنشاء قسيمة خصم جديدة وتحديد شروط استخدامها</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('coupons.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4 mx-auto" style="max-width: 900px;">
        <form class="form-signin" action="{{ route('coupons.store') }}" method="post">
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
                <div class="col-md-6 mb-4">
                    <label for="name" class="salla-label">اسم القسيمة <span class="text-danger">*</span></label>
                    <input type="text" id="name" name="name" class="salla-input w-100" placeholder="مثلاً: خصم رمضان، عرض الجمعة..." required>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="code" class="salla-label">كود الخصم <span class="text-danger">*</span></label>
                    <input type="text" id="code" name="code" class="salla-input w-100" placeholder="RAMADAN2024" required>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="type" class="salla-label">نوع الخصم <span class="text-danger">*</span></label>
                    <select class="salla-select w-100" name="type" id="type" required>
                        <option value="percentage">نسبة مئوية (%)</option>
                        <option value="fixed">مبلغ ثابت ($)</option>
                    </select>
                </div>

                <div class="col-md-6 mb-4">
                    <label for="cost" class="salla-label">قيمة الخصم <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" id="cost" name="cost" class="salla-input w-100" placeholder="0.00" required>
                </div>

                <div class="col-md-12 mb-4">
                    <label for="had" class="salla-label">الحد الأدنى للطلب لتفعيل الخصم</label>
                    <input type="number" step="0.01" id="had" name="had" class="salla-input w-100" placeholder="0.00">
                </div>

                <div class="col-md-6 mb-4">
                    <label for="add" class="salla-label">تاريخ البدء</label>
                    <input type="date" id="add" name="add" class="salla-input w-100" min="1997-01-01" max="2030-12-31">
                </div>

                <div class="col-md-6 mb-4">
                    <label for="end" class="salla-label">تاريخ الانتهاء</label>
                    <input type="date" id="end" name="end" class="salla-input w-100" min="1997-01-01" max="2030-12-31">
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn-salla w-100 py-3 fw-bold fs-5">
                        <i class="fas fa-save me-2"></i> حفظ القسيمة 
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
