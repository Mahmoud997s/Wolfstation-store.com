@extends('layouts.admin')
@section('title')
    إضافة بانر جديد
@endsection

@section('app')
    <!-- Page Header -->
    <div class="card shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 fw-bold">
                <div class="d-inline-flex border justify-content-center align-items-center rounded-circle me-2" style="width: 35px; height: 35px;">
                    <i class="fas fa-image fs-6 text-primary"></i>
                </div>
                إضافة بانر جديد
            </h4>
            <a href="{{ route('admin.bannars.index') }}" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 8px;">
                <i class="fas fa-arrow-right ms-2 scaleX-n1-rtl"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <!-- Main Form -->
    <div class="card shadow-sm border-0" style="border-radius: 12px; background: transparent;">
        <div class="card-body p-0">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.bannars.store') }}" method="POST" enctype="multipart/form-data"
                            novalidate>
                            @csrf

                            <div class="form-section">
                                <h5 class="section-title"><div class="section-icon"><i class="fas fa-info-circle"></i></div> تفاصيل البانر</h5>
                                <div class="row g-4">
                                    <div class="col-md-12">
                                        <label for="link" class="form-label fw-bold">الرابط </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-link text-primary"></i></span>
                                            <input type="text" class="form-control @error('link') is-invalid @enderror"
                                                id="link" name="link" value="{{ old('link') }}"
                                                placeholder="أدخل رابط البانر">
                                        </div>
                                        @error('link')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <label for="describe" class="form-label fw-bold">الوصف</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-file-alt text-primary"></i></span>
                                            <textarea class="form-control @error('describe') is-invalid @enderror" id="describe" name="describe" rows="4"
                                                placeholder="أدخل وصف البانر">{{ old('describe') }}</textarea>
                                        </div>
                                        @error('describe')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <label for="img" class="form-label fw-bold">صورة البانر </label>
                                        <input type="file" class="form-control @error('img') is-invalid @enderror"
                                            id="img" name="img" accept="image/*">
                                        @error('img')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mb-3 px-2">
                                <button type="reset" class="btn-light-secondary">
                                    <i class="fas fa-redo me-1"></i> إعادة تعيين
                                </button>
                                <button type="submit" class="btn-premium">
                                    <i class="fas fa-save me-1"></i> حفظ البانر
                                </button>
                            </div>
                        </form>
        </div>
    </div>
@endsection
