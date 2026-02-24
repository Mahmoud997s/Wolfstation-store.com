<!-- Scoped CSS for Payment Proof Overlay -->
<style>
    #proofOverlay {
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        background: rgba(0, 0, 0, 0.6);
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .overlay-card {
        background: linear-gradient(135deg, rgba(20, 20, 20, 0.85), rgba(30, 30, 30, 0.75));
        backdrop-filter: blur(30px);
        -webkit-backdrop-filter: blur(30px);
        border: 1px solid rgba(212, 175, 55, 0.25);
        border-radius: 20px;
        max-width: 520px;
        width: 92%;
        padding: 0;
        text-align: right;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.6), 0 0 40px rgba(212, 175, 55, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.05);
        animation: overlaySlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        overflow: hidden;
        position: relative;
    }

    .overlay-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 24px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    .overlay-header h3 {
        color: #ffd700;
        font-family: 'Cairo', sans-serif;
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .overlay-close-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(255, 255, 255, 0.05);
        color: #999;
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .overlay-close-btn:hover {
        background: rgba(255, 60, 60, 0.15);
        border-color: rgba(255, 60, 60, 0.4);
        color: #ff4d4d;
    }

    .overlay-body {
        padding: 20px 24px;
    }

    .overlay-details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 20px;
    }

    .overlay-detail-item {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 10px;
        padding: 12px 14px;
    }

    .overlay-detail-item .detail-label {
        color: #888;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .overlay-detail-item .detail-value {
        color: #fff;
        font-size: 15px;
        font-weight: 600;
    }

    .overlay-detail-item .detail-value.gold {
        color: #ffd700;
    }

    .overlay-detail-item.full-width {
        grid-column: 1 / -1;
    }

    .overlay-upload-zone {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(0, 0, 0, 0.3);
        border: 1px dashed rgba(212, 175, 55, 0.3);
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 16px;
        transition: border-color 0.3s;
        cursor: pointer;
    }

    .overlay-upload-zone:hover {
        border-color: rgba(212, 175, 55, 0.7);
    }

    .overlay-upload-zone .upload-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.15), rgba(212, 175, 55, 0.05));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .overlay-upload-zone .upload-text {
        flex-grow: 1;
        overflow: hidden;
    }

    .overlay-upload-zone .upload-text .upload-title {
        color: #ccc;
        font-size: 13px;
        font-weight: 500;
    }

    .overlay-upload-zone .upload-text .upload-filename {
        color: #888;
        font-size: 11px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 2px;
    }

    .overlay-upload-zone .upload-btn-slim {
        background: linear-gradient(135deg, #d4af37, #a08320);
        color: #000;
        border: none;
        padding: 8px 18px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: transform 0.2s;
    }

    .overlay-preview-img {
        max-width: 100%;
        max-height: 120px;
        border-radius: 10px;
        margin-bottom: 12px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .overlay-submit-btn {
        background: linear-gradient(135deg, #d4af37, #a08320);
        color: #000;
        border: none;
        padding: 14px;
        width: 100%;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 800;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.3s;
        box-shadow: 0 4px 20px rgba(212, 175, 55, 0.25);
        font-family: 'Cairo', sans-serif;
    }

    .overlay-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(212, 175, 55, 0.4);
    }

    .overlay-loading-bar {
        height: 3px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 3px;
        overflow: hidden;
        margin-top: 12px;
        display: none;
    }

    .overlay-loading-bar .bar-fill {
        height: 100%;
        width: 30%;
        background: linear-gradient(90deg, transparent, #ffd700, transparent);
        border-radius: 3px;
        animation: loadSlide 1.2s infinite;
    }

    @keyframes overlaySlideIn {
        from { opacity: 0; transform: translateY(30px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes loadSlide {
        from { transform: translateX(-100%); }
        to { transform: translateX(400%); }
    }
</style>

@php
    $isEn = app()->getLocale() == 'en';
    $labels = [
        'title' => $isEn ? 'Payment Proof' : 'إثبات الدفع',
        'order_id' => $isEn ? 'Order ID' : 'رقم الطلب',
        'amount' => $isEn ? 'Amount Due' : 'المبلغ المطلوب',
        'method' => $isEn ? 'Payment Method' : 'وسيلة الدفع',
        'upload_title' => $isEn ? 'Select payment receipt image' : 'اختر صورة إيصال التحويل',
        'upload_filename' => $isEn ? 'No file chosen yet' : 'لم يتم اختيار ملف بعد',
        'upload_btn_slim' => $isEn ? 'Upload' : 'أبلود',
        'submit_btn' => $isEn ? 'Submit Receipt' : 'إرسال الإيصال',
        'loading' => $isEn ? 'Processing...' : 'جاري المعالجة...',
        'error_no_file' => $isEn ? 'Please select a file' : 'يرجى اختيار الملف',
        'error_connection' => $isEn ? 'Connection error' : 'خطأ في الاتصال',
        'success_select' => $isEn ? 'File selected ✓' : 'تم اختيار الملف ✓',
    ];
@endphp

<div id="proofOverlay" style="display: none; {{ $isEn ? 'text-align: left;' : 'text-align: right;' }}">
    <div class="overlay-card" style="{{ $isEn ? 'text-align: left;' : 'text-align: right;' }}">
        <div class="overlay-header">
            <h3>📤 {{ $labels['title'] }}</h3>
            <button class="overlay-close-btn" onclick="closeProofOverlay()" type="button">✕</button>
        </div>

        <div class="overlay-body">
            <div class="overlay-details-grid">
                <div class="overlay-detail-item">
                    <div class="detail-label">{{ $labels['order_id'] }}</div>
                    <div class="detail-value gold" id="overlayOrderId">#----</div>
                </div>
                <div class="overlay-detail-item">
                    <div class="detail-label">{{ $labels['amount'] }}</div>
                    <div class="detail-value gold" dir="ltr" id="overlayOrderAmount">--.--</div>
                </div>
                <div class="overlay-detail-item full-width">
                    <div class="detail-label">{{ $labels['method'] }}</div>
                    <div class="detail-value" id="overlayPaymentMethod">—</div>
                </div>
            </div>

            <label class="overlay-upload-zone" for="overlayFileInput" id="uploadZoneLabel" style="flex-direction: {{ $isEn ? 'row' : 'row-reverse' }};">
                <div class="upload-icon">📁</div>
                <div class="upload-text" style="{{ $isEn ? 'text-align: left;' : 'text-align: right;' }}">
                    <div class="upload-title" id="uploadTitle">{{ $labels['upload_title'] }}</div>
                    <div class="upload-filename" id="uploadFilename">{{ $labels['upload_filename'] }}</div>
                </div>
                <span class="upload-btn-slim">{{ $labels['upload_btn_slim'] }}</span>
                <input type="file" id="overlayFileInput" accept="image/*" style="display:none;" />
            </label>

            <div id="overlayPreview" class="text-center"></div>
            <div id="overlayError" class="text-danger small mb-3 text-center" style="display:none;"></div>
        </div>

        <div class="overlay-footer p-4">
            <button id="overlayUploadBtn" class="overlay-submit-btn" type="button">{{ $labels['submit_btn'] }}</button>
            <div class="overlay-loading-bar" id="overlayLoading">
                <div class="bar-fill"></div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentProofOrderId = null;
    const overlayLabels = @json($labels);

    function openProofOverlay(orderId, amountText, methodName) {
        currentProofOrderId = orderId;
        document.getElementById('overlayOrderId').textContent = '#' + orderId;
        if (amountText) document.getElementById('overlayOrderAmount').textContent = amountText;
        if (methodName) document.getElementById('overlayPaymentMethod').textContent = methodName;
        
        document.getElementById('proofOverlay').style.display = 'flex';
        // Reset state
        document.getElementById('overlayPreview').innerHTML = '';
        document.getElementById('uploadTitle').textContent = overlayLabels.upload_title;
        document.getElementById('uploadTitle').style.color = '#ccc';
        document.getElementById('uploadFilename').textContent = overlayLabels.upload_filename;
        document.getElementById('overlayError').style.display = 'none';
        document.getElementById('overlayLoading').style.display = 'none';
        document.getElementById('overlayUploadBtn').disabled = false;
    }

    function closeProofOverlay() {
        document.getElementById('proofOverlay').style.display = 'none';
    }

    document.getElementById('overlayFileInput').addEventListener('change', function() {
        const container = document.getElementById('overlayPreview');
        const titleEl = document.getElementById('uploadTitle');
        const filenameEl = document.getElementById('uploadFilename');
        const file = this.files[0];
        if (file) {
            titleEl.textContent = overlayLabels.success_select;
            titleEl.style.color = '#38a169';
            filenameEl.textContent = file.name;
            container.innerHTML = `<img src="${URL.createObjectURL(file)}" class="overlay-preview-img">`;
        }
    });

    document.getElementById('overlayUploadBtn').addEventListener('click', function() {
        const fileInput = document.getElementById('overlayFileInput');
        const errorDiv = document.getElementById('overlayError');
        const btn = this;

        if (!fileInput.files.length) {
            errorDiv.style.display = "block";
            errorDiv.innerText = overlayLabels.error_no_file;
            return;
        }

        errorDiv.style.display = "none";
        document.getElementById('overlayLoading').style.display = "block";
        btn.disabled = true;

        const formData = new FormData();
        formData.append('img_pay', fileInput.files[0]);
        formData.append('_token', "{{ csrf_token() }}");

        fetch("/store_proof/" + currentProofOrderId, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location = data.redirect;
            } else {
                errorDiv.style.display = "block";
                errorDiv.innerText = data.message || "Upload Failed / فشل الرفع";
                btn.disabled = false;
                document.getElementById('overlayLoading').style.display = "none";
            }
        })
        .catch(error => {
            errorDiv.style.display = "block";
            errorDiv.innerText = overlayLabels.error_connection;
            btn.disabled = false;
            document.getElementById('overlayLoading').style.display = "none";
        });
    });
</script>
