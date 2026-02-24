@php
    $title = $title ?? 'المحرر';
    $editorId = $editorId ?? 'home_content_editor';
    $hiddenInputName = $hiddenInputName ?? 'text';
    $placeholder = $placeholder ?? 'اكتب المحتوى هنا... يمكنك استخدام الأدوات أعلاه لتنسيق النص';
    $oldContent = $oldContent ?? '';
@endphp

<div class="card h-100">
    <div class="card-body p-3">
        <h5 class="text-center mb-3 text-info">
            <i class="fas fa-edit ms-2"></i>{{ $title }}
        </h5>

        <div class="mb-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between p-3 bg-light border rounded mb-3"
                style="gap: 10px;">
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <label for="editor_fontsize_{{ $editorId }}" class="mb-0 me-2">الخط:</label>
                    <select id="editor_fontsize_{{ $editorId }}" class="form-select form-select-sm"
                        style="width: auto;">
                        <option value="14px">14px</option>
                        <option value="16px" selected>16px</option>
                        <option value="18px">18px</option>
                        <option value="20px">20px</option>
                        <option value="22px">22px</option>
                        <option value="24px">24px</option>
                    </select>
                </div>

                <div class="d-flex align-items-center" style="gap: 8px;">
                    <label for="editor_fontcolor_{{ $editorId }}" class="mb-0 me-2">اللون:</label>
                    <input type="color" id="editor_fontcolor_{{ $editorId }}" value="#000000"
                        class="form-control form-control-sm p-0" style="width: 45px; height: 35px;">
                </div>

                <div class="d-flex align-items-center" style="gap: 8px;">
                    <label for="editor_header_{{ $editorId }}" class="mb-0 me-2">عنوان:</label>
                    <select id="editor_header_{{ $editorId }}" class="form-select form-select-sm"
                        style="width: auto;">
                        <option value="h1">H1</option>
                        <option value="h2">H2</option>
                        <option value="h3">H3</option>
                        <option value="h4">H4</option>
                        <option value="h5">H5</option>
                        <option value="h6">H6</option>
                    </select>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center justify-content-between p-3 bg-light border rounded mb-3"
                style="gap: 12px;">
                <div class="btn-group btn-group-sm d-flex align-items-center" style="gap: 6px;">
                    <button type="button" class="btn btn-outline-primary"
                        onclick="if(window.richEditors && window.richEditors['{{ $editorId }}']) window.richEditors['{{ $editorId }}'].applyFormatting('paragraph')"
                        title="فقرة">
                        <i class="fas fa-paragraph"></i>
                    </button>

                    <button type="button" class="btn btn-outline-primary"
                        onclick="if(window.richEditors && window.richEditors['{{ $editorId }}']) window.richEditors['{{ $editorId }}'].applyFormatting('header')"
                        title="عنوان">
                        <i class="fas fa-heading"></i>
                    </button>

                    <button type="button" class="btn btn-outline-primary"
                        onclick="if(window.richEditors && window.richEditors['{{ $editorId }}']) window.richEditors['{{ $editorId }}'].applyFormatting('link')"
                        title="رابط">
                        <i class="fas fa-link"></i>
                    </button>
                </div>

                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="button" class="btn btn-sm btn-outline-warning"
                        onclick="if(window.richEditors && window.richEditors['{{ $editorId }}']) window.richEditors['{{ $editorId }}'].applyFormatting('emoji')"
                        title="إيموجي">
                        😊
                    </button>
                    <select id="editor_emoji_select_{{ $editorId }}" class="form-select form-select-sm"
                        style="width: auto;">
                        <option value="😊">😊</option>
                        <option value="😃">😃</option>
                        <option value="😄">😄</option>
                        <option value="😁">😁</option>
                        <option value="😆">😆</option>
                        <option value="😉">😉</option>
                        <option value="🎉">🎉</option>
                        <option value="❤️">❤️</option>
                        <option value="👍">👍</option>
                        <option value="🔥">🔥</option>
                    </select>
                </div>
            </div>
        </div>

        <div id="{{ $editorId }}" contenteditable="true" class="p-3 border rounded bg-white"
            style="min-height: 300px; max-height: 500px; overflow-y: auto;" placeholder="{{ $placeholder }}">
            {!! old($hiddenInputName, $oldContent ?? '') !!}
        </div>

        <input type="hidden" name="{{ $hiddenInputName }}" id="editor_content_input_{{ $editorId }}"
            value="{{ old($hiddenInputName, $oldContent ?? '') }}">
    </div>
</div>
