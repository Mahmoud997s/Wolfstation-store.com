@extends('layouts.home')

@section('content')

<!-- Scoped CSS for Premium Checkout -->
<style>
    :root {
        --wolf-gold: #d4af37;
        --wolf-gold-hover: #b5952f;
        --wolf-dark: #080808;
        --wolf-surface: #121212;
        --wolf-surface-lighter: #1a1a1a;
        --wolf-border: #333;
        --wolf-text-main: #ffffff;
        --wolf-text-muted: #aaaaaa;
    }

    /* Container & Layout */
    .checkout-container {
        max-width: 1320px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .checkout-row {
        --bs-gutter-x: 24px;
        --bs-gutter-y: 24px;
        align-items: flex-start; /* Ensure top alignment */
    }

    /* Cards */
    .checkout-card {
        background: var(--wolf-surface);
        border: 1px solid var(--wolf-border);
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        height: 100%;
        transition: border-color 0.3s ease;
    }

    .checkout-card:hover {
        border-color: rgba(212, 175, 55, 0.3);
    }

    /* Headings */
    .checkout-title {
        color: var(--wolf-gold);
        font-family: 'Cairo', sans-serif;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 2px solid rgba(212, 175, 55, 0.1);
        padding-bottom: 15px;
        margin-top: 0 !important; /* Force no top margin */
    }

    .step-number {
        background: var(--wolf-gold);
        color: #000;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
    }

    /* Form Elements */
    .form-label {
        color: var(--wolf-text-main);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        background-color: var(--wolf-dark) !important;
        border: 1px solid var(--wolf-border) !important;
        border-radius: 8px !important;
        color: #fff !important;
        height: 46px !important;
        padding: 10px 15px !important;
        font-size: 14px !important;
        transition: all 0.3s ease;
        text-align: right !important; /* Force RTL text inside inputs */
        direction: rtl !important;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--wolf-gold) !important;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15) !important;
        background-color: #000 !important;
    }

    textarea.form-control {
        height: auto !important;
        min-height: 100px;
    }

    /* Custom Checkbox Container */
    .form-check {
        display: flex;
        align-items: center;
        justify-content: flex-start; 
        padding-left: 0 !important;
        padding-right: 0 !important;
        margin-bottom: 10px;
        gap: 10px; /* Space between box and text */
    }
    
    .form-check-input {
        background-color: var(--wolf-dark);
        border-color: var(--wolf-border);
        width: 18px;
        height: 18px;
        margin-top: 0 !important;
        cursor: pointer;
        float: none !important; /* Disable Bootstrap float */
        margin-left: 0 !important; /* Disable Bootstrap margin */
        flex-shrink: 0;
    }

    .form-check-label {
        color: var(--wolf-text-muted);
        font-size: 13px;
        cursor: pointer;
        margin-top: 2px;
    }

    .form-check-input:checked {
        background-color: var(--wolf-gold);
        border-color: var(--wolf-gold);
    }

    .form-check-label {
        color: var(--wolf-text-muted);
        font-size: 13px;
        cursor: pointer;
        padding-right: 8px;
    }

    /* Summary Items */
    .summary-item {
        display: flex;
        align-items: flex-start;
        padding: 16px 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .summary-item:last-child {
        border-bottom: none;
    }

    .item-img {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        border: 1px solid var(--wolf-border);
        object-fit: cover;
        flex-shrink: 0;
    }

    .item-details {
        flex-grow: 1;
        padding-right: 15px;
    }

    .item-title {
        color: #fff;
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }

    .item-options {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 5px;
    }

    .option-badge {
        background: rgba(40, 40, 40, 0.8);
        border: 1px solid rgba(212, 175, 55, 0.3);
        color: #ddd;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 150px;
        cursor: help;
    }

    .payment-methods-banner {
        background: rgba(0,0,0,0.2);
        border: 1px dashed rgba(212, 175, 55, 0.4);
        border-radius: 8px;
        padding: 10px;
        margin-top: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .payment-methods-banner img {
        height: 24px;
        opacity: 0.85;
        transition: transform 0.2s;
        background: #fff;
        padding: 2px 4px;
        border-radius: 4px;
    }
    
    .payment-methods-banner img:hover {
        transform: scale(1.1);
        opacity: 1;
    }

    .item-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 8px;
    }

    .qty-badge {
        background: rgba(255,255,255,0.1);
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 11px;
        color: #ddd;
    }

    .item-price {
        color: var(--wolf-gold);
        font-weight: bold;
        font-size: 15px;
    }

    /* Totals Section */
    .totals-card {
        background: rgba(0,0,0,0.2);
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 14px;
        color: var(--wolf-text-muted);
    }

    .total-row.final {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 15px;
        margin-bottom: 0;
        color: #fff;
        font-size: 18px;
        font-weight: bold;
    }

    .total-amount {
        color: var(--wolf-gold);
    }

    /* Submit Button */
    .btn-submit {
        background: linear-gradient(135deg, var(--wolf-gold), #a08320);
        color: #000;
        border: none;
        padding: 16px;
        width: 100%;
        border-radius: 10px;
        font-size: 18px;
        font-weight: 800;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.3s;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
        margin-top: 24px;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        color: #000; /* Ensure text remains sleek black */
    }

    /* Payment Methods */
    .payment-method-card {
        background: #000;
        border: 1px dashed var(--wolf-border);
        border-radius: 8px;
        padding: 15px;
        margin-top: 15px;
        text-align: center;
        display: none;
    }
    
    .payment-method-card.show {
        display: block;
        border-color: var(--wolf-gold);
        animation: fadeIn 0.4s ease;
    }

    .copy-btn {
        background: #222;
        color: var(--wolf-gold);
        border: 1px solid var(--wolf-border);
        padding: 6px 12px;
        border-radius: 6px;
        margin-top: 8px;
        font-size: 12px;
        transition: all 0.2s;
    }

    .copy-btn:hover {
        border-color: var(--wolf-gold);
        background: #333;
    }

    /* Phone Input Group */
    .phone-input-group {
        display: flex;
        direction: ltr !important; 
        background: var(--wolf-dark);
        border: 1px solid var(--wolf-border) !important;
        border-radius: 8px !important;
        overflow: hidden;
        transition: border-color 0.3s;
        height: 46px;
    }

    .phone-input-group:focus-within {
        border-color: var(--wolf-gold) !important;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15);
    }

    .country-code-select {
        background: var(--wolf-surface-lighter) !important;
        border: none !important;
        border-right: 1px solid var(--wolf-border) !important;
        border-radius: 0 !important;
        color: #fff !important;
        width: 100px !important;
        min-width: 100px;
        height: 100% !important;
        padding: 0 10px !important;
        font-size: 14px !important;
        cursor: pointer;
        text-align: center !important;
        appearance: none;
        -webkit-appearance: none;
    }

    .phone-input {
        flex: 1;
        background: transparent !important;
        border: none !important;
        border-radius: 0 !important;
        color: #fff !important;
        height: 100% !important;
        padding: 10px 15px !important;
        font-size: 14px !important;
        direction: ltr !important;
        text-align: left !important;
    }

    .phone-input::placeholder {
        text-align: right !important;
        direction: rtl !important;
        color: var(--wolf-text-muted) !important;
    }
</style>

@include('partials.proof_overlay')

<div class="checkout-container">
    <div class="checkout-row row">
        <!-- Left Column: Final Details & Submit -->
        <div class="col-lg-7 order-2 order-lg-1">
            <div class="checkout-card">
                <h2 class="checkout-title">
                    <span class="step-number">١</span>
                    بيانات السداد والطلب
                </h2>

                <form method="POST" action="{{ route('addordercon', 0) }}" id="paymentForm">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label">دولة التحويل <span style="color:red">*</span></label>
                        <select id="country" class="form-select" onchange="filterCards()" required>
                            <option value="">-- اختر الدولة --</option>
                            <option value="jordan">الأردن 🇯🇴</option>
                            <option value="global">محافظ دولية 🌐</option>
                        </select>
                    </div>

                    <div id="methodContainer" class="mb-4" style="display:none;">
                        <label class="form-label">وسيلة الدفع <span style="color:red">*</span></label>
                        <select id="method" class="form-select" onchange="showSelectedCard()" name="payment_method_select"></select>
                    </div>

                    <!-- Crypto Selection Extra -->
                    <div id="cryptoTypeContainer" class="mb-4" style="display:none;">
                        <label class="form-label">نوع العملة الرقمية</label>
                        <select id="cryptoType" class="form-select" name="crypto_type">
                            <option disabled selected value="">-- اختر العملة --</option>
                            <option value="USDT">USDT 💵</option>
                            <option value="BTC">Bitcoin 🟠</option>
                            <option value="ETH">Ethereum 🔵</option>
                            <option value="BNB">BNB 🟡</option>
                        </select>
                    </div>

                    <div id="networkTypeContainer" class="mb-4" style="display:none;">
                        <label class="form-label">الشبكة</label>
                        <select id="networkType" class="form-select" name="crypto_network">
                            <option disabled selected value="">-- اختر الشبكة --</option>
                        </select>
                    </div>

                    <!-- Dynamic Card Content -->
                    <div id="cardsContainer">
                        <div class="payment-method-card" id="dynamicCard">
                            <h4 id="dynamicTitle" style="color: var(--wolf-gold);"></h4>
                            <p style="margin: 10px 0; font-family: monospace; word-break: break-all;" id="dynamicWallet"></p>
                            <button type="button" class="copy-btn">نسخ عنوان المحفظة</button>
                            <div class="mt-3">
                                <img id="dynamicQR" src="" style="width: 120px; border-radius: 8px;">
                            </div>
                        </div>

                        <!-- Binance -->
                        <div class="payment-method-card" data-country="global" data-method="Binance">
                            <h4 style="color: var(--wolf-gold);">Binance ID 💱</h4>
                            <p style="margin: 10px 0; font-size: 18px; font-weight: bold;">818005388</p>
                            <button type="button" class="copy-btn" data-copy="818005388">نسخ الـ ID</button>
                        </div>

                        <!-- Zain Cash -->
                        <div class="payment-method-card" data-country="jordan" data-method="زين كاش">
                            <h4 style="color: var(--wolf-gold);">Zain Cash 🟢</h4>
                            <p style="margin: 10px 0; font-size: 18px; font-weight: bold;">0796333919</p>
                            <p style="font-size: 12px; color: var(--wolf-text-muted);">باسم: محمد أحمد</p>
                            <button type="button" class="copy-btn" data-copy="0796333919">نسخ الرقم</button>
                        </div>

                        <!-- CliQ -->
                        <div class="payment-method-card" data-country="jordan" data-method="كليك">
                            <h4 style="color: var(--wolf-gold);">CliQ 📱</h4>
                            <p style="margin: 5px 0;">الاسم: Hatem Bilal Talal Bushnaq</p>
                            <p style="margin: 5px 0;">الاسم المستعار: <strong id="clickCode">WFS</strong></p>
                            <p style="margin: 5px 0;">البنك: بنك الاتحاد</p>
                            <button type="button" class="copy-btn" data-copy="WFS">نسخ الاسم المستعار</button>
                        </div>

                        <!-- Payeer -->
                        <div class="payment-method-card" data-country="global" data-method="Payeer">
                            <h4 style="color: var(--wolf-gold);">Payeer 🌐</h4>
                            <p style="margin: 10px 0; font-size: 18px; font-weight: bold;">P12345678</p>
                            <button type="button" class="copy-btn" data-copy="P12345678">نسخ رقم الحساب</button>
                        </div>
                    </div>

                    <hr style="border-color: rgba(255,255,255,0.05); margin: 30px 0;">

                    <h2 class="checkout-title">
                        <span class="step-number">٢</span>
                        معلومات التواصل
                    </h2>

                    <div class="mb-3">
                        <label class="form-label">الاسم الكامل <span style="color:red">*</span></label>
                        <input name="name" class="form-control" placeholder="كما يظهر في الهوية..." required type="text" />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">رقم الهاتف <span style="color:red">*</span></label>
                        <div class="phone-input-group">
                            <select id="countryCodeSelect" class="country-code-select">
                                <option value="+962">🇯🇴 +962</option>
                                <option value="+20">🇪🇬 +20</option>
                                <option value="+966">🇸🇦 +966</option>
                                <option value="+971">🇦🇪 +971</option>
                                <option value="+965">🇰🇼 +965</option>
                                <option value="+974">🇶🇦 +974</option>
                                <option value="+968">🇴🇲 +968</option>
                                <option value="+973">🇧🇭 +973</option>
                                <option value="+1">🇺🇸 +1</option>
                                <option value="+44">🇬🇧 +44</option>
                                <option value="+90">🇹🇷 +90</option>
                                <option value="+49">🇩🇪 +49</option>
                            </select>
                            <input id="phoneInput" class="phone-input" placeholder="ادخل رقمك هنا..." required type="tel" value="{{ str_replace(['+962', '+20', '+966', '+971', '+965', '+974', '+968', '+973', '+1', '+44', '+90', '+49'], '', $order->phone ?? '') }}" />
                        </div>
                        <input type="hidden" name="phone" id="finalPhoneInput" value="{{ $order->phone ?? '' }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني <span style="color:red">*</span></label>
                        <input name="email" class="form-control" placeholder="example@mail.com" required type="email" />
                    </div>

                    <div class="mb-4">
                        <label class="form-label">ملاحظات إضافية (اختياري)</label>
                        <textarea name="text_msg" class="form-control" rows="3" placeholder="أي تعليمات خاصة بالطلب..."></textarea>
                    </div>

                    <input type="hidden" name="payment" id="finalPaymentMethod">

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="terms" required>
                        <label class="form-check-label" for="terms">أوافق على الشروط والأحكام</label>
                    </div>

                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="confirm" required>
                        <label class="form-check-label" for="confirm">أقر بصحة جميع البيانات المدخلة</label>
                    </div>

                    <button type="submit" class="btn-submit" id="submitOrderBtn">
                        ✅ إتمام الطلب الآن
                    </button>
                    <div id="orderStatus" style="color: var(--wolf-gold); text-align: center; margin-top: 15px; font-weight: bold;"></div>
                </form>
            </div>
        </div>

        <!-- Right Column: Order Summary -->
        <div class="col-lg-5 order-1 order-lg-2">
            <div class="checkout-card">
                <h2 class="checkout-title">ملخص الطلب</h2>
                
                <div class="summary-items">
                    @foreach($carts as $cart)
                    <div class="summary-item">
                        @if($cart->post && $cart->post->img)
                            <img src="{{ url('imgs/posts', $cart->post->img) }}" class="item-img" alt="{{ $cart->post->name }}">
                        @endif
                        <div class="item-details">
                            <div class="item-title">{{ $cart->post->name ?? 'منتج' }}</div>
                            @if(!empty($cart->options_json))
                                <div class="item-options">
                                    @foreach($cart->options_json as $key => $val)
                                        <span class="option-badge">
                                            {{ is_array($val) ? ($val['name'] ?? json_encode($val)) : $val }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                            <div class="item-meta">
                                <span class="qty-badge">×{{ $cart->add }}</span>
                                <span class="item-price">
                                    @php
                                        $basePrice = $cart->cost ?: ($cart->post ? $cart->post->le : 0);
                                        $itemTotal = ($basePrice + (float) ($cart->options_extra ?? 0)) * $cart->add;
                                    @endphp
                                    {{ number_format($itemTotal / $currencyCost, 2, '.', '') }} {{ $currencyName }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="totals-card">
                    <div class="total-row">
                        <span>المجموع الفرعي:</span>
                        <span>{{ number_format($subTotal / $currencyCost, 2, '.', '') }} {{ $currencyName }}</span>
                    </div>
                    @if($discountValue > 0)
                        <div class="total-row" style="color: #4CAF50;">
                            <span>الخصم:</span>
                            <span>-{{ number_format($discountValue / $currencyCost, 2, '.', '') }} {{ $currencyName }}</span>
                        </div>
                    @endif
                    <div class="total-row final">
                        <span>الإجمالي المستحق:</span>
                        <span class="total-amount">{{ number_format($total / $currencyCost, 2, '.', '') }} {{ $currencyName }}</span>
                    </div>
                </div>

                <div class="payment-methods-banner">
                    <img src="{{ url('homecss/img/payment_1.webp') }}" alt="Pay">
                    <img src="{{ url('homecss/img/payment_2.webp') }}" alt="Pay">
                    <img src="{{ url('homecss/img/payment_3.webp') }}" alt="Pay">
                    <img src="{{ url('homecss/img/payment_4.webp') }}" alt="Pay">
                    <img src="{{ url('homecss/img/payment_5.webp') }}" alt="Pay">
                    <img src="{{ url('homecss/img/payment_6.webp') }}" alt="Pay">
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    // ==========================================
    // PHASE 2: Frontend JS Logic (Preserved)
    // ==========================================
    
    function filterCards() {
        const country = document.getElementById("country").value;
        const methodSelect = document.getElementById("method");
        const methodContainer = document.getElementById("methodContainer");
        const cryptoTypeContainer = document.getElementById("cryptoTypeContainer");
        const networkTypeContainer = document.getElementById("networkTypeContainer");
        const cards = document.querySelectorAll(".payment-method-card");

        // Reset
        methodContainer.style.display = "none";
        cryptoTypeContainer.style.display = "none";
        networkTypeContainer.style.display = "none";
        methodSelect.innerHTML = "";
        cards.forEach(c => c.classList.remove("show"));

        const wallets = {
            global: [
                { name: "-- الوسيلة --", value: "" },
                { name: "💰 عملات رقمية", value: "crypto" },
                { name: "Binance Pay", value: "Binance" },
                { name: "Payeer", value: "Payeer" }
            ],
            jordan: [
                { name: "-- الوسيلة --", value: "" },
                { name: "Zain Cash", value: "زين كاش" },
                { name: "Orange Money", value: "أورنج موني" },
                { name: "CliQ", value: "كليك" }
            ]
        };

        if (country && wallets[country]) {
            methodContainer.style.display = "block";
            wallets[country].forEach(opt => {
                const o = document.createElement("option");
                o.value = opt.value;
                o.textContent = opt.name;
                methodSelect.appendChild(o);
            });
        }
    }

    function showSelectedCard() {
        const country = document.getElementById("country").value;
        const method = document.getElementById("method").value;
        const cards = document.querySelectorAll(".payment-method-card");
        const cryptoContainer = document.getElementById("cryptoTypeContainer");
        const finalMethodInput = document.getElementById("finalPaymentMethod");

        cards.forEach(c => c.classList.remove("show"));
        cryptoContainer.style.display = "none";
        document.getElementById("networkTypeContainer").style.display = "none";

        if (method === "crypto") {
            cryptoContainer.style.display = "block";
            finalMethodInput.value = "Crypto"; 
        } else {
            cards.forEach(card => {
                if (card.dataset.country === country && card.dataset.method === method) {
                    card.classList.add("show");
                }
            });
            finalMethodInput.value = method;
        }
    }

    document.getElementById("cryptoType").addEventListener("change", function() {
        const networkContainer = document.getElementById("networkTypeContainer");
        const networkSelect = document.getElementById("networkType");
        const selectedCrypto = this.value;

        networkContainer.style.display = "block";
        networkSelect.innerHTML = '<option disabled selected value="">الشبكة...</option>';

        const networks = {
            USDT: ["TRC20", "BEP20", "Polygon", "Arbitrum", "Optimism"],
            BTC: ["Bitcoin", "BEP20"],
            ETH: ["ERC20", "Arbitrum", "Base", "BEP20"],
            BNB: ["BEP20", "opBNB"]
        };

        if (networks[selectedCrypto]) {
            networks[selectedCrypto].forEach(net => {
                const o = document.createElement("option");
                o.value = net;
                o.textContent = net;
                networkSelect.appendChild(o);
            });
        }
    });

    document.getElementById("networkType").addEventListener("change", function() {
        const crypto = document.getElementById("cryptoType").value;
        const network = this.value;
        const dynamicCard = document.getElementById("dynamicCard");
        const finalMethodInput = document.getElementById("finalPaymentMethod");

        const walletMap = {
            'USDT - TRC20': 'TFECxuqZUteDjXD7gmcyGkn9LyGRSYJUGr',
            'USDT - BEP20': '0x661c69da46cb60d3fad1116e196f7360fb032be1',
             // Add others
        };

        const title = crypto + " - " + network;
        const wallet = walletMap[title] || '0x661c69da46cb60d3fad1116e196f7360fb032be1'; 

        document.getElementById("dynamicTitle").innerText = title;
        document.getElementById("dynamicWallet").innerText = wallet;
        document.getElementById("dynamicQR").src = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" + encodeURIComponent(wallet);
        dynamicCard.classList.add("show");
        finalMethodInput.value = title;
    });

    document.querySelectorAll('.copy-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            let text = this.dataset.copy || document.getElementById("dynamicWallet").innerText;
            navigator.clipboard.writeText(text).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = "تم النسخ";
                setTimeout(() => this.innerHTML = originalText, 2000);
            });
        });
    });

    // Auto-preselect phone code and number if existing
    document.addEventListener('DOMContentLoaded', function() {
        const fullPhone = "{{ $order->phone ?? '' }}";
        if (fullPhone.startsWith('+')) {
            const select = document.getElementById('countryCodeSelect');
            const phoneInput = document.getElementById('phoneInput');
            
            // Loop through options to find matching prefix (longest first)
            const sortedOptions = Array.from(select.options).sort((a, b) => b.value.length - a.value.length);
            
            for (let opt of sortedOptions) {
                if (fullPhone.startsWith(opt.value)) {
                    select.value = opt.value;
                    phoneInput.value = fullPhone.substring(opt.value.length);
                    break;
                }
            }
        }
    });

    // AJAX Handling
    document.getElementById("paymentForm").onsubmit = function(e) {
        e.preventDefault(); 
        
        if (!document.getElementById("finalPaymentMethod").value) {
            alert("يرجى اختيار وسيلة الدفع");
            return false;
        }

        const btn = document.getElementById("submitOrderBtn");
        const status = document.getElementById("orderStatus");
        const form = document.getElementById("paymentForm");
        
        btn.disabled = true;
        btn.innerHTML = "⏳ جاري المعالجة...";
        status.innerText = "";

        const formData = new FormData(form);
        
        // Combine Phone Code and Number
        const code = document.getElementById('countryCodeSelect').value;
        const num = document.getElementById('phoneInput').value;
        formData.set('phone', code + num);
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => {
            const contentType = response.headers.get("content-type");
            if (contentType && contentType.indexOf("application/json") !== -1) {
                return response.json();
            } else {
                window.location = response.url;
                throw new Error("Redirecting...");
            }
        })
        .then(data => {
            if (data.success) {
                // Get selected payment method name
                const methodSelect = document.getElementById('method');
                let methodName = "—";
                if (methodSelect && methodSelect.selectedIndex > 0) {
                    methodName = methodSelect.options[methodSelect.selectedIndex].text;
                }

                // Open the unified overlay from partial
                openProofOverlay(
                    data.order_id, 
                    "{{ number_format($total / $currencyCost, 2, '.', '') }} {{ $currencyName }}",
                    methodName
                );
            } else {
                status.innerText = "❌ " + (data.message || "خطأ غير معروف");
                btn.disabled = false;
                btn.innerHTML = "✅ إتمام الطلب الآن";
            }
        })
        .catch(error => {
            if (error.message !== "Redirecting...") {
                console.error(error);
                status.innerText = "خطأ في الاتصال";
                btn.disabled = false;
                btn.innerHTML = "✅ إتمام الطلب الآن";
            }
        });
    };
</script>

@endsection