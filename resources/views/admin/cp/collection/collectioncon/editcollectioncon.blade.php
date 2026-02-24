@extends('layouts.admin')

@section('title')
    تعديل ارتباط المنتج بمجموعة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    @foreach ($collectioncons as $collectioncon)
        <div class="salla-header">
            <h4 class="salla-title d-flex align-items-center">
                <i class="fas fa-edit me-3 text-gold"></i>
                <div>
                    <span>تعديل ارتباط المنتج: #{{ $collectioncon->post_id }}</span>
                    <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">تغيير المجموعة المرتبطة أو كود المنتج</div>
                </div>
            </h4>
            <div class="d-flex gap-2">
                <a href="{{ route('collectioncons.index') }}" class="btn-salla">
                    <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <div class="salla-card p-4">
            <form action="{{ route('collectioncons.update', $collectioncon->collectioncon_id) }}" method="post">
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
                        <label class="salla-label mb-2">اختر المجموعة <span class="text-danger">*</span></label>
                        <select class="salla-select w-100" name="collection_id" required>
                            @foreach ($collections as $collection)
                                <option value="{{$collection->collection_id}}" {{ $collection->collection_id == $collectioncon->collection_id ? 'selected' : '' }}>{{$collection->name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="salla-label mb-2">كود المنتج (ID) <span class="text-danger">*</span></label>
                        <input name="post_id" type="text" class="salla-input w-100" value="{{ $collectioncon->post_id }}" placeholder="أدخل ID المنتج هنا" required>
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
