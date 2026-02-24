@extends('layouts.admin')
@section('title')
    إضافة صفحة رئيسية جديدة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-plus-circle me-3 text-gold"></i>
            <span>إضافة صفحة رئيسية جديدة</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form class="form-signin" action="{{ route('admin.dashboard.store') }}" method="post"
            enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="h-100 p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-info-circle"></i> المعلومات الأساسية</h5>
                        
                        <div class="mb-3">
                            <label class="salla-label">اللغة </label>
                            <select class="salla-select w-100 @error('language_id') is-invalid @enderror"
                                name="language_id" required>
                                <option value="">اختر اللغة</option>
                                @foreach ($languages as $language)
                                    <option value="{{ $language->id }}"
                                        {{ old('language_id') == $language->id ? 'selected' : '' }}>
                                        {{ $language->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('language_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="salla-label">صورة الموقع</label>
                            <input type="file" class="salla-input w-100 @error('img') is-invalid @enderror"
                                name="img" accept="image/*">
                            @error('img')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="h-100 p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-search"></i> تحسين محركات البحث (SEO)</h5>
                        
                        <div class="mb-3">
                            <label class="salla-label">عنوان الصفحة (Title) </label>
                            <input type="text" class="salla-input w-100 @error('title') is-invalid @enderror"
                                name="title" value="{{ old('title') }}"
                                placeholder="العنوان الذي يظهر في محركات البحث" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="salla-label">وصف الصفحة (Meta Description)</label>
                            <textarea class="salla-textarea w-100 @error('describe') is-invalid @enderror" name="describe" rows="3"
                                placeholder="الوصف الذي يظهر في محركات البحث">{{ old('describe') }}</textarea>
                            @error('describe')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="salla-label">الكلمات المفتاحية (Keywords)</label>
                            <textarea class="salla-textarea w-100 @error('kyword') is-invalid @enderror" name="kyword" rows="3"
                                placeholder="الكلمات الدالة مفصولة بفواصل">{{ old('kyword') }}</textarea>
                            @error('kyword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="h-100 p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-phone"></i> معلومات التواصل</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">رقم الهاتف</label>
                                <input type="text" class="salla-input w-100 @error('phone') is-invalid @enderror"
                                    name="phone" value="{{ old('phone') }}" placeholder="رقم الهاتف">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">البريد الإلكتروني</label>
                                <input type="email" class="salla-input w-100 @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email') }}" placeholder="البريد الإلكتروني">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="salla-label">العنوان</label>
                            <input type="text" class="salla-input w-100 @error('adress') is-invalid @enderror"
                                name="adress" value="{{ old('adress') }}" placeholder="العنوان">
                            @error('adress')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="h-100 p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-share-alt"></i> وسائل التواصل الاجتماعي</h5>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">Facebook</label>
                                <input type="url" class="salla-input w-100 @error('facebook') is-invalid @enderror"
                                    name="facebook" value="{{ old('facebook') }}" placeholder="رابط Facebook">
                                @error('facebook')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">Instagram</label>
                                <input type="url"
                                    class="salla-input w-100 @error('instagram') is-invalid @enderror" name="instagram"
                                    value="{{ old('instagram') }}" placeholder="رابط Instagram">
                                @error('instagram')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">Twitter</label>
                                <input type="url" class="salla-input w-100 @error('twitter') is-invalid @enderror"
                                    name="twitter" value="{{ old('twitter') }}" placeholder="رابط Twitter">
                                @error('twitter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">LinkedIn</label>
                                <input type="url"
                                    class="salla-input w-100 @error('linkedin') is-invalid @enderror" name="linkedin"
                                    value="{{ old('linkedin') }}" placeholder="رابط LinkedIn">
                                @error('linkedin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">Pinterest</label>
                                <input type="url"
                                    class="salla-input w-100 @error('pinterest') is-invalid @enderror"
                                    name="pinterest" value="{{ old('pinterest') }}"
                                    placeholder="رابط Pinterest">
                                @error('pinterest')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">YouTube</label>
                                <input type="url" class="salla-input w-100 @error('youtube') is-invalid @enderror"
                                    name="youtube" value="{{ old('youtube') }}" placeholder="رابط YouTube">
                                @error('youtube')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 mb-3">
                                <label class="salla-label">Google Play</label>
                                <input type="url"
                                    class="salla-input w-100 @error('googleplay') is-invalid @enderror"
                                    name="googleplay" value="{{ old('googleplay') }}"
                                    placeholder="رابط Google Play">
                                @error('googleplay')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-top border-dark d-flex justify-content-between">
                <button type="reset" class="btn-salla-danger px-4">
                    <i class="fas fa-redo me-2"></i> إعادة تعيين
                </button>
                <button type="submit" class="btn-salla px-4">
                    <i class="fas fa-save me-2"></i> حفظ الصفحة الرئيسية
                </button>
            </div>
        </form>
    </div>
@endsection

