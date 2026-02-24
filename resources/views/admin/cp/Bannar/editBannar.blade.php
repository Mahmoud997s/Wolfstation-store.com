@extends('layouts.admin')

@section('title')
    تعديل البنر الإعلاني
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        .banner-edit-img {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 12px;
            border: 3px solid rgba(170, 131, 24, 0.2);
            padding: 10px;
            background: rgba(0,0,0,0.2);
            object-fit: contain;
        }
    </style>
@endsection

@section('app')
    @foreach ($Bannars as $Bannar)
        <div class="salla-header">
            <h4 class="salla-title d-flex align-items-center">
                <i class="fas fa-edit me-3 text-gold"></i>
                <div>
                    <span>تعديل البنر الإعلاني: <span class="text-gold">#{{ $Bannar->Bannar_id }}</span></span>
                    <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">تحديث بيانات البنر، الصورة، والوجهة المستهدفة</div>
                </div>
            </h4>
            <div class="d-flex gap-2">
                <a href="{{ route('Bannars.index') }}" class="btn-salla">
                    <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Image Management Section -->
            <div class="col-md-5 mb-4">
                <div class="salla-card p-4 text-center h-100">
                    <h5 class="salla-section-title text-start mb-4"><i class="fas fa-image"></i> صورة البنر الحالية</h5>
                    
                    <div class="mb-4 d-flex justify-content-center">
                        @if($Bannar->img)
                            <img src="{{ url('imgs/Bannars/', $Bannar->img) }}" class="banner-edit-img shadow-lg" />
                        @else
                            <img src="{{ url('imgs/Bannars/avatar1.png') }}" class="banner-edit-img shadow-lg" />
                        @endif
                    </div>

                    <form action="{{ route('bannars.update_image', $Bannar->Bannar_id) }}" method="post" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <div class="mb-3">
                            <label class="salla-file-input w-100">
                                <input type="file" name="imges" onchange="this.parentElement.querySelector('.file-name').textContent = this.files[0].name" required>
                                <i class="fas fa-cloud-upload-alt mb-2 fa-2x"></i>
                                <div class="file-name small text-white-50">اختر صورة جديدة للبنر...</div>
                            </label>
                        </div>
                        <button type="submit" class="btn-salla-gold w-100 py-2">
                            <i class="fas fa-sync-alt me-2 small"></i> تحديث الصورة 
                        </button>
                    </form>
                </div>
            </div>

            <!-- Main Info Section -->
            <div class="col-md-7 mb-4">
                <div class="salla-card p-4 h-100">
                    <form action="{{ route('Bannars.update', $Bannar->Bannar_id) }}" method="post">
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
                        @else
                            <div id="txtHint"></div>
                        @endif

                        <h5 class="salla-section-title mb-4"><i class="fas fa-info-circle"></i> بيانات البنر</h5>

                        <div class="mb-4">
                            <label for="link" class="salla-label">رابط البنر / الوجهة <span class="text-danger">*</span></label>
                            <input name="link" id="link" type="text" class="salla-input w-100" placeholder="https://example.com/target-page" value="{{ $Bannar->link }}" required onchange="showCustomer(this.value)">
                        </div>

                        <div class="mb-4">
                            <label for="describe" class="salla-label">وصف البنر <span class="text-danger">*</span></label>
                            <textarea name="describe" id="describe" class="salla-textarea w-100" rows="6" placeholder="اكتب وصفاً مختصراً للبنر..." required>{{ $Bannar->describe }}</textarea>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn-salla w-100 py-3 fw-bold fs-5">
                                <i class="fas fa-save me-2"></i> حفظ التغييرات 
                            </button>
                        </div>

                        <div class="mt-4 pt-3 border-top border-gold-soft opacity-50">
                            <div class="d-flex justify-content-between small text-white-50">
                                <span>تاريخ الإنشاء: {{ $Bannar->created_at }}</span>
                                <span>آخر تحديث: {{ $Bannar->updated_at }}</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <script>
        function showCustomer(str) {
            if (str == "") {
                document.getElementById("txtHint").innerHTML = "";
                return;
            }
            const xhttp = new XMLHttpRequest();
            xhttp.onload = function() {
                document.getElementById("txtHint").innerHTML = this.responseText;
            }
            xhttp.open("GET", "{{ url('Bannars/ajax') }}/" + encodeURIComponent(str));
            xhttp.send();
        }
    </script>
@endsection
