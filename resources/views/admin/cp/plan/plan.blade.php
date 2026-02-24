@extends('layouts.admin')
{{-- تصحيح نص عربي مشوه (mojibake) داخل الملف بدون تغيير أي منطق --}}
@section('title')
    الخطط
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-project-diagram me-3 text-gold"></i>
            <span>إدارة الخطط</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('plans.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة خطة جديدة
            </a>
        </div>
    </div>

    <div class="salla-card p-0">
        <div class="px-4 pt-4 pb-2">
            @include('admin.shared.searchBar')
        </div>

        <div class="salla-table-wrap mx-4 mb-4">
            <table id="dataTable" class="salla-table text-center">
                <thead>
                    <tr>
                        <th style="width: 40px;"><input type="checkbox" class="px-checkbox" id="tableSelectAll"></th>
                        <th class="text-center" style="width: 80px;">id</th>
                        <th class="text-center">الخطة</th>
                        <th class="text-center">الكمية</th>
                        <th class="text-center">التخفيض</th>
                        <th class="text-center">الفترة</th>
                        <th class="text-center">الكود</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($plans->count() > 0)
                        @foreach ($plans as $plan)
                            <tr>
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $plan->plan_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $plan->plan_id }}</span></td>
                                <td class="text-center">
                                    <div class="text-white fw-medium">{{ $plan->title }}</div>
                                    <div class="text-white-50 small text-truncate" style="max-width: 150px;">{{ $plan->describe }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="text-white fw-bold">{{ $plan->Quantity }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-gold-soft fw-bold">{{ $plan->discount }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="text-white-50 small">{{ $plan->add }}</div>
                                    <div class="text-white-50 small">{{ $plan->end }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="text-white-50 small">{{ $plan->code }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-column gap-1 align-items-center">
                                        {{-- Status 1: Stock --}}
                                        <div id="instok{{ $plan->plan_id }}">
                                            <label class="salla-switch" title="{{ $plan->instok ? 'غير متاح' : 'متاح' }}">
                                                <input type="checkbox" class="status-toggle" 
                                                    {{ $plan->instok ? 'checked' : '' }}
                                                    onchange="{{ $plan->instok ? 'noinstok'.$plan->plan_id.'()' : 'instok'.$plan->plan_id.'()' }}">
                                                <span class="salla-slider"></span>
                                            </label>
                                        </div>
                                        {{-- Status 2: Visibility --}}
                                        <div id="shoo{{ $plan->plan_id }}">
                                            <label class="salla-switch" title="{{ $plan->shoo ? 'إلغاء النشر' : 'نشر' }}">
                                                <input type="checkbox" class="status-toggle" 
                                                    {{ $plan->shoo ? 'checked' : '' }}
                                                    onchange="{{ $plan->shoo ? 'noshoo'.$plan->plan_id.'()' : 'shoo'.$plan->plan_id.'()' }}">
                                                <span class="salla-slider" style="border-color: rgba(0, 255, 0, 0.2);"></span>
                                            </label>
                                        </div>
                                    </div>

                                    <script>
                                        function instok{{ $plan->plan_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("instok{{ $plan->plan_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('plans.in_stock', $plan->plan_id) }}");
                                            xhttp.send();
                                        }
                                        function noinstok{{ $plan->plan_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("instok{{ $plan->plan_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('plans.out_of_stock', $plan->plan_id) }}");
                                            xhttp.send();
                                        }
                                        function shoo{{ $plan->plan_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $plan->plan_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('plans.visible', $plan->plan_id) }}");
                                            xhttp.send();
                                        }
                                        function noshoo{{ $plan->plan_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $plan->plan_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('plans.hidden', $plan->plan_id) }}");
                                            xhttp.send();
                                        }
                                    </script>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button onclick="Preview{{ $plan->plan_id }}()" class="btn-salla-sm" title="معاينة">
                                            <i class="fas fa-eye text-gold"></i>
                                        </button>
                                        <a href="{{ route('plans.edit', $plan->plan_id) }}" class="btn-salla-sm" title="تعديل">
                                            <i class="fas fa-edit text-gold"></i>
                                        </a>
                                        <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $plan->plan_id }}" data-bs-toggle="modal" title="حذف">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Preview Modal-like Div --}}
                            <div class="Preview" id="Preview{{ $plan->plan_id }}">
                                <div class="content salla-card">
                                    <button class="close text-white" onclick="Close_Preview{{ $plan->plan_id }}()"><i class="fas fa-times"></i></button>
                                    <div class="form_add text-center py-4 px-3">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-project-diagram fa-2x text-gold"></i>
                                        </div>
                                        <h5 class="text-white mb-2">{{ $plan->title }}</h5>
                                        <div class="text-white-50 small mb-3">ID: #{{ $plan->plan_id }}</div>
                                        
                                        <div class="mb-3">
                                            @if ($plan->img)
                                                <img src="{{ url('imgs/plans/', $plan->img) }}" 
                                                     class="img-fluid rounded-3 border border-dark shadow-lg" 
                                                     style="max-width: 200px; height: auto;">
                                            @else
                                                <img src="{{ url('imgs/plans/avatar1.png') }}" 
                                                     class="img-fluid rounded-3 border border-dark shadow-lg" 
                                                     style="max-width: 200px; height: auto;">
                                            @endif
                                        </div>

                                        <div class="row g-2 mb-3">
                                            <div class="col-6">
                                                <div class="p-2 border border-dark rounded-3 bg-dark">
                                                    <div class="text-white-50 small">الكمية</div>
                                                    <div class="text-white fw-bold">{{ $plan->Quantity }}</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="p-2 border border-dark rounded-3 bg-dark">
                                                    <div class="text-white-50 small">التخفيض</div>
                                                    <div class="text-gold-soft fw-bold">{{ $plan->discount }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <p class="text-white-50 small mb-4">{{ $plan->describe }}</p>
                                        
                                        <div class="d-grid">
                                            <a href="{{ route('plans.touch', $plan->plan_id) }}" class="btn-salla">
                                                <i class="fas fa-sync-alt me-2"></i> تحديث الحالة
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                function Preview{{ $plan->plan_id }}() {
                                    document.getElementById("Preview{{ $plan->plan_id }}").classList.add("Show_Preview");
                                }
                                function Close_Preview{{ $plan->plan_id }}() {
                                    document.getElementById("Preview{{ $plan->plan_id }}").classList.remove("Show_Preview");
                                }
                            </script>

                            {{-- Delete Modal --}}
                            <div class="modal fade" id="deleteModal{{ $plan->plan_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content salla-card border-danger">
                                        <div class="modal-body p-4 text-center">
                                            <div class="mx-auto mb-3">
                                                <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                            </div>
                                            <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                            <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف الخطة <strong class="text-white">{{ $plan->title }}</strong>؟</p>
                                            <div class="d-flex gap-3 justify-content-center">
                                                <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                                <form action="{{ route('plans.destroy', $plan->plan_id) }}" method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button type="submit" class="btn-salla-danger px-4">تأكيد الحذف</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-project-diagram fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد خطط حالياً</h5>
                                    <p class="text-muted small">ابدأ بإنشاء أول خطة اشتراك لمتجرك</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="px-4 pb-4">
            @include('admin.shared.pagination', ['items' => $plans])
        </div>
    </div>
@endsection


