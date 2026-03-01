@extends('layouts.admin')

@section('title')
    ╪¬╪╣╪»┘è┘ä ╪º┘ä┘à┘å╪¬╪¼
@endsection

@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        .note-editor.note-frame {
            border: 1px solid rgba(170, 131, 24, 0.2) !important;
            background: rgba(255, 255, 255, 0.02) !important;
            border-radius: 8px !important;
            overflow: hidden;
        }
        .note-toolbar {
            background: rgba(170, 131, 24, 0.05) !important;
            border-bottom: 1px solid rgba(170, 131, 24, 0.1) !important;
        }
        .note-btn {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #fff !important;
        }
        .note-editable {
            background: transparent !important;
            color: #fff !important;
        }
        .note-placeholder {
            color: rgba(255, 255, 255, 0.3) !important;
        }
    </style>
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-edit me-3 text-gold"></i>
            <span>╪¬╪╣╪»┘è┘ä ╪º┘ä┘à┘å╪¬╪¼: {{ $post->name }}</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.posts.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> ╪º┘ä╪╣┘ê╪»╪⌐ ┘ä┘ä┘é╪º╪ª┘à╪⌐
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form action="{{ route('admin.posts.update', $post->post_id) }}" method="post" id="productForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- ╪▒╪│╪º╪ª┘ä ╪º┘ä╪ú╪«╪╖╪º╪í -->
            @if ($errors->any())
                <div class="alert alert-salla-danger mb-4 p-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>┘è┘ê╪¼╪» ╪ú╪«╪╖╪º╪í ┘ü┘è ╪º┘ä┘à╪»╪«┘ä╪º╪¬:</strong>
                    </div>
                    <ul class="mt-2 mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <!-- ┘é╪│┘à ╪º┘ä╪¬╪╡┘å┘è┘ü -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-folder"></i> ╪º┘ä╪¬╪╡┘å┘è┘ü</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cat_id" class="salla-label">╪º┘ä┘é╪│┘à ╪º┘ä╪▒╪ª┘è╪│┘è <span class="text-danger">*</span></label>
                                <select class="salla-select w-100 @error('cat_id') is-invalid @enderror" id="cat_id" name="cat_id" required>
                                    <option value="">╪º╪«╪¬╪▒ ╪º┘ä┘é╪│┘à...</option>
                                    @foreach ($cats as $cat)
                                        <option value="{{ $cat->cat_id }}"
                                            {{ (old('cat_id') ?? ($post->bab && $post->bab->category ? $post->bab->category->cat_id : '')) == $cat->cat_id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('cat_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="form-text text-white-50 small mt-1">╪º╪«╪¬╪▒ ╪º┘ä┘é╪│┘à ╪º┘ä╪▒╪ª┘è╪│┘è ╪ú┘ê┘ä╪º┘ï ┘ä╪╕┘ç┘ê╪▒ ╪º┘ä╪ú┘é╪│╪º┘à ╪º┘ä┘ü╪▒╪╣┘è╪⌐</div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="bab_select" class="salla-label">╪º┘ä┘é╪│┘à ╪º┘ä┘ü╪▒╪╣┘è <span class="text-danger">*</span></label>
                                <select class="salla-select w-100 @error('bab_id') is-invalid @enderror" id="bab_select" name="bab_id" style="display: none;" required>
                                    <option value="">╪º╪«╪¬╪▒ ╪º┘ä┘é╪│┘à ╪º┘ä┘ü╪▒╪╣┘è...</option>
                                    @foreach ($babs as $bab)
                                        <option value="{{ $bab->bab_id }}" data-cat-id="{{ $bab->cat_id }}"
                                            style="display: none;"
                                            {{ (old('bab_id') ?? $post->bab_id) == $bab->bab_id ? 'selected' : '' }}>
                                            {{ $bab->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="noBabsMessage" style="display: none;">
                                    <div class="alert alert-salla-info mb-0 py-2">
                                        <i class="fas fa-info-circle me-2"></i> ┘ä╪º ╪¬┘ê╪¼╪» ╪ú┘é╪│╪º┘à ┘ü╪▒╪╣┘è╪⌐ ┘ä┘ç╪░╪º ╪º┘ä┘é╪│┘à
                                    </div>
                                </div>
                                @error('bab_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ╪¿┘è╪º┘å╪º╪¬ SEO -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-search"></i> ╪¿┘è╪º┘å╪º╪¬ ┘à╪¡╪▒┘â╪º╪¬ ╪º┘ä╪¿╪¡╪½ (SEO)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="salla-label">╪º┘ä╪╣┘å┘ê╪º┘å ┘ü┘è ╪¼┘ê╪¼┘ä <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title', $post->title) }}" required
                                    placeholder="╪º┘â╪¬╪¿ ╪º┘ä╪╣┘å┘ê╪º┘å ┘ç┘å╪º (55-70 ╪¡╪▒┘ü╪º┘ï)" minlength="55" maxlength="70">
                                <div class="mt-2" style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                                    <div class="progress-bar" id="titleProgress" role="progressbar" style="width: 0%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1 text-white-50 small">
                                    <span><span id="titleCount">0</span>/70 ╪¡╪▒┘ü╪º┘ï</span>
                                    <span id="titleStatus"></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="describe" class="salla-label">╪º┘ä┘ê╪╡┘ü ┘ü┘è ╪¼┘ê╪¼┘ä <span class="text-danger">*</span></label>
                                <textarea class="salla-textarea w-100 @error('describe') is-invalid @enderror" id="describe" name="describe" rows="3"
                                    required placeholder="╪º┘â╪¬╪¿ ╪º┘ä┘ê╪╡┘ü ┘ç┘å╪º (145-165 ╪¡╪▒┘ü╪º┘ï)" minlength="145" maxlength="165">{{ old('describe', $post->describe) }}</textarea>
                                <div class="mt-2" style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                                    <div class="progress-bar" id="descProgress" role="progressbar" style="width: 0%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1 text-white-50 small">
                                    <span><span id="descCount">0</span>/165 ╪¡╪▒┘ü╪º┘ï</span>
                                    <span id="descStatus"></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kyword" class="salla-label">╪º┘ä┘â┘ä┘à╪º╪¬ ╪º┘ä┘à┘ü╪¬╪º╪¡┘è╪⌐ (Keywords) <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('kyword') is-invalid @enderror"
                                    id="kyword" name="kyword" value="{{ old('kyword', $post->kyword) }}" required
                                    placeholder="┘â┘ä┘à╪º╪¬ ┘à┘ü╪¬╪º╪¡┘è╪⌐ ┘à┘ü╪╡┘ê┘ä╪⌐ ╪¿┘ü╪º╪╡┘ä╪⌐">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="url" class="salla-label">╪▒╪º╪¿╪╖ ╪º┘ä┘à┘å╪¬╪¼ (URL Slug) <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('url') is-invalid @enderror"
                                    id="url" name="url" value="{{ old('url', $post->url) }}" required
                                    placeholder="┘à╪½╪º┘ä: example-product-name">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ╪º┘ä┘à╪¡╪¬┘ê┘ë ┘ê╪º┘ä╪¿┘è╪º┘å╪º╪¬ ╪º┘ä╪▒╪ª┘è╪│┘è╪⌐ -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-file-alt"></i> ┘à╪¡╪¬┘ê┘ë ╪º┘ä┘à┘å╪¬╪¼</h5>
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="name" class="salla-label">╪º╪│┘à ╪º┘ä┘à┘å╪¬╪¼ ┘ü┘è ╪º┘ä┘à┘ê┘é╪╣ <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $post->name) }}" required
                                    placeholder="╪ú╪»╪«┘ä ╪º╪│┘à ╪º┘ä┘à┘å╪¬╪¼">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="ask" class="salla-label">╪│╪ñ╪º┘ä ╪┤╪º╪ª╪╣ (╪º╪«╪¬┘è╪º╪▒┘è)</label>
                                <input type="text" class="salla-input w-100"
                                    id="ask" name="ask" value="{{ old('ask', $post->ask) }}"
                                    placeholder="╪│╪ñ╪º┘ä ┘è╪╕┘ç╪▒ ╪¿╪¼╪º┘å╪¿ ╪º┘ä┘à┘å╪¬╪¼">
                            </div>

                            <div class="col-12 mb-3">
                                <label for="summernote" class="salla-label">╪º┘ä┘ê╪╡┘ü ╪º┘ä╪¬┘ü╪╡┘è┘ä┘è <span class="text-danger">*</span></label>
                                <textarea id="summernote" name="text" class="@error('text') is-invalid @enderror">{{ old('text', $post->text) }}</textarea>
                                @error('text')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ╪º┘ä┘ê╪│╪º╪ª╪╖ ╪º┘ä┘à╪¬╪╣╪»╪»╪⌐ -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-images"></i> ╪º┘ä┘ê╪│╪º╪ª╪╖ ╪º┘ä┘à╪¬╪╣╪»╪»╪⌐</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="salla-label">╪º┘ä╪╡┘ê╪▒╪⌐ ╪º┘ä╪▒╪ª┘è╪│┘è╪⌐</label>
                                @if($post->img)
                                    <div class="mb-2 p-2" style="background: rgba(0,0,0,0.2); border-radius: 8px; border: 1px dashed rgba(212,175,55,0.3);">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ url('imgs/posts/' . $post->img) }}" alt="Main" class="rounded" style="max-height: 80px; max-width: 120px; object-fit: cover;">
                                            <div>
                                                <small class="text-white-50 d-block">╪º┘ä╪╡┘ê╪▒╪⌐ ╪º┘ä╪¡╪º┘ä┘è╪⌐</small>
                                                <label class="d-flex align-items-center gap-2 text-danger mt-1" style="cursor: pointer;">
                                                    <input type="checkbox" name="delete_img" value="1" style="width: 16px; height: 16px; accent-color: #dc3545;">
                                                    <span class="small"><i class="fas fa-trash-alt me-1"></i> ╪¡╪░┘ü</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="salla-file-input">
                                    <input type="file" name="img" accept="image/*" id="imgInput">
                                    <label for="imgInput" class="w-100">
                                        <i class="fas fa-cloud-upload-alt me-2"></i>
                                        <span id="imgName">{{ $post->img ? '╪¬╪║┘è┘è╪▒ ╪º┘ä╪╡┘ê╪▒╪⌐ ╪º┘ä╪▒╪ª┘è╪│┘è╪⌐...' : '╪▒┘ü╪╣ ╪╡┘ê╪▒╪⌐ ╪▒╪ª┘è╪│┘è╪⌐...' }}</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="salla-label">╪╡┘ê╪▒╪⌐ ╪º┘ä╪¬┘ü╪º╪╡┘è┘ä (Banner)</label>
                                @if($post->imgdes)
                                    <div class="mb-2 p-2" style="background: rgba(0,0,0,0.2); border-radius: 8px; border: 1px dashed rgba(212,175,55,0.3);">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ url('imgs/posts/' . $post->imgdes) }}" alt="Banner" class="rounded" style="max-height: 80px; max-width: 120px; object-fit: cover;">
                                            <div>
                                                <small class="text-white-50 d-block">╪º┘ä╪¿╪º┘å╪▒ ╪º┘ä╪¡╪º┘ä┘è</small>
                                                <label class="d-flex align-items-center gap-2 text-danger mt-1" style="cursor: pointer;">
                                                    <input type="checkbox" name="delete_imgdes" value="1" style="width: 16px; height: 16px; accent-color: #dc3545;">
                                                    <span class="small"><i class="fas fa-trash-alt me-1"></i> ╪¡╪░┘ü</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="salla-file-input">
                                    <input type="file" name="imgdes" accept="image/*" id="imgDesInput">
                                    <label for="imgDesInput" class="w-100">
                                        <i class="fas fa-image me-2"></i>
                                        <span id="imgDesName">{{ $post->imgdes ? '╪¬╪║┘è┘è╪▒ ╪╡┘ê╪▒╪⌐ ╪º┘ä╪¿╪º┘å╪▒...' : '╪▒┘ü╪╣ ╪╡┘ê╪▒╪⌐ ╪¿╪º┘å╪▒...' }}</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="iframe" class="salla-label">┘â┘ê╪» Iframe 1 (┘è┘ê╪¬┘è┘ê╪¿/┘ü┘è╪»┘è┘ê)</label>
                                <input type="text" class="salla-input w-100" id="iframe" name="iframe" value="{{ old('iframe', $post->iframe) }}" placeholder="╪ú╪»╪«┘ä ┘â┘ê╪» iframe">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="iframe2" class="salla-label">┘â┘ê╪» Iframe 2</label>
                                <input type="text" class="salla-input w-100" id="iframe2" name="iframe2" value="{{ old('iframe2', $post->iframe2) }}" placeholder="╪ú╪»╪«┘ä ┘â┘ê╪» iframe ╪Ñ╪╢╪º┘ü┘è">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-dark gap-3">
                    <div class="form-check custom-checkbox-salla">
                        <input class="px-checkbox" type="checkbox" id="confirmData" required>
                        <label class="text-white-50 small ms-2" for="confirmData">
                            ╪ú╪ñ┘â╪» ╪ú┘å ╪¼┘à┘è╪╣ ╪º┘ä╪¬╪╣╪»┘è┘ä╪º╪¬ ╪╡╪¡┘è╪¡╪⌐ ┘ê╪º┘ä┘à╪▒╪º╪¼╪╣╪⌐ ╪º┘â╪¬┘à┘ä╪¬
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.posts.index') }}" class="btn-salla-danger text-decoration-none d-flex align-items-center">
                            <i class="fas fa-times me-2"></i> ╪Ñ┘ä╪║╪º╪í
                        </a>
                        <button type="submit" class="btn-salla px-5 fw-bold">
                            <i class="fas fa-save me-2"></i> ╪¡┘ü╪╕ ╪º┘ä╪¬╪╣╪»┘è┘ä╪º╪¬
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            // Summernote initialization with Salla Style
            $('#summernote').summernote({
                placeholder: '╪º┘â╪¬╪¿ ╪º┘ä┘ê╪╡┘ü ╪º┘ä╪¬┘ü╪╡┘è┘ä┘è ┘ä┘ä┘à┘å╪¬╪¼ ┘ç┘å╪º...',
                tabsize: 2,
                height: 350,
                lang: 'ar-AR',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });

            // File input name update
            $('#imgInput').change(function() {
                $('#imgName').text(this.files[0].name);
            });
            $('#imgDesInput').change(function() {
                $('#imgDesName').text(this.files[0].name);
            });

            // Category Filtering
            function updateBabs() {
                const catId = $('#cat_id').val();
                const babSelect = $('#bab_select');
                const noBabsMessage = $('#noBabsMessage');
                const allBabOptions = babSelect.find('option[data-cat-id]');
                const currentBabId = "{{ $post->bab_id ?? 0 }}";

                babSelect.hide();
                noBabsMessage.hide();
                allBabOptions.hide();

                if (catId) {
                    let hasOptions = false;
                    allBabOptions.each(function() {
                        if ($(this).attr('data-cat-id') === catId) {
                            $(this).show();
                            hasOptions = true;
                        }
                    });

                    if (hasOptions) {
                        babSelect.show().attr('required', true);
                        // If current bab belongs to this cat, select it
                        if (allBabOptions.filter('[value="' + currentBabId + '"][data-cat-id="' + catId + '"]').length > 0) {
                             // Keep current selection
                        } else {
                            // Select first available or keep as is if validation failed
                        }
                    } else {
                        noBabsMessage.show();
                        babSelect.attr('required', false);
                    }
                }
            }

            $('#cat_id').on('change', function() {
                updateBabs();
            });
            updateBabs();

            // SEO Counters & Progress Bars
            function updateSEO(inputSelector, countSelector, progressSelector, statusSelector, min, max) {
                const input = $(inputSelector);
                const count = $(countSelector);
                const progress = $(progressSelector);
                const status = $(statusSelector);

                input.on('input', function() {
                    const len = $(this).val().length;
                    count.text(len);

                    const percent = Math.min((len / max) * 100, 100);
                    progress.css('width', percent + '%');

                    if (len < min) {
                        progress.css('background', '#dc3545');
                        status.text('┘é╪╡┘è╪▒ ╪¼╪»╪º┘ï').css('color', '#dc3545');
                    } else if (len <= max) {
                        progress.css('background', '#aa8318');
                        status.text('┘à╪½╪º┘ä┘è').css('color', '#aa8318');
                    } else {
                        progress.css('background', '#dc3545');
                        status.text('╪╖┘ê┘è┘ä ╪¼╪»╪º┘ï').css('color', '#dc3545');
                    }
                });
                input.trigger('input');
            }

            updateSEO('#title', '#titleCount', '#titleProgress', '#titleStatus', 55, 70);
            updateSEO('#describe', '#descCount', '#descProgress', '#descStatus', 145, 165);
        });
    </script>
@endsection
