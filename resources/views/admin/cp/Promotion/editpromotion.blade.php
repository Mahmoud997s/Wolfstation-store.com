@extends('layouts.admin')

@section('title')
    تعديل العرض
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <style>
        #txtHint { margin-bottom: 1rem; }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-gift me-3 text-gold"></i>
            <span>تعديل العرض الترويجي</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('promotions.index') }}" class="btn-salla-danger">
                <i class="fas fa-arrow-right me-2"></i> عودة
            </a>
        </div>
    </div>

    @foreach ($promotions as $promotion)
        <div class="salla-card p-4 mx-4 mb-4">
            <form action="{{ route('promotions.update', $promotion->promotion_id) }}" method="post">
                @csrf
                @method('PUT')
                
                @if ($errors->any())
                    <div class="alert alert-danger border-danger-glass bg-danger-glass text-danger rounded-3 p-3 mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div id="txtHint"></div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label text-white-50">العدد (Count)</label>
                        <input type="text" name="count" class="form-control salla-input" placeholder="العدد" value="{{ $promotion->count }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white-50">حالة الدفع</label>
                        <select class="form-select salla-input" name="pay">
                            <option value="1" {{ $promotion->pay == 1 ? 'selected' : '' }}>مجاني (Free)</option>
                            <option value="0" {{ $promotion->pay == 0 ? 'selected' : '' }}>مدفوعة (Pay)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white-50">تاريخ البدء</label>
                        <input type="date" name="start" class="form-control salla-input" value="{{ $promotion->start }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-white-50">تاريخ الانتهاء</label>
                        <input type="date" name="end" class="form-control salla-input" value="{{ $promotion->end }}">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 pt-3 border-top border-dark">
                    <button type="submit" class="btn-salla px-5">
                        <i class="fas fa-save me-2"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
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
            xhttp.open("GET", "{{ url('promotions/ajax') }}/" + str);
            xhttp.send();
        }
    </script>
@endsection
