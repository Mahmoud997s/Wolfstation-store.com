@extends('layouts.admin')
@section('title')
    ????? ????????
@endsection

@section('app')
@section('head')
    <link rel="stylesheet" href="{{ asset('admincss/css/admin-salla-master.css') }}">
@endsection

@section('app')
    <div class="salla-header">
        <h4 class="salla-title d-flex align-items-center">
            <i class="fas fa-edit me-3 text-gold"></i>
            <span>????? ??????: {{ $collection->name }}</span>
        </h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.collections.index') }}" class="btn-salla">
                <i class="fas fa-arrow-right me-2"></i> ?????? ???????
            </a>
        </div>
    </div>

    <div class="salla-card p-4">
        <form action="{{ route('admin.collections.update', $collection->collection_id) }}" method="POST" id="collectionForm">
            @csrf
            @method('PUT')

            <!-- ????? ??????? -->
            @if ($errors->any())
                <div class="alert alert-salla-danger mb-4 p-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>???? ??????? ???????:</strong>
                    </div>
                    <ul class="mt-2 mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <!-- ?????? SEO -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-search"></i> ?????? ?????? ????? (SEO)</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="salla-label">??????? ?? ???? <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title', $collection->title) }}" required
                                    placeholder="???? ??????? ??? (??? ?? ???? ??? 55 ? 70 ?????)" minlength="55"
                                    maxlength="70">
                                @error('title')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="mt-2" style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                                    <div class="progress-bar" id="titleProgress" role="progressbar" style="width: 0%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1 text-white-50 small">
                                    <span><span id="titleCount">0</span>/70 ?????</span>
                                    <span id="titleStatus"></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="describe" class="salla-label">????? ?? ???? <span class="text-danger">*</span></label>
                                <textarea class="salla-textarea w-100 @error('describe') is-invalid @enderror" id="describe" name="describe" rows="3"
                                    required placeholder="???? ????? ??? (??? ?? ???? ??? 145 ? 165 ?????)" minlength="145" maxlength="165">{{ old('describe', $collection->describe) }}</textarea>
                                @error('describe')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <div class="mt-2" style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px; overflow: hidden;">
                                    <div class="progress-bar" id="describeProgress" role="progressbar" style="width: 0%"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-1 text-white-50 small">
                                    <span><span id="describeCount">0</span>/165 ?????</span>
                                    <span id="describeStatus"></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="kyword" class="salla-label">??????? ????????? <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('kyword') is-invalid @enderror"
                                    id="kyword" name="kyword" value="{{ old('kyword', $collection->kyword) }}" required
                                    placeholder="???? ??????? ????????? ?????? ??????">
                                @error('kyword')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="url" class="salla-label">?????? (URL) <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('url') is-invalid @enderror"
                                    id="url" name="url" value="{{ old('url', $collection->url) }}" required
                                    placeholder="???? ?????? (URL)">
                                @error('url')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ?????? ?????? -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-sitemap"></i> ?????? ??????</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="salla-label">??? ???????? ?? ?????? <span class="text-danger">*</span></label>
                                <input type="text" class="salla-input w-100 @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name', $collection->name) }}" required
                                    placeholder="??? ???????? ??? ????? ?? ??????">
                                @error('name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="cost" class="salla-label">???????</label>
                                <input type="text" class="salla-input w-100 @error('cost') is-invalid @enderror"
                                    id="cost" name="cost" value="{{ old('cost', $collection->cost ?? '') }}"
                                    placeholder="????: 100">
                                @error('cost')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="le" class="salla-label">LE</label>
                                <input type="text" class="salla-input w-100 @error('le') is-invalid @enderror"
                                    id="le" name="le" value="{{ old('le', $collection->le ?? '') }}"
                                    placeholder="????: 50">
                                @error('le')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Editor Section -->
                <div class="col-12 mb-4">
                    <div class="p-4" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1); border-radius: 12px;">
                        <h5 class="salla-section-title"><i class="fas fa-edit"></i> ????? ????????</h5>
                        <div class="mb-4 p-3 border border-dark rounded bg-dark bg-opacity-25">
                            <div class="row align-items-end">
                                <div class="col-md-3 mb-3">
                                    <label class="salla-label small text-white-50">??? ????</label>
                                    <select id="fontsize" class="salla-select w-100 py-1 px-2 small">
                                        <option value="12px">12px</option>
                                        <option value="14px">14px</option>
                                        <option value="16px">16px</option>
                                        <option value="18px" selected>18px</option>
                                        <option value="20px">20px</option>
                                        <option value="22px">22px</option>
                                        <option value="24px">24px</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="salla-label small text-white-50">?????</label>
                                    <input type="color" id="fontcolor" class="form-control form-control-color w-100 bg-transparent border-0" value="#ffffff" style="height: 38px;">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="salla-label small text-white-50">??? ???????</label>
                                    <select id="header" class="salla-select w-100 py-1 px-2 small">
                                        <option value="h1">h1 - ????? ?????</option>
                                        <option value="h2">h2 - ????? ????</option>
                                        <option value="h3" selected>h3 - ????? ????</option>
                                        <option value="h4">h4 - ????? ????</option>
                                        <option value="h5">h5 - ????? ????</option>
                                        <option value="h6">h6 - ????? ????</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="salla-label small text-white-50">??????????</label>
                                    <div class="d-flex gap-1">
                                        <select id="emojiSelect" class="salla-select flex-grow-1 py-1 px-2 small">
                                            <option value="??">?? ???????</option>
                                            <option value="??">?? ?????</option>
                                            <option value="??">?? ???</option>
                                            <option value="??">?? ???</option>
                                            <option value="??">?? ??? ????</option>
                                            <option value="??">?? ????</option>
                                            <option value="??">?? ??????</option>
                                        </select>
                                        <button type="button" class="btn-salla-sm px-2" onclick="applyFormatting('emoji')">?????</button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn-salla-sm" onclick="applyFormatting('paragraph')"><i class="fas fa-paragraph me-1"></i> ????</button>
                                        <button type="button" class="btn-salla-sm" onclick="applyFormatting('link')"><i class="fas fa-link me-1"></i> ????</button>
                                        <button type="button" class="btn-salla-sm" onclick="applyFormatting('apply')"><i class="fas fa-heading me-1"></i> ????? ?????</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editor" class="salla-label">????? ???????? <span class="text-danger">*</span></label>
                            <textarea class="salla-textarea w-100 @error('text') is-invalid @enderror" id="editor" name="text" rows="12"
                                placeholder="???? ????? ???????? ??? ...">{{ old('text', $collection->text) }}</textarea>
                            @error('text')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top border-dark gap-3">
                    <div class="form-check custom-checkbox-salla">
                        <input class="px-checkbox" type="checkbox" id="confirmData" required>
                        <label class="text-white-50 small ms-2" for="confirmData">
                            ???? ?? ???? ???????? ????? ??????? ????????
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.collections.index') }}" class="btn-salla-danger text-decoration-none d-flex align-items-center">
                            <i class="fas fa-times me-2"></i> ?????
                        </a>
                        <button type="submit" class="btn-salla px-5 fw-bold">
                            <i class="fas fa-save me-2"></i> ??? ?????????
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // ?????? ??? ?????? ???????
        const titleInput = document.getElementById('title');
        const titleCount = document.getElementById('titleCount');
        const titleProgress = document.getElementById('titleProgress');
        const titleStatus = document.getElementById('titleStatus');

        titleInput.addEventListener('input', function() {
            const length = this.value.length;
            titleCount.textContent = length;

            // ???? ?????? ???????
            const percentage = (length / 70) * 100;
            titleProgress.style.width = `${Math.min(percentage, 100)}%`;

            // ????? ????? ???????
            if (length < 55) {
                titleProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                titleStatus.innerHTML = '<span class="text-danger ms-2"><i class="fas fa-times-circle me-1"></i>???? ????</span>';
            } else if (length > 70) {
                titleProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                titleStatus.innerHTML = '<span class="text-danger ms-2"><i class="fas fa-exclamation-circle me-1"></i>???? ????</span>';
            } else {
                titleProgress.style.backgroundColor = 'var(--salla-gold, #aa8318)';
                titleStatus.innerHTML = '<span class="text-gold ms-2"><i class="fas fa-check-circle me-1"></i>?????</span>';
            }
        });

        // ?????? ??? ?????? ?????
        const describeInput = document.getElementById('describe');
        const describeCount = document.getElementById('describeCount');
        const describeProgress = document.getElementById('describeProgress');
        const describeStatus = document.getElementById('describeStatus');

        describeInput.addEventListener('input', function() {
            const length = this.value.length;
            describeCount.textContent = length;

            // ???? ?????? ???????
            const percentage = (length / 165) * 100;
            describeProgress.style.width = `${Math.min(percentage, 100)}%`;

            // ????? ????? ???????
            if (length < 145) {
                describeProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                describeStatus.innerHTML = '<span class="text-danger ms-2"><i class="fas fa-times-circle me-1"></i>???? ????</span>';
            } else if (length > 165) {
                describeProgress.style.backgroundColor = 'var(--salla-danger, #ff4d4d)';
                describeStatus.innerHTML = '<span class="text-danger ms-2"><i class="fas fa-exclamation-circle me-1"></i>???? ????</span>';
            } else {
                describeProgress.style.backgroundColor = 'var(--salla-gold, #aa8318)';
                describeStatus.innerHTML = '<span class="text-gold ms-2"><i class="fas fa-check-circle me-1"></i>?????</span>';
            }
        });

        // ????? ???????? ??? ???????
        titleInput.dispatchEvent(new Event('input'));
        describeInput.dispatchEvent(new Event('input'));

        // ???? ???????
        function applyFormatting(type) {
            const editor = document.getElementById('editor');
            const header = document.getElementById('header').value;
            const fontSize = document.getElementById('fontsize').value;
            const fontColor = document.getElementById('fontcolor').value;
            const selectedText = editor.value.substring(editor.selectionStart, editor.selectionEnd);
            let replacement = '';

            const startPos = editor.selectionStart;
            const endPos = editor.selectionEnd;

            switch (type) {
                case 'paragraph':
                    replacement = `<p style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</p>`;
                    break;
                case 'link':
                    const url = prompt('?????? ????? ??????:', 'http://');
                    if (url !== null && url !== '') {
                        replacement = `<a href="${url}" style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</a>`;
                    } else {
                        return;
                    }
                    break;
                case 'apply':
                    replacement = `<${header} style="font-size: ${fontSize}; color: ${fontColor};">${selectedText}</${header}>`;
                    break;
                case 'emoji':
                    const emoji = document.getElementById('emojiSelect').value;
                    replacement = `${selectedText}${emoji}`;
                    break;
                default:
                    return;
            }

            const newText = editor.value.substring(0, startPos) + replacement + editor.value.substring(endPos);
            editor.value = newText;

            const newCursorPos = startPos + replacement.length;
            editor.setSelectionRange(newCursorPos, newCursorPos);
            editor.focus();
        }
    </script>
@endsection
