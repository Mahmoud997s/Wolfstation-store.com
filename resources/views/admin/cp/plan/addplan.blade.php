@extends('layouts.admin')

@section('title')
    إضافة خطة جديدة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-plus-circle me-3 text-gold"></i>
            <div>
                <span>إضافة خطة خدمة جديدة</span>
                <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">إنشاء خطة عمل جديدة وتحديد الكميات والخصومات المرتبطة بها</div>
            </div>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('plans.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4 mx-auto" style="max-width: 900px;">
        <form class="form-signin" action="{{ route('plans.store') }}" method="post">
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

            <div id="txtHint"></div>

            <div class="row">
                <div class="col-md-12 mb-4">
                    <label for="title" class="salla-label">عنوان الخطة <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="salla-input w-100" placeholder="مثلاً: الخطة الاحترافية، خطة الشركات..." required>
                </div>

                <div class="col-md-12 mb-4">
                    <label for="describe" class="salla-label">وصف الخطة <span class="text-danger">*</span></label>
                    <textarea id="describe" name="describe" class="salla-textarea w-100" rows="4" placeholder="اكتب تفاصيل ومميزات هذه الخطة..." required></textarea>
                </div>

                <div class="col-md-4 mb-4">
                    <label for="Quantity" class="salla-label">الكمية / الوحدات <span class="text-danger">*</span></label>
                    <input type="number" id="Quantity" name="Quantity" class="salla-input w-100" placeholder="0" required>
                </div>

                <div class="col-md-4 mb-4">
                    <label for="discount" class="salla-label">التخفيض (%) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" id="discount" name="discount" class="salla-input w-100" placeholder="0.00" required>
                </div>

                <div class="col-md-4 mb-4">
                    <label for="code" class="salla-label">كود التفعيل (اختياري)</label>
                    <input type="text" id="code" name="code" class="salla-input w-100" placeholder="PLAN-CODE">
                </div>

                <div class="col-md-6 mb-4">
                    <label for="add" class="salla-label">تاريخ البدء</label>
                    <input type="date" id="add" name="add" class="salla-input w-100">
                </div>

                <div class="col-md-6 mb-4">
                    <label for="end" class="salla-label">تاريخ الانتهاء</label>
                    <input type="date" id="end" name="end" class="salla-input w-100">
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn-salla w-100 py-3 fw-bold fs-5">
                        <i class="fas fa-save me-2"></i> حفظ الخطة 
                    </button>
                    <div class="text-center mt-3">
                        <span class="small text-white-50"><i class="fas fa-info-circle me-1"></i> سيتم تمكين رفع صورة للخطة من شاشة التعديل بعد الحفظ</span>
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
            xhttp.open("GET", "{{ url('plans/ajax') }}/" + encodeURIComponent(str));
            xhttp.send();
        }
    </script>
@endsection
