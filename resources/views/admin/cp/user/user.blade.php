@extends('layouts.admin')

@section('title')
    قائمة العملاء
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-users me-3 text-gold"></i>
            <span>إدارة العملاء والمستخدمين</span>
        </h4>
        <div class="d-flex gap-2">
            <button id="clear" class="btn-salla-danger">
                <i class="fas fa-trash-alt me-2"></i> مسح السجل
            </button>
            <a href="{{ route('users.create') }}" class="btn-salla" target="_blank">
                <i class="fas fa-plus me-2"></i> إضافة عميل جديد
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
                        <th style="width: 40px;"><input type="checkbox" class="px-checkbox" id="checkAll"></th>
                        <th class="text-center" style="width: 100px;">id</th>
                        <th class="text-center">الاسم المستعار</th>
                        <th class="text-center">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($users->count() > 0)
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <input class="px-checkbox user-checkbox" type="checkbox" value="{{ $user->user_id }}">
                                </td>
                                <td class="text-center"><span class="text-white-50 small">#{{ $user->user_id }}</span></td>
                                <td class="text-center text-white fw-medium">{{ $user->name }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button class="btn-salla-sm" data-bs-toggle="modal" data-bs-target="#previewModal{{ $user->user_id }}" title="معاينة">
                                            <i class="fas fa-eye text-gold"></i>
                                        </button>
                                        <a href="{{ route('users.edit', $user->user_id) }}" class="btn-salla-sm" title="تعديل">
                                            <i class="fas fa-edit text-gold"></i>
                                        </a>
                                        <button class="btn-salla-danger-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->user_id }}" title="حذف">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Preview Modal --}}
                            <div class="modal fade" id="previewModal{{ $user->user_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content salla-card border-gold shadow-lg">
                                        <div class="modal-body p-4">
                                            <div class="text-center mb-4">
                                                <i class="fas fa-user-circle fa-3x text-gold mb-3"></i>
                                                <h5 class="text-white">تفاصيل العميل</h5>
                                            </div>
                                            
                                            <div class="d-flex flex-column gap-3">
                                                <div class="p-3 rounded bg-dark border border-gold-soft">
                                                    <div class="text-gold small mb-1">المعرف الفرعي</div>
                                                    <div class="text-white fw-bold">#{{ $user->user_id }}</div>
                                                </div>
                                                <div class="p-3 rounded bg-dark border border-gold-soft">
                                                    <div class="text-gold small mb-1">الاسم الكامل</div>
                                                    <div class="text-white fw-bold">{{ $user->name }}</div>
                                                </div>
                                                @if($user->name_site)
                                                <div class="p-3 rounded bg-dark border border-gold-soft">
                                                    <div class="text-gold small mb-1">بيانات إضافية</div>
                                                    <div class="text-white fw-bold">{{ $user->name_site }}</div>
                                                </div>
                                                @endif
                                            </div>

                                            <div class="text-center mt-4 pt-2">
                                                <button type="button" class="btn-salla w-100" data-bs-dismiss="modal">إغلاق</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Delete Modal --}}
                            <div class="modal fade" id="deleteModal{{ $user->user_id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content salla-card border-danger shadow-lg">
                                        <div class="modal-body p-4 text-center">
                                            <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                                            <h5 class="text-white mb-3">تأكيد الحذف</h5>
                                            <p class="text-white-50 mb-4">هل أنت متأكد من رغبتك في حذف العميل <br><strong class="text-white">{{ $user->name }}</strong>؟</p>
                                            <div class="d-flex gap-3 justify-content-center">
                                                <button type="button" class="btn btn-dark border-secondary text-white px-4" data-bs-dismiss="modal">إلغاء</button>
                                                <form action="{{ route('users.destroy', $user->user_id) }}" method="post">
                                                    @method('DELETE')
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger px-4">تأكيد الحذف</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-user-group fa-3x text-gold opacity-25 mb-3"></i>
                                    <h5 class="text-white-50">لا يوجد عملاء متاحين</h5>
                                    <p class="text-muted small">سجل العملاء الجدد سيظهر هنا</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <div class="px-4 pb-4">
            @include('admin.shared.pagination')
        </div>
    </div>

    <script>
        // Handle "Select All" checkbox
        document.getElementById('checkAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    </script>
@endsection
