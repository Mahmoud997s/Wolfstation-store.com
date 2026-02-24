@extends('layouts.admin')
{{-- تصحيح نص عربي مشوه (mojibake) داخل الملف بدون تغيير أي منطق --}}
@section('title')
    المقالات
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-newspaper me-3 text-gold"></i>
            <span>إدارة المقالات</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger">
                <i class="fas fa-trash-alt me-2"></i> حذف الكل 
            </button>
            <a href="{{ route('blogseos.create') }}" class="btn-salla">
                <i class="fas fa-plus me-2"></i> إضافة مقال جديد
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
                        <th class="text-center">المقال</th>
                        <th class="text-center">النوع</th>
                        <th class="text-center">الرابط</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($blogseos->count() > 0)
                        @foreach ($blogseos as $blogseo)
                            <tr>
                                <td>
                                    <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $blogseo->blogseo_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $blogseo->blogseo_id }}</span></td>
                                <td class="text-center">
                                    <div class="text-white fw-medium">{{ $blogseo->name }}</div>
                                    <div class="text-white-50 small text-truncate" style="max-width: 200px;">{{ $blogseo->describe }}</div>
                                </td>
                                <td class="text-center text-white-50 small">
                                    <span class="text-gold-soft small">{{ $blogseo->tayeb }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="text-white-50 small">{{ $blogseo->link }}</span>
                                </td>
                                <td class="text-center" id="shoo{{ $blogseo->blogseo_id }}">
                                    <label class="salla-switch" title="{{ $blogseo->is_active ? 'إلغاء النشر' : 'نشر' }}">
                                        <input type="checkbox" class="status-toggle" 
                                            {{ $blogseo->is_active ? 'checked' : '' }}
                                            onchange="{{ $blogseo->is_active ? 'noshoo'.$blogseo->blogseo_id.'()' : 'shoo'.$blogseo->blogseo_id.'()' }}">
                                        <span class="salla-slider"></span>
                                    </label>
                                    <script>
                                        function shoo{{ $blogseo->blogseo_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $blogseo->blogseo_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('blogseos.visible', $blogseo->blogseo_id) }}");
                                            xhttp.send();
                                        }
                                        function noshoo{{ $blogseo->blogseo_id }}() {
                                            const xhttp = new XMLHttpRequest();
                                            xhttp.onload = function() {
                                                document.getElementById("shoo{{ $blogseo->blogseo_id }}").innerHTML = this.responseText;
                                            }
                                            xhttp.open("GET", "{{ route('blogseos.hidden', $blogseo->blogseo_id) }}");
                                            xhttp.send();
                                        }
                                    </script>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button onclick="Preview{{ $blogseo->blogseo_id }}()" class="btn-salla-sm" title="معاينة">
                                            <i class="fas fa-eye text-gold"></i>
                                        </button>
                                        <a href="{{ route('blogseos.edit', $blogseo->blogseo_id) }}" class="btn-salla-sm" title="تعديل">
                                            <i class="fas fa-edit text-gold"></i>
                                        </a>
                                        <button class="btn-salla-danger-sm" data-bs-target="#deleteModal{{ $blogseo->blogseo_id }}" data-bs-toggle="modal" title="حذف">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Preview Logic --}}
                            <div class="Preview" id="Preview{{ $blogseo->blogseo_id }}">
                                <div class="content salla-card" style="max-width: 600px;">
                                    <button class="close text-white" onclick="Close_Preview{{ $blogseo->blogseo_id }}()"><i class="fas fa-times"></i></button>
                                    <div class="form_add py-4 px-3">
                                        <div class="mx-auto mb-3 text-center">
                                            <i class="fas fa-newspaper fa-2x text-gold"></i>
                                        </div>
                                        <h5 class="text-white mb-2 text-center">{{ $blogseo->name }}</h5>
                                        <div class="text-white-50 small mb-3 text-center">ID: #{{ $blogseo->blogseo_id }}</div>
                                        
                                        <div class="text-center mb-3">
                                            @if ($blogseo->img)
                                                <img src="{{ url('imgs/blogseos/', $blogseo->img) }}" 
                                                     class="img-fluid rounded-3 border border-dark shadow-lg" 
                                                     style="max-width: 100%; height: 200px; object-fit: cover;">
                                            @endif
                                        </div>

                                        <div class="p-3 border border-dark rounded-3 bg-dark mb-3">
                                            <div class="text-white-50 small mb-1">الكلمات الدلالية</div>
                                            <div class="text-gold-soft small">{{ $blogseo->kyword }}</div>
                                        </div>

                                        <div class="p-3 border border-dark rounded-3 bg-dark mb-4">
                                            <div class="text-white-50 small mb-1">المحتوى</div>
                                            <div class="text-white small" style="max-height: 150px; overflow-y: auto;">
                                                {{ Str::limit($blogseo->text, 500) }}
                                            </div>
                                        </div>
                                        
                                        <div class="d-grid">
                                            <a href="{{ route('blogseos.touch', $blogseo->blogseo_id) }}" class="btn-salla">
                                                <i class="fas fa-sync-alt me-2"></i> تحديث الحالة
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                function Preview{{ $blogseo->blogseo_id }}() {
                                    document.getElementById("Preview{{ $blogseo->blogseo_id }}").classList.add("Show_Preview");
                                }
                                function Close_Preview{{ $blogseo->blogseo_id }}() {
                                    document.getElementById("Preview{{ $blogseo->blogseo_id }}").classList.remove("Show_Preview");
                                }
                            </script>

                            {{-- Delete Modal --}}
                            <div class="modal fade" id="deleteModal{{ $blogseo->blogseo_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content salla-card border-danger">
                                        <div class="modal-body p-4 text-center">
                                            <div class="mx-auto mb-3">
                                                <i class="fas fa-trash-alt fa-3x text-danger opacity-75"></i>
                                            </div>
                                            <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                            <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف المقال <strong class="text-white">{{ $blogseo->name }}</strong>؟</p>
                                            <div class="d-flex gap-3 justify-content-center">
                                                <button type="button" class="btn-salla" data-bs-dismiss="modal">إلغاء</button>
                                                <form action="{{ route('blogseos.destroy', $blogseo->blogseo_id) }}" method="post">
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
                            <td colspan="7" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-newspaper fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا توجد مقالات حالياً</h5>
                                    <p class="text-muted small">ابدأ بكتابة أول مقال لمتجرك</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="px-4 pb-4">
            @include('admin.shared.pagination', ['items' => $blogseos])
        </div>
    </div>
@endsection
