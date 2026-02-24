@extends('layouts.home')

@section('content')

<style>
    .manual-pay-card {
        background: #1a1a1a;
        border: 2px solid #d4af37;
        padding: 30px;
        border-radius: 16px;
        margin-top: 50px;
        margin-bottom: 50px;
        color: #f0e6d2;
        box-shadow: 0 8px 30px rgba(212, 175, 55, 0.15);
    }
    
    .section-separator {
        border: 0;
        height: 1px;
        background-image: linear-gradient(to right, rgba(212, 175, 55, 0), rgba(212, 175, 55, 0.75), rgba(212, 175, 55, 0));
        margin: 25px 0;
    }

    .form-control, .form-select {
        background-color: #080808 !important;
        border: 1px solid #444 !important;
        border-radius: 8px !important;
        color: #fff !important;
        padding: 12px !important;
    }

    .form-control:focus, .form-select:focus {
        border-color: #d4af37 !important;
        background-color: #000 !important;
        outline: none !important;
        box-shadow: 0 0 8px rgba(212, 175, 55, 0.2) !important;
    }

    .btn-submit {
        background-color: #d4af37;
        color: #000;
        border: none;
        padding: 14px;
        width: 100%;
        border-radius: 10px;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s;
        margin-top: 10px;
    }

    .btn-submit:hover {
        background-color: #e5c150;
        transform: translateY(-2px);
    }

    .card-payment-info {
        background: rgba(0, 0, 0, 0.3);
        border: 1px dashed #d4af37;
        border-radius: 12px;
        padding: 15px;
        margin-top: 20px;
        text-align: center;
        display: none;
    }

    .card-payment-info.show {
        display: block;
        animation: fadeIn 0.5s ease;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    .product-table th {
        text-align: left;
        color: #ffd700;
        padding: 8px;
        border-bottom: 1px solid #444;
    }

    .product-table td {
        padding: 10px;
        border-bottom: 1px solid #222;
        color: #ddd;
    }

    .copy-btn {
        background: #333;
        color: #fff;
        border: 1px solid #d4af37;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        cursor: pointer;
        margin-top: 5px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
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
        margin-bottom: 25px;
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
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            <div class="card manual-pay-card">
                
                @if(session('success'))
                    <div class="alert alert-success text-center">✅ {{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger text-center">❌ {{ session('error') }}</div>
                @endif

                <div class="text-center mb-4">
                    <img alt="Wolf Station Logo" src="{{ asset('homecss/img/logo.png') }}" style="height: 80px;" />
                    <h2 style="color: #d4af37; margin-top: 15px;">Manual Payment Portal</h2>
                </div>

                <!-- Order Summary -->
                @if(isset($carts) && $carts->count() > 0)
                    <div class="order-summary mb-4">
                        <h4 style="color:#ffd700; text-align:center; margin-bottom:15px;">🛒 Order Summary</h4>
                        <table class="product-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th style="text-align:center;">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($carts as $cart)
                                    <tr>
                                        <td>
                                            @if($cart->post && $cart->post->img)
                                                <img src="{{ url('imgs/posts', $cart->post->img) }}" alt="{{ $cart->post->name }}"
                                                    style="width:35px; height:35px; border-radius:6px; object-fit:cover; margin-right:10px;">
                                            @endif
                                            <span>{{ \Illuminate\Support\Str::limit($cart->post->name ?? 'Product', 30) }}</span>
                                            
                                            @if(!empty($cart->options_json))
                                                <div class="item-options">
                                                    @foreach($cart->options_json as $key => $val)
                                                        @php
                                                            $displayVal = '';
                                                            if (is_array($val)) {
                                                                if (isset($val['name'])) {
                                                                    $displayVal = $val['name'];
                                                                } else {
                                                                    $names = [];
                                                                    foreach($val as $sub) {
                                                                        if (is_array($sub) && isset($sub['name'])) {
                                                                            $names[] = $sub['name'];
                                                                        } else {
                                                                            $names[] = is_array($sub) ? json_encode($sub, JSON_UNESCAPED_UNICODE) : $sub;
                                                                        }
                                                                    }
                                                                    $displayVal = implode(', ', $names);
                                                                }
                                                            } else {
                                                                $displayVal = $val;
                                                            }
                                                        @endphp
                                                        <span class="option-badge" title="{{ $displayVal }}">{{ $displayVal }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td style="text-align:center; font-weight:bold; color:#d4af37;">
                                            @php
                                                $basePrice = $cart->cost ?: ($cart->post ? $cart->post->le : 0);
                                                $itemTotal = $basePrice + (float) ($cart->options_extra ?? 0);
                                            @endphp
                                            {{ number_format($itemTotal / $currencyCost, 2, '.', '') }} {{ $currencyName }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="text-center mt-3">
                            <span style="font-size:18px;">Total Amount: </span>
                            <span style="color:#ffd700; font-size:24px; font-weight:bold;">
                                {{ number_format($total / $currencyCost, 2, '.', '') }} {{ $currencyName }}
                            </span>
                        </div>
                    </div>

                    <!-- Payment Methods Banner -->
                    <div class="payment-methods-banner">
                        <img src="{{ url('homecss/img/payment_1.webp') }}" alt="Payment">
                        <img src="{{ url('homecss/img/payment_2.webp') }}" alt="Payment">
                        <img src="{{ url('homecss/img/payment_3.webp') }}" alt="Payment">
                        <img src="{{ url('homecss/img/payment_4.webp') }}" alt="Payment">
                        <img src="{{ url('homecss/img/payment_5.webp') }}" alt="Payment">
                        <img src="{{ url('homecss/img/payment_6.webp') }}" alt="Payment">
                    </div>

                    <div class="section-separator"></div>
                @endif

                <form method="POST" action="{{ route('addordercon', $order->order_id ?? 0) }}" enctype="multipart/form-data" id="paymentForm">
                    @csrf

                    <!-- Payment Method Selection -->
                    <div class="payment-selection mb-4">
                        <h4 style="color:#ffd700; text-align:center; margin-bottom:15px;">💳 Payment Method</h4>
                        
                        <div class="mb-3">
                            <label class="form-label">Select Country</label>
                            <select id="country" class="form-select" onchange="filterCards()">
                                <option value="">-- Select Country --</option>
                                <option value="jordan">🇯🇴 Jordan</option>
                                <option value="global">🌐 Global Wallets</option>
                            </select>
                        </div>

                        <div id="methodContainer" class="mb-3" style="display:none;">
                            <label class="form-label">Select Method</label>
                            <select id="method" class="form-select" onchange="showSelectedCard()" name="payment_method_select"></select>
                        </div>

                        <div id="cryptoTypeContainer" class="mb-3" style="display:none;">
                            <label class="form-label">Crypto Currency Type</label>
                            <select id="cryptoType" class="form-select" name="crypto_type">
                                <option disabled selected value="">-- Select Currency --</option>
                                <option value="USDT">💵 USDT</option>
                                <option value="BTC">🟠 BTC</option>
                                <option value="ETH">🔵 ETH</option>
                                <option value="BNB">🟡 BNB</option>
                            </select>
                        </div>

                        <div id="networkTypeContainer" class="mb-3" style="display:none;">
                            <label class="form-label">Network Type</label>
                            <select id="networkType" class="form-select" name="crypto_network">
                                <option disabled selected value="">-- Select Network --</option>
                            </select>
                        </div>
                    </div>

                    <!-- Payment Details Cards -->
                    <div id="cardsContainer">
                        <!-- Dynamic Crypto Card -->
                        <div class="card-payment-info" id="dynamicCard">
                            <h3 id="dynamicTitle" style="color: #ffd700;"></h3>
                            <p><strong id="dynamicWallet" style="word-break: break-all; font-size: 16px;"></strong></p>
                            <div class="mt-2">
                                <button id="copyWalletBtn" type="button" class="copy-btn">📋 Copy Address</button>
                            </div>
                            <div class="mt-3">
                                <img alt="QR Code" id="dynamicQR" src="" style="max-width:150px; margin:auto; display:block;" />
                            </div>
                            <p style="color: #ff4d4d; font-size: 13px; margin-top:10px;">⚠️ Ensure address and network are correct. Transfer is your responsibility.</p>
                        </div>

                        <!-- Binance -->
                        <div class="card-payment-info" data-country="global" data-method="Binance">
                            <h3 style="color: #ffd700;">Binance 💱</h3>
                            <p>UID: <strong id="binanceUid">818005388</strong></p>
                            <button class="copy-btn" data-copy="818005388" type="button">📋 Copy UID</button>
                        </div>

                        <!-- Zain Cash -->
                        <div class="card-payment-info" data-country="jordan" data-method="زين كاش">
                            <h3 style="color: #ffd700;">🟢 Zain Cash</h3>
                            <p>Phone Number: <strong>0796333919</strong></p>
                            <p>Recipient: Mohamed Ahmed</p>
                            <button class="copy-btn" data-copy="0796333919" type="button">📋 Copy Number</button>
                        </div>

                        <!-- CliQ -->
                        <div class="card-payment-info" data-country="jordan" data-method="كليك">
                            <h3 style="color: #ffd700;">📱 CliQ</h3>
                            <p>Alias: <strong id="clickCode">WFS</strong></p>
                            <p>Name: Hatem Bilal Talal Bushnaq</p>
                            <p>Bank: Etihad Bank</p>
                            <button class="copy-btn" data-copy="WFS" type="button">📋 Copy Alias</button>
                        </div>

                        <!-- Payeer -->
                        <div class="card-payment-info" data-country="global" data-method="Payeer">
                            <h3 style="color: #ffd700;">Payeer 🌐</h3>
                            <p>Account Number: <strong>P12345678</strong></p>
                        </div>
                    </div>

                    <div class="section-separator"></div>

                    <!-- Customer Information -->
                    <div class="customer-info">
                        <h4 style="color:#ffd700; text-align:center; margin-bottom:15px;">👤 Personal Information</h4>

                        <div class="mb-3">
                            <label class="form-label">Full Name <span style="color:red">*</span></label>
                            <input name="name" class="form-control" required type="text" placeholder="As it appears on ID" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number <span style="color:red">*</span></label>
                            <input name="phone" class="form-control" pattern="\d{10,15}" required type="tel" placeholder="079XXXXXXXX" value="{{ $order->phone ?? '' }}" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address <span style="color:red">*</span></label>
                            <input name="email" class="form-control" required type="email" placeholder="example@email.com" />
                        </div>

                        <input type="hidden" name="payment" id="finalPaymentMethod">

                        <div class="mb-3">
                            <label class="form-label">Additional Notes (Optional)</label>
                            <textarea name="text_msg" class="form-control" rows="3" placeholder="Any specific instructions..."></textarea>
                        </div>
                    </div>

                    <div class="section-separator"></div>

                    <!-- Consent -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" required>
                        <label class="form-check-label" for="terms" style="color:#ffd700; cursor:pointer;">
                            I agree to the Terms & Conditions
                        </label>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="pledge" required>
                        <label class="form-check-label" for="pledge" style="color:#ffd700; cursor:pointer;">
                            I confirm all information is correct
                        </label>
                    </div>

                @include('partials.proof_overlay')

                    <button type="submit" class="btn-submit">✅ Confirm and Submit Order</button>
                    <div id="orderStatus" class="mt-3 text-center" style="color:#ffd700; font-weight:bold;"></div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // AJAX Handling for Unified Overlay
    document.getElementById("paymentForm").onsubmit = function(e) {
        if (!document.getElementById("finalPaymentMethod").value) {
            alert("Please select a payment method");
            return false;
        }

        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('.btn-submit');
        const statusDiv = document.getElementById("orderStatus");
        
        statusDiv.innerText = "⏳ Processing your order...";
        btn.disabled = true;

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                statusDiv.innerText = "✅ Order confirmed! Opening secure upload...";
                // Open the unified premium overlay
                if (typeof openProofOverlay === 'function') {
                    openProofOverlay(
                        data.order_id, 
                        data.total_formatted || (data.total + " {{ $currencyName }}"),
                        document.getElementById("finalPaymentMethod").value
                    );
                } else {
                    // Fallback if overlay fails to load
                    window.location = data.redirect;
                }
            } else {
                statusDiv.innerText = "❌ " + (data.message || "Something went wrong. Please try again.");
                btn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            statusDiv.innerText = "❌ Connection error. Please refresh and try again.";
            btn.disabled = false;
        });

        return false;
    };

    function filterCards() {
        const country = document.getElementById("country").value;
        const methodSelect = document.getElementById("method");
        const methodContainer = document.getElementById("methodContainer");
        const cryptoTypeContainer = document.getElementById("cryptoTypeContainer");
        const networkTypeContainer = document.getElementById("networkTypeContainer");
        const cards = document.querySelectorAll(".card-payment-info");

        methodContainer.style.display = "none";
        cryptoTypeContainer.style.display = "none";
        networkTypeContainer.style.display = "none";
        methodSelect.innerHTML = "";
        cards.forEach(c => c.classList.remove("show"));

        const wallets = {
            global: [
                { name: "-- Select Payment Method --", value: "" },
                { name: "💰 Crypto (USDT/BTC/ETH/BNB)", value: "crypto" },
                { name: "Binance 💱", value: "Binance" },
                { name: "Payeer 🌐", value: "Payeer" }
            ],
            jordan: [
                { name: "-- Select Payment Method --", value: "" },
                { name: "🟢 Zain Cash", value: "زين كاش" },
                { name: "🟠 Orange Money", value: "أورنج موني" },
                { name: "📱 CliQ", value: "كليك" },
                { name: "🟩 uWallet", value: "uWallet – أمنية" }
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
        const cards = document.querySelectorAll(".card-payment-info");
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
        networkSelect.innerHTML = '<option disabled selected value="">-- Select Network --</option>';

        const networks = {
            USDT: ["🔵 TRC20 (Tron)", "🟡 BEP20 (BSC)", "🟣 Polygon", "🟠 Arbitrum", "🔴 Optimism"],
            BTC: ["🟠 Bitcoin Mainnet", "🟡 BEP20 (BSC)"],
            ETH: ["🟡 BEP20 (BSC)", "🌀 Arbitrum", "🟦 Base", "🟢 ERC20"],
            BNB: ["🟡 BEP20 (BSC)", "🟢 opBNB", "🟣 Polygon"]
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
            'USDT - 🔵 TRC20 (Tron)': 'TFECxuqZUteDjXD7gmcyGkn9LyGRSYJUGr',
            'USDT - 🟡 BEP20 (BSC)': '0x661c69da46cb60d3fad1116e196f7360fb032be1',
            'BTC - 🟠 Bitcoin Mainnet': '1ALSTB4ynzM3hqsifPJvNQJRJ3JOygYqyG7',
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
                this.innerHTML = "✔️ Copied";
                setTimeout(() => this.innerHTML = originalText, 2000);
            });
        });
    });

    });
</script>

@endsection
