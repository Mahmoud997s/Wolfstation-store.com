@extends('layouts.admin')

@section('title', '')

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <section class="admin-page">
        {{-- Page Header --}}
        <header class="admin-page__header">
            <div class="admin-page__title-group">
                <h1 class="admin-page__title">
                    <i class="fas fa-edit text-gold"></i>
                    <span>تعديل خيار المنتج: {{ $post->name }}</span>
                </h1>
                <p class="admin-page__subtitle">إدارة الخصائص، الأسعار، وقواعد الظهور لهذا المنتج</p>
            </div>
            <div class="admin-page__actions">
                <a href="{{ route('admin.posts.options.index', $post->post_id) }}" class="btn-salla-danger d-flex align-items-center">
                    <i class="fas fa-arrow-right me-2"></i> العودة للقائمة
                </a>
            </div>
        </header>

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

            <div class="admin-page__grid">
                <!-- Card: البيانات الأساسية -->
                <div class="ws-col-4">
                    <div class="ws-card ws-card--glass">
                        <div class="ws-card__head">
                            <h3 class="ws-card__title">
                                <i class="fas fa-cog"></i> البيانات الأساسية
                            </h3>
                        </div>
                        <div class="ws-card__body">
                            <div class="mb-3">
                                <label for="optionType" class="salla-label">نوع الخيار <span class="text-danger">*</span></label>
                                <select class="salla-select w-100" name="type" id="optionType" required>
                                    <option value="">-- اختر نوع الخيار --</option>
                                    <option value="options" {{ $postOption->type == 'options' ? 'selected' : '' }}>خيارات متعددة (Options)</option>
                                    <option value="select" {{ $postOption->type == 'select' ? 'selected' : '' }}>قائمة منسدلة (Select)</option>
                                    <option value="input" {{ $postOption->type == 'input' ? 'selected' : '' }}>حقل نصي (Input)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="optionName" class="salla-label">اسم الخيار <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100" name="name" id="optionName"
                                    value="{{ old('name', $postOption->name) }}" required placeholder="مثال: المقاس، اللون">
                            </div>

                            <div class="mb-3">
                                <label for="dependsOn" class="salla-label">مرتبط بخيار سابق؟</label>
                                <select class="salla-select w-100" name="depends_on_option_id" id="dependsOn">
                                    <option value="">-- لا يوجد ارتباط --</option>
                                    @foreach($post->postOptions as $prevOption)
                                        @if($prevOption->type == 'select' && $prevOption->id != $postOption->id)
                                            <option value="{{ $prevOption->id }}" {{ $postOption->depends_on_option_id == $prevOption->id ? 'selected' : '' }}>
                                                {{ $prevOption->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-0 {{ $postOption->depends_on_option_id ? '' : 'd-none' }}" id="dependsOnValueWrapper">
                                <label for="dependsOnValue" class="salla-label">القيمة المختارة:</label>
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
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card: قائمة الخيارات والأسعار (ديناميكي) -->
                <div class="ws-col-8">
                    <!-- قسم الخيارات المتعددة -->
                    <div id="optionsSection" class="ws-card ws-card--glass d-none">
                        <div class="ws-card__head">
                            <h3 class="ws-card__title">
                                <i class="fas fa-list-ul"></i> قائمة الخيارات والأسعار
                            </h3>
                            <button type="button" class="btn-salla btn-sm" id="addOptionRow">
                                <i class="fas fa-plus me-1"></i> إضافة خيار
                            </button>
                        </div>
                        <div class="ws-card__body">
                            <div class="table-responsive">
                                <table class="salla-table" id="optionsTable">
                                    <thead>
                                        <tr>
                                            <th width="50%">اسم الخيار</th>
                                            <th width="40%">السعر الإضافي</th>
                                            <th width="10%"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="optionRowTemplate" class="d-none">
                                            <td><input type="text" class="salla-input w-100 option-name" name="options[0][name]"></td>
                                            <td><input type="number" class="salla-input w-100 option-price" name="options[0][price]" step="0.01" min="0"></td>
                                            <td><button type="button" class="btn-salla-danger btn-sm remove-option"><i class="fas fa-trash"></i></button></td>
                                        </tr>
                                        @if ($postOption->type == 'options')
                                            @foreach ($postOption->options as $index => $option)
                                                <tr class="option-row">
                                                    <td><input type="text" class="salla-input w-100 option-name" name="options[{{ $index }}][name]" value="{{ $option->name }}"></td>
                                                    <td><input type="number" class="salla-input w-100 option-price" name="options[{{ $index }}][price]" step="0.01" min="0" value="{{ $option->price }}"></td>
                                                    <td><button type="button" class="btn-salla-danger btn-sm remove-option"><i class="fas fa-trash"></i></button></td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- قسم القائمة المنسدلة -->
                    <div id="selectSection" class="ws-card ws-card--glass d-none">
                        <div class="ws-card__head">
                            <h3 class="ws-card__title">
                                <i class="fas fa-chevron-down"></i> عناصر القائمة المنسدلة
                            </h3>
                            <button type="button" class="btn-salla btn-sm" id="addSelectRow">
                                <i class="fas fa-plus me-1"></i> إضافة عنصر
                            </button>
                        </div>
                        <div class="ws-card__body">
                            <div class="table-responsive">
                                <table class="salla-table" id="selectTable">
                                    <thead>
                                        <tr>
                                            <th width="90%">محتوى العنصر</th>
                                            <th width="10%"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="selectRowTemplate" class="d-none">
                                            <td><input type="text" class="salla-input w-100 select-name" name="selects[0][name]"></td>
                                            <td><button type="button" class="btn-salla-danger btn-sm remove-select"><i class="fas fa-trash"></i></button></td>
                                        </tr>
                                        @if ($postOption->type == 'select')
                                            @foreach ($postOption->selects as $index => $select)
                                                <tr class="select-row">
                                                    <td><input type="text" class="salla-input w-100 select-name" name="selects[{{ $index }}][name]" value="{{ $select->name }}"></td>
                                                    <td><button type="button" class="btn-salla-danger btn-sm remove-select"><i class="fas fa-trash"></i></button></td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- قسم الحقل النصي -->
                    <div id="inputSection" class="ws-card ws-card--glass d-none">
                        <div class="ws-card__head">
                            <h3 class="ws-card__title">
                                <i class="fas fa-i-cursor"></i> إعدادات الحقل النصي
                            </h3>
                        </div>
                        <div class="ws-card__body">
                            <label for="inputPlaceholder" class="salla-label">تلميح الحقل النصي (Placeholder)</label>
                            <input type="text" class="salla-input w-100" name="input_placeholder" id="inputPlaceholder"
                                value="{{ $postOption->type == 'input' && $postOption->inputs->count() > 0 ? $postOption->inputs->first()->name : '' }}"
                                placeholder="مثال: أدخل اسمك">
                        </div>
                    </div>
                </div>

                <!-- أزرار الإجراءات - Footer Card -->
                <div class="ws-col-12 mt-2">
                    <div class="ws-card ws-card--glass" style="background: rgba(212, 175, 55, 0.05);">
                        <div class="ws-card__body d-flex justify-content-end gap-3">
                            <a href="{{ route('admin.posts.options.index', $post->post_id) }}" class="btn-salla-danger px-4">
                                <i class="fas fa-times me-2"></i> إلغاء التغييرات
                            </a>
                            <button type="submit" class="btn-salla px-5 fw-bold">
                                <i class="fas fa-save me-2"></i> حفظ التحديثات
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>

    <script src="{{ asset('js/Admin/post_options/edit.js') }}?v={{ time() }}"></script>
@endsection

