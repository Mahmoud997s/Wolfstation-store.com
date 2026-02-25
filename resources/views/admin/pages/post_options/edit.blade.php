@extends('layouts.admin')

@section('title')
    تعديل خيار المنتج
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-edit me-3 text-gold"></i>
            <span>تعديل خيار المنتج: {{ $post->name }}</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.posts.options.index', $post->post_id) }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        @if (session('success'))
            <div class="alert alert-salla-success mb-4 p-3">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-salla-danger mb-4 p-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>يوجد أخطاء في المدخلات:</strong>
                </div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.posts.options.update', [$post->post_id, $postOption->id]) }}" method="POST" id="optionForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="post_id" value="{{ $post->post_id }}">

            <!-- القسم الأول: البيانات الأساسية -->
            <div class="p-4 mb-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                <h5 class="salla-section-title"><i class="fas fa-cog"></i> البيانات الأساسية</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="optionType" class="salla-label">نوع الخيار <span class="text-danger">*</span></label>
                        <select class="salla-select w-100" name="type" id="optionType" required>
                            <option value="">-- اختر نوع الخيار --</option>
                            <option value="options" {{ $postOption->type == 'options' ? 'selected' : '' }}>خيارات متعددة (Options)</option>
                            <option value="select" {{ $postOption->type == 'select' ? 'selected' : '' }}>قائمة منسدلة (Select)</option>
                            <option value="input" {{ $postOption->type == 'input' ? 'selected' : '' }}>حقل نصي (Input)</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="optionName" class="salla-label">اسم الخيار <span class="text-danger">*</span></label>
                        <input type="text" class="salla-input w-100" name="name" id="optionName"
                            value="{{ old('name', $postOption->name) }}" required placeholder="مثال: المقاس، اللون">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="dependsOn" class="salla-label">مرتبط بخيار سابق؟ (اختياري)</label>
                        <select class="salla-select w-100" name="depends_on_option_id" id="dependsOn">
                            <option value="">-- لا يوجد ارتباط (خيار أساسي) --</option>
                            @foreach($post->postOptions as $prevOption)
                                @if($prevOption->type == 'select' && $prevOption->id != $postOption->id)
                                    <option value="{{ $prevOption->id }}" {{ $postOption->depends_on_option_id == $prevOption->id ? 'selected' : '' }}>
                                        {{ $prevOption->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <div class="form-text text-white-50 small mt-1">اختر الخيار الذي تعتمد عليه هذه الباقة (مثلاً: المنصة)</div>
                    </div>

                    <div class="col-md-6 mb-3 {{ $postOption->depends_on_option_id ? '' : 'd-none' }}" id="dependsOnValueWrapper">
                        <label for="dependsOnValue" class="salla-label">عندما تكون القيمة المختارة هي:</label>
                        <select class="salla-select w-100" name="depends_on_value" id="dependsOnValue">
                            <option value="">-- اختر القيمة --</option>
                            @if($postOption->depends_on_option_id)
                                @php
                                    $parentOption = \App\Models\PostOption::with(['options', 'selects'])->find($postOption->depends_on_option_id);
                                    $parentValues = [];
                                    if($parentOption) {
                                        if($parentOption->type == 'options') $parentValues = $parentOption->options->pluck('name');
                                        elseif($parentOption->type == 'select') $parentValues = $parentOption->selects->pluck('name');
                                    }
                                @endphp
                                @foreach($parentValues as $val)
                                    <option value="{{ $val }}" {{ $postOption->depends_on_value == $val ? 'selected' : '' }}>{{ $val }}</option>
                                @endforeach
                            @endif
                        </select>
                        <div class="form-text text-white-50 small mt-1">هذا الخيار سيظهر فقط عندما يختار المستخدم هذه القيمة</div>
                    </div>
                </div>
            </div>

            <!-- قسم الخيارات المتعددة -->
            <div id="optionsSection" class="d-none mb-4">
                <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="salla-section-title mb-0"><i class="fas fa-list-ul"></i> قائمة الخيارات والأسعار</h5>
                        <button type="button" class="btn-salla btn-sm" id="addOptionRow">
                            <i class="fas fa-plus me-1"></i> إضافة خيار
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="salla-table" id="optionsTable">
                            <thead>
                                <tr>
                                    <th width="50%">اسم الخيار</th>
                                    <th width="40%">السعر الإضافي (اختياري)</th>
                                    <th width="10%">الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="optionRowTemplate" class="d-none">
                                    <td>
                                        <input type="text" class="salla-input w-100 option-name" name="options[0][name]">
                                    </td>
                                    <td>
                                        <input type="number" class="salla-input w-100 option-price" name="options[0][price]" step="0.01" min="0">
                                    </td>
                                    <td>
                                        <button type="button" class="btn-salla-danger btn-sm remove-option">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @if ($postOption->type == 'options' && $postOption->options->count() > 0)
                                    @foreach ($postOption->options as $index => $option)
                                        <tr class="option-row">
                                            <td>
                                                <input type="text" class="salla-input w-100 option-name"
                                                    name="options[{{ $index }}][name]"
                                                    value="{{ $option->name }}">
                                            </td>
                                            <td>
                                                <input type="number" class="salla-input w-100 option-price"
                                                    name="options[{{ $index }}][price]" step="0.01"
                                                    min="0" value="{{ $option->price }}">
                                            </td>
                                            <td>
                                                <button type="button" class="btn-salla-danger btn-sm remove-option">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- قسم القائمة المنسدلة -->
            <div id="selectSection" class="d-none mb-4">
                <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="salla-section-title mb-0"><i class="fas fa-chevron-down"></i> عناصر القائمة المنسدلة</h5>
                        <button type="button" class="btn-salla btn-sm" id="addSelectRow">
                            <i class="fas fa-plus me-1"></i> إضافة عنصر
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="salla-table" id="selectTable">
                            <thead>
                                <tr>
                                    <th width="90%">محتوى العنصر</th>
                                    <th width="10%">الإجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="selectRowTemplate" class="d-none">
                                    <td>
                                        <input type="text" class="salla-input w-100 select-name" name="selects[0][name]">
                                    </td>
                                    <td>
                                        <button type="button" class="btn-salla-danger btn-sm remove-select">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @if ($postOption->type == 'select' && $postOption->selects->count() > 0)
                                    @foreach ($postOption->selects as $index => $select)
                                        <tr class="select-row">
                                            <td>
                                                <input type="text" class="salla-input w-100 select-name"
                                                    name="selects[{{ $index }}][name]"
                                                    value="{{ $select->name }}">
                                            </td>
                                            <td>
                                                <button type="button" class="btn-salla-danger btn-sm remove-select">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- قسم الحقل النصي -->
            <div id="inputSection" class="d-none mb-4">
                <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                    <h5 class="salla-section-title"><i class="fas fa-i-cursor"></i> إعدادات الحقل النصي</h5>
                    <div class="mb-0">
                        <label for="inputPlaceholder" class="salla-label">تلميح الحقل النصي (Placeholder)</label>
                        <input type="text" class="salla-input w-100" name="input_placeholder" id="inputPlaceholder"
                            value="{{ $postOption->type == 'input' && $postOption->inputs->count() > 0 ? $postOption->inputs->first()->name : '' }}"
                            placeholder="مثال: أدخل اسمك">
                        <div class="form-text text-white-50 small mt-1">النص الذي سيظهر داخل الحقل النصي كتوجيه للمستخدم</div>
                    </div>
                </div>
            </div>

            <!-- أزرار الإجراءات -->
            <div class="d-flex justify-content-end gap-2 mt-4 pt-4 border-top border-dark">
                <a href="{{ route('admin.posts.options.index', $post->post_id) }}" class="btn-salla-danger text-decoration-none d-flex align-items-center">
                    <i class="fas fa-times me-2"></i> إلغاء
                </a>
                <button type="submit" class="btn-salla px-5 fw-bold">
                    <i class="fas fa-save me-2"></i> تحديث الخيار
                </button>
            </div>
        </form>
    </div>

    <script src="{{ asset('js/Admin/post_options/edit.js') }}?v={{ time() }}"></script>
@endsection
