/**
 * Manual Pay Overlay & Logic Script
 * Handles: Payment Method Filtering, AJAX Order Submission, Proof Upload Overlay
 * Supports: AR/EN based on <html lang=""> attribute
 */

$(document).ready(function() {
    // initialize
});

// ==========================================
// 0. Localization & Data
// ==========================================
const lang = document.documentElement.lang || 'ar';
const isEn = lang === 'en';

const i18n = {
    ar: {
        choose_method: "-- اختر وسيلة الدفع --",
        details_prompt: '<div class="alert alert-secondary text-center small">يرجى اختيار الوسيلة لعرض التفاصيل</div>',
        crypto_prompt: '<div class="alert alert-info text-center small">يرجى تحديد العملة والشبكة من القائمة أعلاه</div>',
        copy: "📋 نسخ",
        copied: "✔️ تم النسخ",
        uid: "UID",
        account: "Account",
        transfer_num: "رقم التحويل",
        recipient: "الاسم المستلم",
        click_name: "الكليك",
        name: "الاسم",
        bank: "البنك",
        network_warn: "⚠️ تأكد من الشبكة بدقة!",
        uploading: "جاري الرفع...",
        success_upload: "✅ تم الرفع بنجاح!",
        error_upload: "فشل رفع الصورة. يرجى المحاولة.",
        form_error: "حدث خطأ أثناء إرسال الطلب. يرجى المحاولة مرة أخرى.",
        select_valid: "يرجى اختيار وسيلة دفع صالحة.",
        select_proof: "يرجى اختيار صورة الإيصال أولاً."
    },
    en: {
        choose_method: "-- Select Payment Method --",
        details_prompt: '<div class="alert alert-secondary text-center small">Please select a method to view details</div>',
        crypto_prompt: '<div class="alert alert-info text-center small">Please select Coin and Network above</div>',
        copy: "📋 Copy",
        copied: "✔️ Copied",
        uid: "UID",
        account: "Account",
        transfer_num: "Transfer #",
        recipient: "Receiver",
        click_name: "CliQ Alias",
        name: "Name",
        bank: "Bank",
        network_warn: "⚠️ Ensure correct network!",
        uploading: "Uploading...",
        success_upload: "✅ Uploaded Successfully!",
        error_upload: "Upload failed. Please try again.",
        form_error: "Error submitting order. Please try again.",
        select_valid: "Please select a valid payment method.",
        select_proof: "Please select the receipt image first."
    }
};

const txt = isEn ? i18n.en : i18n.ar;

// Payment Methods Data
const wallets = {
    global: [
      { name: isEn ? "💰 Crypto" : "💰 عملات رقمية", value: "crypto" },
      { name: "Binance 💱", value: "Binance" },
      { name: "Payeer 🌐", value: "Payeer" }
    ],
    jordan: [
      { name: isEn ? "🟢 Zain Cash" : "🟢 محفظة زين – Zain Cash", value: "زين كاش" },
      { name: isEn ? "🟠 Orange Money" : "🟠 محفظة أورنج – Orange Money", value: "أورنج موني" },
      { name: isEn ? "📱 CliQ" : "📱 CliQ – كليك", value: "كليك" },
      { name: isEn ? "🟩 uWallet" : "🟩 uWallet – أمنية", value: "uWallet – أمنية" }
    ],
    egypt: [
      { name: isEn ? "🔴 Vodafone Cash" : "🔴 فودافون كاش", value: "فودافون كاش" },
      { name: isEn ? "🟢 Etisalat Cash" : "🟢 اتصالات كاش", value: "اتصالات كاش" }
    ],
    ksa: [
      { name: "💳 Mada", value: "مدى" },
      { name: "💰 STC Pay", value: "STC Pay" }
    ]
};

// ==========================================
// 1. Payment Method Filtering Logic
// ==========================================

function filterCards() {
    const country = $('#countrySelect').val();
    const $methodSelect = $('#methodSelect');
    const $methodContainer = $('#methodContainer');
    
    // Reset
    $methodSelect.empty().append(`<option value="">${txt.choose_method}</option>`);
    $('#paymentDetailsArea').html(txt.details_prompt);
    $('#cryptoOptions').hide();

    if (wallets[country]) {
        $methodContainer.show();
        wallets[country].forEach(opt => {
            $methodSelect.append(new Option(opt.name, opt.value));
        });
    } else {
        $methodContainer.hide();
    }
}

function showSelectedCard() {
    const method = $('#methodSelect').val();
    const country = $('#countrySelect').val();
    const $detailsArea = $('#paymentDetailsArea');
    const $cryptoOptions = $('#cryptoOptions');

    // Update Hidden Input for Form
    $('#selectedPaymentMethodInput').val(method);

    // Reset
    $detailsArea.empty();
    $cryptoOptions.hide();

    if (!method) return;

    if (method === 'crypto') {
        $cryptoOptions.show();
        $detailsArea.html(txt.crypto_prompt);
        return;
    }

    // Render Card Layout based on Method
    let cardContent = '';
    
    // Helper to generate generic card
    const makeCard = (title, fields, colorClass = 'text-gold') => {
        let fieldsHtml = fields.map(f => `<p class="mb-1 text-white">${f.label}: <strong class="${colorClass} font-monospace fs-5">${f.val}</strong></p>`).join('');
        let copyBtn = fields[0] && fields[0].copy ? `<button type="button" class="btn btn-sm btn-outline-gold mt-2" onclick="copyToClipboard('${fields[0].val}')">${txt.copy} ${fields[0].label}</button>` : ''; // Copy first field
        
        return `
            <div class="card payment-card p-3 border-gold bg-transparent text-center fade-in">
                <h3 class="${colorClass}">${title}</h3>
                ${fieldsHtml}
                ${copyBtn}
            </div>`;
    };

    if (country === 'jordan') {
        if (method === 'زين كاش') {
            cardContent = makeCard(isEn ? "🟢 Zain Cash" : "🟢 محفظة زين", [{label: txt.transfer_num, val: "079XXXXXXX", copy:true}, {label: txt.recipient, val: "محمد أحمد"}]);
        } else if (method === 'أورنج موني') {
            cardContent = makeCard(isEn ? "🟠 Orange Money" : "🟠 محفظة أورنج", [{label: txt.transfer_num, val: "077XXXXXXX", copy:true}, {label: txt.recipient, val: "محمد أحمد"}]);
        } else if (method === 'كليك') {
            cardContent = makeCard("📱 CliQ", [{label: txt.click_name, val: "WFS", copy:true}, {label: txt.name, val: "حاتم بلال طلال بشناق"}, {label: txt.bank, val: "الاتحاد"}]);
        } else if (method === 'uWallet – أمنية') {
             cardContent = makeCard(isEn ? "🟩 uWallet" : "🟩 uWallet – أمنية", [{label: txt.transfer_num, val: "078XXXXXXX", copy:true}, {label: txt.recipient, val: "محمد أحمد"}]);
        }
    } else if (country === 'global') {
        if (method === 'Binance') {
            cardContent = makeCard("Binance 💱", [{label: txt.uid, val: "818005388", copy:true}]);
        } else if (method === 'Payeer') {
            cardContent = makeCard("Payeer 🌐", [{label: txt.account, val: "P12345678", copy:true}]);
        }
    } else {
        // Fallback or unfinished countries
        cardContent = `<div class="alert alert-warning text-center">Contact support for ${method}</div>`;
    }

    $detailsArea.html(cardContent);
}

// Crypto Logic
$('#cryptoCoin').change(updateCryptoNetwork);
function updateCryptoNetwork() {
    const coin = $('#cryptoCoin').val();
    const $net = $('#cryptoNetwork');
    $net.empty().append(`<option value="">${isEn ? 'Network' : 'الشبكة'}</option>`);
    
    const networks = {
        USDT: ["TRC20 (Tron)", "BEP20 (BSC)", "Polygon", "ERC20"],
        BTC: ["Bitcoin", "BEP20"],
        ETH: ["ERC20", "Arbitrum", "Base", "BEP20"],
        BNB: ["BEP20", "opBNB"]
    };

    if (networks[coin]) {
        networks[coin].forEach(n => $net.append(new Option(n, n)));
    }
}

$('#cryptoNetwork').change(function() {
    const coin = $('#cryptoCoin').val();
    const net = $(this).val();
    if (coin && net) {
        // Simplified mapping for demo
        const addressMap = {
            'USDT-TRC20 (Tron)': 'TFECxuqZUteDjXD7gmcyGkn9LyGRSYJUGr',
            'BTC-Bitcoin': '1ALSTB4ynzM3hqsifPJvNQJRJ3JOygYqyG7'
        };
        const key = `${coin}-${net}`;
        const address = addressMap[key] || '0x661c69da46cb60d3fad1116e196f7360fb032be1'; 
        
        // Update input
        $('#selectedPaymentMethodInput').val(`${coin} - ${net}`);

        const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${address}`;
        
        const html = `
            <div class="card payment-card p-3 border-gold bg-transparent text-center fade-in">
                <h4 class="text-gold">${coin} - ${net}</h4>
                <img src="${qrUrl}" class="mx-auto my-2 rounded border border-secondary" style="max-width:120px">
                <p class="mb-1 text-white text-break small font-monospace">${address}</p>
                <button type="button" class="btn btn-sm btn-outline-gold mt-2" onclick="copyToClipboard('${address}')">${txt.copy} Address</button>
                <div class="text-danger small mt-2">${txt.network_warn}</div>
            </div>`;
        $('#paymentDetailsArea').html(html);
    }
});


// ==========================================
// 2. Utils
// ==========================================
function copyToClipboard(text) {
    if (!text) return;
    navigator.clipboard.writeText(text).then(() => {
        const btn = event.target;
        const original = btn.innerHTML;
        btn.innerHTML = txt.copied;
        btn.classList.remove('btn-outline-gold');
        btn.classList.add('btn-success');
        setTimeout(() => {
            btn.innerHTML = original;
            btn.classList.add('btn-outline-gold');
            btn.classList.remove('btn-success');
        }, 1500);
    });
}


// ==========================================
// 3. AJAX Form Submission & Modal
// ==========================================
$('#paymentForm').on('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const btn = $('#submitBtn');
    const loading = $('#loadingMsg');

    if (!$('#selectedPaymentMethodInput').val()) {
        alert(txt.select_valid);
        return;
    }

    btn.hide();
    loading.show();

    // Use AJAX to submit
    $.ajax({
        url: $(form).attr('action'),
        method: 'POST',
        data: new FormData(form),
        processData: false,
        contentType: false,
        headers: {
            'X-Requested-With': 'XMLHttpRequest', // Mark as AJAX
            'Accept': 'application/json'
        },
        success: function(response) {
            loading.hide();
            const proofModal = new bootstrap.Modal(document.getElementById('uploadProofModal'));
            proofModal.show();
        },
        error: function(xhr) {
            loading.hide();
            btn.show();
            console.error(xhr);
            alert(txt.form_error);
        }
    });
});

// ==========================================
// 4. Proof Upload Handlers
// ==========================================
function previewProof(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#proofPreview').attr('src', e.target.result).show();
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function submitProof() {
    const fileInput = document.getElementById('proofFile');
    if (fileInput.files.length === 0) {
        alert(txt.select_proof);
        return;
    }

    const mainAction = $('#paymentForm').attr('action');
    const orderId = ((mainAction.split('addordercon/')[1]) || mainAction.split('/').pop()); // robust parse
    
    // We expect mainAction to contain /addordercon/ID
    // If we're successful, we upload to /store-proof/ID
    // Let's rely on standard Laravel route structure
    // Route::post('store-proof/{order_id}', ...)->name('store_proof');
    // If we can't parse ID easily, we are in trouble.
    // However, Blade action is explicit: route('addordercon', $order->order_id)
    
    // Construct Upload URL
    // Replace 'addordercon' with 'store-proof' in the URL path segment
    const uploadUrl = mainAction.replace(/addordercon\/?/, 'store-proof/');

    const formData = new FormData($('#proofForm')[0]);

    const btn = $('#proofForm button');
    const progress = $('#uploadProgress');
    const progressBar = progress.find('.progress-bar');

    btn.prop('disabled', true).text(txt.uploading);
    progress.removeClass('d-none');

    $.ajax({
        url: uploadUrl,
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
       xhr: function() {
            const xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function(evt) {
                if (evt.lengthComputable) {
                    const percentComplete = (evt.loaded / evt.total) * 100;
                    progressBar.width(percentComplete + '%');
                }
            }, false);
            return xhr;
        },
        success: function(response) {
            progressBar.removeClass('bg-warning').addClass('bg-success');
            btn.text(txt.success_upload);
            setTimeout(() => {
                // Redirect to alfatoora
                // Replace 'store-proof' with 'alfatoora'
                window.location.href = uploadUrl.replace(/store-proof\/?/, 'alfatoora/');
            }, 1500);
        },
        error: function() {
            alert(txt.error_upload);
            btn.prop('disabled', false).text('🚀 ' + (isEn ? "Submit Proof" : "إرسال الإيصال"));
            progress.addClass('d-none');
        }
    });
}
