@extends('layouts.admin')
@section('title')
    آراء العملاء
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-star me-3 text-gold"></i>
            <span>إدارة آراء العملاء</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('coments.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة تقييم يدوي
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
                        <th class="text-center">العميل</th>
                        <th class="text-center">النوع</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($coments->count() > 0)
                        @foreach ($coments as $coment)
                            <tr>
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $coment->coment_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $coment->coment_id }}</span></td>
                                <td class="text-center">
                                    <div class="text-white fw-medium">{{ $coment->name }}</div>
                                    <div class="text-white-50 small text-truncate" style="max-width: 250px;">{{ $coment->describe }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="text-gold-soft small">{{ $coment->type }}</span>
                                </td>
                                <td class="text-center" id="shoo{{ $coment->coment_id }}">
                                    <label class="salla-switch" title="{{ $coment->is_active ? 'إلغاء النشر' : 'نشر' }}">
                                        <input type="checkbox" class="status-toggle" 
                                            {{ $coment->is_active ? 'checked' : '' }}
                                            onchange="{{ $coment->is_active ? 'noshoo'.$coment->coment_id.'()' : 'shoo'.$coment->coment_id.'()' }}">
                                        <span class="salla-slider"></span>
                                    </label>
                                    <script>
                                        function shoo{{ $coment->coment_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $coment->coment_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('coments.visible', $coment->coment_id) }}");
                                            xhttp.send();
                                        }
                                        function noshoo{{ $coment->coment_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $coment->coment_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('coments.hidden', $coment->coment_id) }}");
                                            xhttp.send();
                                        }
                                    </script>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button onclick="Preview{{ $coment->coment_id }}()" class="btn-salla-sm" title="معاينة">
                                            <i class="fas fa-eye text-gold"></i>
                                        </button>
                                        <a href="{{ route('coments.edit', $coment->coment_id) }}" class="btn-salla-sm" title="تعديل">
                                            <i class="fas fa-edit text-gold"></i>
                                        </a>
                                        <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $coment->coment_id }}" data-bs-toggle="modal" title="حذف">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Preview Logic --}}
                            <div class="Preview" id="Preview{{ $coment->coment_id }}">
                                <div class="content salla-card" style="max-width: 500px;">
                                    <button class="close text-white" onclick="Close_Preview{{ $coment->coment_id }}()"><i class="fas fa-times"></i></button>
                                    <div class="form_add py-4 px-3 text-center">
                                        <div class="mx-auto mb-3">
                                            <i class="fas fa-quote-right fa-2x text-gold"></i>
                                        </div>
                                        <h5 class="text-white mb-2">{{ $coment->name }}</h5>
                                        <div class="text-white-50 small mb-3">ID: #{{ $coment->coment_id }}</div>
                                        
                                        <div class="mb-3">
                                            <img src="{{ url('imgs/coments/', $coment->img) }}" 
                                                 class="img-fluid rounded-circle border border-gold-soft border-2 shadow-lg" 
                                                 style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>

                                        <div class="p-3 border border-dark rounded-3 bg-dark mb-3">
                                            <div class="text-gold-soft small mb-2"><i class="fas fa-star text-gold-soft"></i> {{ $coment->describe }}</div>
                                            <div class="text-white fw-light font-italic h6 mb-0">"{{ $coment->text }}"</div>
                                        </div>

                                        <div class="text-white-50 small mb-4">
                                            <i class="fas fa-calendar-alt me-1"></i> تاريخ النشر: {{ $coment->created_at }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                function Preview{{ $coment->coment_id }}() {
                                    document.getElementById("Preview{{ $coment->coment_id }}").classList.add("Show_Preview");
                                }
                                function Close_Preview{{ $coment->coment_id }}() {
                                    document.getElementById("Preview{{ $coment->coment_id }}").classList.remove("Show_Preview");
                                }
                            </script>

                            {{-- Delete Modal --}}
                            <div class="modal fade" id="deleteModal{{ $coment->coment_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content salla-card border-danger">
                                        <div class="modal-body p-4 text-center">
                                            <div class="mx-auto mb-3">
                                                <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                            </div>
                                            <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                            <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف رأي العميل <strong class="text-white">{{ $coment->name }}</strong>؟</p>
                                            <div class="d-flex gap-3 justify-content-center">
                                                <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                                <form action="{{ route('coments.destroy', $coment->coment_id) }}" method="post">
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
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-star fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد آراء عملاء حالياً</h5>
                                    <p class="text-muted small">آراء العملاء التي سيتم إضافتها ستظهر هنا</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="px-4 pb-4">
            @include('admin.shared.pagination', ['items' => $coments])
        </div>
    </div>
@endsection

