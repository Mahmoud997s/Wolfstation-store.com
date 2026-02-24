@extends('layouts.admin')

@section('title')
    تعديل خيار الشحن
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    @foreach ($shippings as $shipping)
        <div class="salla-header">
            <h4 class="salla-title d-flex align-items-center">
                <i class="fas fa-edit me-3 text-gold"></i>
                <div>
                    <span>تعديل خيار الشحن: <span class="text-gold">{{ $shipping->mohafza }}</span></span>
                    <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">تحديث تكاليف ومنطقة الشحن المحددة</div>
                </div>
            </h4>
            <div class="d-flex gap-2">
                <a href="{{ route('shippings.index') }}" class="btn-salla">
                    <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <div class="salla-card p-4">
            <form action="{{ route('shippings.update', $shipping->shipping_id) }}" method="post">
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
                    <div class="col-md-6 mb-4">
                        <label for="home_id" class="salla-label">الموقع (العنوان الرئيسي)</label>
                        <select name="home_id" id="home_id" class="salla-select w-100">
                            @foreach ($homes as $home)
                                <option value="{{ $home->home_id }}" {{ $shipping->home_id == $home->home_id ? 'selected' : '' }}>
                                    {{ $home->adress }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="mohafza" class="salla-label">المحافظة / المنطقة</label>
                        <input name="mohafza" id="mohafza" type="text" class="salla-input w-100" placeholder="المحافظة" value="{{ $shipping->mohafza }}" required>
                    </div>

                    <div class="col-md-4 mb-4">
                        <label for="cost" class="salla-label">تكلفة الشحن (Cost)</label>
                        <input name="cost" id="cost" type="number" step="0.01" class="salla-input w-100" placeholder="0.00" value="{{ $shipping->cost }}" required>
                    </div>

                    <div class="col-md-4 mb-4">
                        <label for="le" class="salla-label">السعر النهائي للمستخدم</label>
                        <input name="le" id="le" type="number" step="0.01" class="salla-input w-100" placeholder="0.00" value="{{ $shipping->le }}" required>
                    </div>

                    <div class="col-md-4 mb-4">
                        <label for="moda" class="salla-label">مدة التسليم المتوقعة</label>
                        <input name="moda" id="moda" type="text" class="salla-input w-100" placeholder="مدة التسليم" value="{{ $shipping->moda }}">
                    </div>

                    <div class="col-12 mt-4 text-end">
                        <button type="submit" class="btn-salla px-5 py-3 fw-bold">
                            <i class="fas fa-save me-2"></i> حفظ التغييرات 
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endforeach
@endsection
