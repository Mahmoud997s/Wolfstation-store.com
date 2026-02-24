@extends('layouts.admin')

@section('title')
    إضافة بنر جديد
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-plus-circle me-3 text-gold"></i>
            <div>
                <span>إضافة بنر إعلاني جديد</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إنشاء بنر ترويجي جديد وتخصيص وجهته ووصفه</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('Bannars.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4 mx-auto" style="max-width: 800px;">
        <form class="form-signin" action="{{ route('Bannars.store') }}" method="post">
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

            <div id="txtHint" class="mb-4"></div>

            <div class="row">
                <div class="col-12 mb-4">
                    <label for="link" class="salla-label">رابط البنر / الوجهة <span class="text-danger">*</span></label>
                    <input name="link" id="link" type="text" class="salla-input w-100" placeholder="https://example.com/target-page" required onchange="showCustomer(this.value)">
                    <div class="small text-white-50 mt-2">أدخل الرابط الكامل أو مسار الصفحة المستهدفة</div>
                </div>

                <div class="col-12 mb-4">
                    <label for="describe" class="salla-label">وصف البنر <span class="text-danger">*</span></label>
                    <textarea name="describe" id="describe" class="salla-textarea w-100" rows="5" placeholder="اكتب وصفاً مختصراً للبنر..." required></textarea>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn-salla w-100 py-3 fw-bold fs-5">
                        <i class="fas fa-save me-2"></i> حفظ البنر 
                    </button>
                    <div class="text-center mt-3">
                        <span class="small text-white-50"><i class="fas fa-info-circle me-1"></i> سيتم طلب رفع الصورة في شاشة التعديل بعد إنشاء البنر</span>
                    </div>
                </div>
            </div>
        </form>
    </div>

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
