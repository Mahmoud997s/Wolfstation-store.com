{{-- ============================================================
     prices/partial/table.blade.php
     JS hooks preserved: #dataTable, #tableSelectAll,
     .table-checkbox, .status-badge (data-id, data-status),
     .table-delete-btn (data-id, data-name)
     ============================================================ --}}
@if ($prices->count() > 0)
    <div class="salla-table-wrap mx-4 mb-4">
        {{-- data-* attributes مطلوبة من checkAll.js و delete_multiple.js --}}
        <table id="dataTable"
               class="salla-table text-center"
               data-select-all="tableSelectAll"
               data-bulk-delete-btn="tableBulkDelete"
               data-selected-count="tableSelectedCount">

            <thead>
                <tr>
                    {{-- تحديد الكل --}}
                    <th>
                        <input type="checkbox"
                               class="px-checkbox"
                               id="tableSelectAll"
                               title="تحديد الكل">
                    </th>
                    <th class="sortable">#</th>
                    <th class="sortable">المنتج</th>
                    <th class="sortable">العملة</th>
                    <th class="sortable">السعر</th>
                    <th class="sortable">الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($prices as $price)
                    <tr data-id="{{ $price->price_id }}">

                        {{-- Checkbox — .table-checkbox مطلوب من checkAll.js --}}
                        <td>
                            <input class="px-checkbox table-checkbox"
                                   type="checkbox"
                                   value="{{ $price->price_id }}">
                        </td>

                        {{-- رقم السعر --}}
                        <td>
                            <span class="text-white-50 small">#{{ $price->price_id }}</span>
                        </td>

                        {{-- اسم المنتج --}}
                        <td>
                            <span class="text-white fw-medium">
                                {{ $price->post->title ?? 'غير محدد' }}
                            </span>
                        </td>

                        {{-- العملة --}}
                        <td>
                            @if ($price->currency)
                                <span class="badge bg-dark border border-secondary text-light">
                                    {{ $price->currency->logo }}
                                </span>
                            @else
                                <span class="text-danger small">بدون عملة</span>
                            @endif
                        </td>

                        {{-- السعر المنسّق --}}
                        <td>
                            <span class="text-gold fw-bold">
                                {{ number_format($price->cost, 2) }}
                            </span>
                        </td>

                        {{-- الحالة — .status-switch مطلوب من change_active.js --}}
                        <td>
                            <label class="salla-switch" title="حالة السعر">
                                <input class="status-toggle" type="checkbox" 
                                    data-id="{{ $price->price_id }}" 
                                    data-model="price"
                                    {{ $price->is_active ? 'checked' : '' }}>
                                <span class="salla-slider"></span>
                            </label>
                        </td>

                        {{-- الإجراءات — .table-delete-btn مطلوب من delete_one.js --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.prices.edit', $price->price_id) }}" 
                                   class="px-btn-icon px-btn-icon--edit" title="تعديل">
                                    <i class="fas fa-edit m-0"></i>
                                </a>
                                <button class="px-btn-icon px-btn-icon--delete table-delete-btn" 
                                        data-id="{{ $price->price_id }}"
                                        data-name="{{ $price->post->title ?? 'غير محدد' }}"
                                        title="حذف">
                                    <i class="fas fa-trash-alt m-0"></i>
                                </button>
                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    {{-- حالة الفراغ --}}
    <div class="text-center py-5">
        <i class="fas fa-tags fa-3x text-gold opacity-25 mb-3"></i>
        <p class="text-white-50">لا توجد أسعار متاحة حتى الآن</p>
    </div>
@endif
