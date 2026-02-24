@if ($orders->count() > 0)
    @foreach ($orders as $order)
        <tr data-id="{{ $order->order_id }}">
            <td>
                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $order->order_id }}">
            </td>
            <td><span class="text-white-50 small">#{{ $order->order_id }}</span></td>
            <td class="text-center">
                <span class="text-gold fw-bold">{{ $order->order_number ?? '#' . $order->order_id }}</span>
            </td>
            <td>
                <div class="text-white fw-medium">{{ $order->name ?? 'غير معروف' }}</div>
            </td>
            <td dir="ltr" class="text-white-50 small">{{ $order->phone ?? '---' }}</td>
            <td class="text-center">
                <span class="text-white fw-bold" dir="ltr">{{ number_format($order->total_amount, 2) }}</span>
                <span class="text-gold small ms-1">{{ session('currencie_name', 'USD') }}</span>
            </td>
            <td class="text-center">
                <span class="badge border border-gold text-gold bg-transparent px-3 py-2">
                    <i class="fas fa-credit-card me-2 small"></i>
                    {{ $order->payment ?? 'غير محدد' }}
                </span>
            </td>
            <td class="text-white-50 small text-center">
                <i class="far fa-calendar-alt me-1 text-gold opacity-50"></i>
                {{ $order->created_at ? $order->created_at->format('Y-m-d H:i') : '---' }}
            </td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('showorder', $order->order_id) }}"
                       class="px-btn-icon" style="background: rgba(59, 130, 246, 0.09); border-color: rgba(59, 130, 246, 0.22); color: #93c5fd;"
                       title="عرض التفاصيل">
                        <i class="fas fa-eye m-0"></i>
                    </a>
                    <a href="{{ route('orders.edit', $order->order_id) }}"
                       class="px-btn-icon px-btn-icon--edit" title="تعديل">
                        <i class="fas fa-edit m-0"></i>
                    </a>
                    <button class="px-btn-icon px-btn-icon--delete table-delete-btn"
                            data-id="{{ $order->order_id }}" data-name="{{ $order->order_number ?? $order->order_id }}" title="حذف">
                        <i class="fas fa-trash-alt m-0"></i>
                    </button>
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="9" class="text-center py-5">
            <div class="py-4">
                <i class="fas fa-shopping-basket fa-3x text-gold opacity-25 mb-3"></i>
                <h5 class="text-white-50">لا توجد طلبات متاحة</h5>
                <p class="text-muted small">بانتظار وصول أول طلب من عملائك</p>
            </div>
        </td>
    </tr>
@endif
