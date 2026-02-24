@extends('layouts.admin')

@section('title')
    تعديل الخطة
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        .plan-edit-img {
            width: 100%;
            max-width: 250px;
            height: auto;
            border-radius: 12px;
            border: 2px solid rgba(170, 131, 24, 0.2);
            padding: 8px;
            background: rgba(0,0,0,0.1);
            object-fit: contain;
        }
    </style>
@endsection

@section('app')
    @foreach ($plans as $plan)
        <div class="salla-header">
            <h4 class="salla-title d-flex align-items-center">
                <i class="fas fa-edit me-3 text-gold"></i>
                <div>
                    <span>تعديل الخطة: <span class="text-gold">{{ $plan->title }}</span></span>
                    <div class="small text-white-50 mt-1" style="font-size: 0.75rem;">تحديث بيانات الخطة، الصورة، والخصومات المتاحة</div>
                </div>
            </h4>
            <div class="d-flex gap-2">
                <a href="{{ route('plans.index') }}" class="btn-salla">
                    <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Image Management -->
            <div class="col-md-4 mb-4">
                <div class="salla-card p-4 text-center h-100">
                    <h5 class="salla-section-title text-start mb-4"><i class="fas fa-image"></i> أيقونة الخطة</h5>
                    <div class="mb-4 d-flex justify-content-center">
                        @if($plan->img)
                            <img src="{{ url('imgs/plans/', $plan->img) }}" class="plan-edit-img shadow-lg" />
                        @else
                            <img src="{{ url('imgs/plans/avatar1.png') }}" class="plan-edit-img shadow-lg" />
                        @endif
                    </div>

                    <form action="{{ route('plans.update_image', $plan->plan_id) }}" method="post" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <div class="mb-3">
                            <label class="salla-file-input w-100">
                                <input type="file" name="imges" onchange="this.parentElement.querySelector('.file-name').textContent = this.files[0].name" required>
                                <i class="fas fa-cloud-upload-alt mb-2 fa-2x text-gold opacity-50"></i>
                                <div class="file-name small text-white-50">اختر صورة جديدة...</div>
                            </label>
                        </div>
                        <button type="submit" class="btn-salla-gold w-100 py-2">
                            <i class="fas fa-sync-alt me-2 small"></i> تحديث الصورة 
                        </button>
                    </form>
                </div>
            </div>

            <!-- Main Data -->
            <div class="col-md-8 mb-4">
                <div class="salla-card p-4 h-100">
                    <form action="{{ route('plans.update', $plan->plan_id) }}" method="post">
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

                        <h5 class="salla-section-title mb-4"><i class="fas fa-info-circle"></i> تفاصيل الخطة</h5>

                        <div class="mb-4">
                            <label for="title" class="salla-label">عنوان الخطة <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="salla-input w-100" placeholder="العنوان" value="{{ $plan->title }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="describe" class="salla-label">وصف الخطة <span class="text-danger">*</span></label>
                            <textarea id="describe" name="describe" class="salla-textarea w-100" rows="5" placeholder="الوصف" required>{{ $plan->describe }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-4">
                                <label for="Quantity" class="salla-label">الكمية <span class="text-danger">*</span></label>
                                <input type="number" id="Quantity" name="Quantity" class="salla-input w-100" value="{{ $plan->Quantity }}" required>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label for="discount" class="salla-label">التخفيض (%) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" id="discount" name="discount" class="salla-input w-100" value="{{ $plan->discount }}" required>
                            </div>

                            <div class="col-md-4 mb-4">
                                <label for="code" class="salla-label">الكود</label>
                                <input type="text" id="code" name="code" class="salla-input w-100" value="{{ $plan->code }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="add" class="salla-label">تاريخ البدء</label>
                                <input type="date" id="add" name="add" class="salla-input w-100" value="{{ $plan->add }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="end" class="salla-label">تاريخ الانتهاء</label>
                                <input type="date" id="end" name="end" class="salla-input w-100" value="{{ $plan->end }}">
                            </div>
                        </div>

                        <div class="mt-2">
                            <button type="submit" class="btn-salla w-100 py-3 fw-bold fs-5">
                                <i class="fas fa-save me-2"></i> حفظ التغييرات 
                            </button>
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
            xhttp.open("GET", "{{ url('plans/ajax') }}/" + encodeURIComponent(str));
            xhttp.send();
        }
    </script>
@endsection
