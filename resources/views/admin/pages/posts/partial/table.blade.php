@if ($posts->count() > 0)
    @foreach ($posts as $post)
        <tr data-id="{{ $post->post_id }}">
            <td>
                <input class="px-checkbox table-checkbox" type="checkbox" value="{{ $post->post_id }}">
            </td>
            <td><span class="text-white-50 small">#{{ $post->post_id }}</span></td>
            <td class="text-center"><span class="text-white fw-medium">{{ $post->name }}</span></td>
            <td class="text-center">
                <span class="text-white-50 small" title="{{ $post->ask }}">
                    {{ Str::limit($post->ask, 30) }}
                </span>
            </td>
            <td class="text-center">
                @php
                    $cat = $cats
                        ->where('cat_id', $post->bab && $post->bab->category ? $post->bab->category->cat_id : null)
                        ->first();
                @endphp
                <span class="badge bg-dark border border-secondary text-light">{{ $cat->name ?? 'لا يوجد' }}</span>
            </td>
            <td class="text-center">
                @php
                    $bab = $babs->where('bab_id', $post->bab_id)->first();
                @endphp
                <span class="badge bg-dark border border-secondary text-light">{{ $bab->name ?? 'لا يوجد' }}</span>
            </td>
            <td class="text-center" style="vertical-align: middle;">
                <label class="salla-switch" title="حالة المنتج">
                    <input class="status-toggle" type="checkbox" 
                        data-id="{{ $post->post_id }}" 
                        data-model="post" 
                        data-column="is_active"
                        {{ $post->is_active ? 'checked' : '' }}>
                    <span class="salla-slider"></span>
                </label>
            </td>
            <td class="text-center" style="vertical-align: middle;">
                <label class="salla-switch" title="الأكثر مبيعاً">
                    <input class="status-toggle" type="checkbox" 
                        data-id="{{ $post->post_id }}" 
                        data-model="post" 
                        data-column="is_best_seller"
                        {{ $post->is_best_seller ? 'checked' : '' }}>
                    <span class="salla-slider"></span>
                </label>
            </td>
            <td class="text-center">
                <div class="dropdown">
                    <button class="btn-salla-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width: 180px; background: #1e1e1e;">
                        <li>
                            <a class="dropdown-item d-flex align-items-center text-white-50 salla-hover" href="{{ route('admin.posts.edit', $post->post_id) }}">
                                <i class="fas fa-edit text-gold ms-2 w-20px text-center"></i> تعديل المنتج
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center text-white-50 salla-hover" href="{{ route('admin.posts.options.index', $post->post_id) }}">
                                <i class="fas fa-cog text-gold ms-2 w-20px text-center"></i> إدارة الخيارات
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center text-white-50 salla-hover" href="{{ route('addnewimg', $post->post_id) }}">
                                <i class="fas fa-images text-gold ms-2 w-20px text-center"></i> إدارة الصور
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center text-white-50 salla-hover" href="{{ route('admin.posts.prices.filter.index', $post->post_id) }}">
                                <i class="fas fa-filter text-gold ms-2 w-20px text-center"></i> فلتر الأسعار
                            </a>
                        </li>
                        <li><hr class="dropdown-divider border-secondary opacity-25"></li>
                        <li>
                            <button class="dropdown-item text-danger d-flex align-items-center table-delete-btn salla-hover" data-id="{{ $post->post_id }}" data-name="{{ $post->name }}">
                                <i class="fas fa-trash-alt ms-2 w-20px text-center"></i> حذف المنتج
                            </button>
                        </li>
                    </ul>
                </div>
            </td>
        </tr>
    @endforeach
@else
    <tr class="no-results">
        <td colspan="9" class="text-center py-5">
            <i class="fas fa-box-open fa-3x text-gold opacity-25 mb-3"></i>
            <p class="text-white-50">لا توجد منتجات متاحة</p>
        </td>
    </tr>
@endif
