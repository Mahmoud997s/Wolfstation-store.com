@if ($postOptions->count() > 0)
    @foreach ($postOptions as $postOption)
        <tr data-id="{{ $postOption->id }}">
            <td>
                <input class="form-check-input table-checkbox" type="checkbox" value="{{ $postOption->id }}">
            </td>
            <td>{{ $postOption->id }}</td>
            <td class="text-center">{{ $postOption->name }}</td>
            <td class="text-center">
                @php
                    $typeLabels = [
                        'options' => 'خيارات',
                        'input' => 'حقل نصي',
                        'select' => 'قائمة منسدلة',
                    ];
                @endphp
                <span class="badge bg-info">{{ $typeLabels[$postOption->type] ?? $postOption->type }}</span>
            </td>
            <td class="text-center" style="vertical-align: middle;">
                <label class="salla-switch" title="حالة الخيار">
                    <input class="status-toggle" type="checkbox" data-id="{{ $postOption->id }}" {{ $postOption->is_active ? 'checked' : '' }}>
                    <span class="salla-slider"></span>
                </label>
            </td>
            <td class="text-center">
                <div class="dropdown">
                    <button class="actions-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom text-end" style="min-width: 160px;">
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('admin.posts.options.edit', [$post->post_id, $postOption->id]) }}">
                                <i class="fas fa-edit text-warning ms-2 w-20px text-center"></i> تعديل
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <button class="dropdown-item text-danger d-flex align-items-center table-delete-btn" data-id="{{ $postOption->id }}" data-name="{{ $postOption->name }}">
                                <i class="fas fa-trash-alt ms-2 w-20px text-center"></i> حذف
                            </button>
                        </li>
                    </ul>
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr class="no-results">
        <td colspan="6" class="text-center py-4">
            <div class="empty-state">
                <i class="fas fa-cogs fa-3x text-muted mb-3"></i>
                <p class="mb-0">لا توجد خيارات متاحة لهذا المنتج</p>
            </div>
        </td>
    </tr>
@endif
