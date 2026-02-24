@extends('layouts.admin')

@section('title')
    تعديل حساب المشرف
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-user-shield me-3 text-gold"></i>
            <span>تعديل الحساب الشخصي</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admins.index') }}" class="btn-salla-danger">
                <i class="fas fa-arrow-right me-2"></i> عودة
            </a>
        </div>
    </div>

    @foreach ($admins as $admin)
        <div class="row mx-3 mb-4 g-4">
            <!-- Image Update Card -->
            <div class="col-md-4">
                <div class="salla-card p-4 text-center h-100">
                    <h5 class="text-gold mb-4 border-bottom border-dark pb-3">الصورة الشخصية</h5>
                    
                    <div class="mx-auto mb-4" style="width: 150px; height: 150px; border-radius: 50%; overflow: hidden; border: 3px solid rgba(255,215,0,0.3);">
                        @if($admin->img != null)
                            <img src="{{ url('imgs/admins/', $admin->img) }}" class="w-100 h-100" style="object-fit: cover;">
                        @else
                            <img src="{{ url('imgs/admins/avatar1.png') }}" class="w-100 h-100" style="object-fit: cover;">
                        @endif
                    </div>

                    <form action="{{ route('admins.update_image', $admin->admin_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3 text-start">
                            <label class="form-label text-white-50 small">تغيير الصورة</label>
                            <input type="file" name="imges" class="form-control salla-input form-control-sm">
                        </div>
                        <button type="submit" class="btn-salla w-100">
                            <i class="fas fa-camera me-2"></i> تحديث الصورة
                        </button>
                    </form>
                </div>
            </div>

            <!-- Profile Info Card -->
            <div class="col-md-8">
                <div class="salla-card p-4 h-100">
                    <h5 class="text-gold mb-4 border-bottom border-dark pb-3">تحديث البيانات الأساسية</h5>
                    
                    <form action="{{ route('admins.updatemyadmin') }}" method="post">
                        @csrf
                        
                        @if ($errors->any())
                            <div class="alert alert-danger border-danger-glass bg-danger-glass text-danger rounded-3 p-3 mb-4">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label text-white-50">الاسم</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-white-50"><i class="fas fa-user"></i></span>
                                    <input type="text" name="admin_name" class="form-control salla-input" placeholder="الاسم" value="{{ $admin->admin_name }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-white-50">رقم الهاتف</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-white-50"><i class="fas fa-phone"></i></span>
                                    <input type="text" name="phone" class="form-control salla-input" placeholder="رقم الهاتف" value="{{ $admin->phone }}">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-white-50">البريد الإلكتروني</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-white-50"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control salla-input" placeholder="البريد الإلكتروني" value="{{ $admin->email }}">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-white-50">كلمة المرور الجديدة</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-white-50"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="pass" class="form-control salla-input" autocomplete="off" placeholder="كلمة المرور (اتركها فارغة إذا لم ترد التغيير)">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4 pt-3 border-top border-dark">
                            <button type="submit" class="btn-salla px-5">
                                <i class="fas fa-save me-2"></i> حفظ التعديلات
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection
