@extends('layouts.home')

@section('content')
<style>
    .upload-fallback-bg {
        min-height: 80vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at center, rgba(212, 175, 55, 0.05) 0%, transparent 70%);
        text-align: center;
        padding: 20px;
    }
    
    .loading-pulse {
        width: 80px;
        height: 80px;
        background: rgba(212, 175, 55, 0.1);
        border: 2px solid rgba(212, 175, 55, 0.3);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin-bottom: 24px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.4); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(212, 175, 55, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(212, 175, 55, 0); }
    }

    .fallback-text h1 {
        color: #ffd700;
        font-size: 24px;
        margin-bottom: 12px;
    }
    
    .fallback-text p {
        color: #888;
        max-width: 400px;
        line-height: 1.6;
    }

    .reopen-btn {
        margin-top: 30px;
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.3);
        color: #ffd700;
        padding: 12px 24px;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .reopen-btn:hover {
        background: rgba(212, 175, 55, 0.2);
        border-color: #ffd700;
    }
</style>

<div class="upload-fallback-bg">
    <div class="loading-pulse">📁</div>
    <div class="fallback-text">
        <h1>Complete Your Payment</h1>
        <p>Please upload your payment receipt in the popup window to complete your order and activate your invoice.</p>
    </div>
    
    <button class="reopen-btn" onclick="triggerProof()">
        🔄 Re-open Upload Window
    </button>
</div>

@include('partials.proof_overlay')

<script>
    function triggerProof() {
        if (typeof openProofOverlay === 'function') {
            openProofOverlay(
                "{{ $order->order_id }}",
                "{{ number_format($order->total / session('currencie_cost', 1), 2) }} {{ session('currencie_name', 'USD') }}",
                "{{ $order->payment ?? 'Bank Transfer / Wallet' }}"
            );
        }
    }

    // Auto-open on load
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(triggerProof, 800);
    });
</script>
@endsection
