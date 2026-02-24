// Luxury Alerts & Confirms (Glassmorphism UI)
// Overrides default browser alerts and provides custom confirms

function closeAlert() {
    const popup = document.getElementById('luxury-alert-popup');
    if (popup) {
        popup.style.opacity = '0';
        popup.style.transform = 'translate(-50%, -60%)';
        setTimeout(() => popup.remove(), 300);
    }
}

function showLuxuryAlert(message) {
    const existingPopup = document.getElementById('luxury-alert-popup');
    if (existingPopup) {
        existingPopup.remove();
    }

    const popup = document.createElement('div');
    popup.id = 'luxury-alert-popup';
    
    Object.assign(popup.style, {
        position: 'fixed',
        top: '50%',
        left: '50%',
        transform: 'translate(-50%, -60%)',
        minWidth: '280px',
        maxWidth: '400px',
        padding: '24px',
        background: 'rgba(20, 20, 20, 0.85)',
        backdropFilter: 'blur(12px)',
        webkitBackdropFilter: 'blur(12px)',
        border: '1px solid rgba(212, 175, 55, 0.3)',
        borderRadius: '16px',
        boxShadow: '0 8px 32px rgba(0, 0, 0, 0.5), 0 0 15px rgba(212, 175, 55, 0.1)',
        zIndex: '999999',
        textAlign: 'center',
        color: '#fff',
        fontFamily: 'Tajawal, sans-serif',
        opacity: '0',
        transition: 'all 0.3s ease-in-out',
        direction: 'rtl'
    });

    popup.innerHTML = `
        <div style="margin-bottom: 15px;">
            <i class="fas fa-exclamation-circle" style="color: #D4AF37; font-size: 40px; text-shadow: 0 0 10px rgba(212,175,55,0.4);"></i>
        </div>
        <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px; font-weight: 500;">
            ${message}
        </p>
        <button onclick="closeAlert()" style="
            background: linear-gradient(135deg, #D4AF37 0%, #AA8C2C 100%);
            color: #111;
            border: none;
            padding: 10px 30px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
            transition: all 0.2s ease;
        " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            حسناً
        </button>
    `;

    document.body.appendChild(popup);

    requestAnimationFrame(() => {
        popup.style.opacity = '1';
        popup.style.transform = 'translate(-50%, -50%)';
    });
}

// Global Alert Override
window.alert = function(message) {
    showLuxuryAlert(message);
};

function closeConfirm() {
    const popup = document.getElementById('luxury-confirm-popup');
    if (popup) {
        popup.style.opacity = '0';
        popup.style.transform = 'translate(-50%, -60%)';
        setTimeout(() => popup.remove(), 300);
    }
}

function showLuxuryConfirm(message, onConfirm) {
    const existingPopup = document.getElementById('luxury-confirm-popup');
    if (existingPopup) {
        existingPopup.remove();
    }

    const popup = document.createElement('div');
    popup.id = 'luxury-confirm-popup';
    
    Object.assign(popup.style, {
        position: 'fixed',
        top: '50%',
        left: '50%',
        transform: 'translate(-50%, -60%)',
        minWidth: '300px',
        maxWidth: '400px',
        padding: '24px',
        background: 'rgba(20, 20, 20, 0.85)',
        backdropFilter: 'blur(12px)',
        webkitBackdropFilter: 'blur(12px)',
        border: '1px solid rgba(212, 175, 55, 0.3)',
        borderRadius: '16px',
        boxShadow: '0 8px 32px rgba(0, 0, 0, 0.5), 0 0 15px rgba(212, 175, 55, 0.1)',
        zIndex: '999999',
        textAlign: 'center',
        color: '#fff',
        fontFamily: 'Tajawal, sans-serif',
        opacity: '0',
        transition: 'all 0.3s ease-in-out',
        direction: 'rtl'
    });

    popup.innerHTML = `
        <div style="margin-bottom: 15px;">
            <i class="fas fa-question-circle" style="color: #D4AF37; font-size: 40px; text-shadow: 0 0 10px rgba(212,175,55,0.4);"></i>
        </div>
        <p style="font-size: 16px; line-height: 1.6; margin-bottom: 20px; font-weight: 500;">
            ${message}
        </p>
        <div style="display: flex; gap: 10px; justify-content: center;">
            <button id="luxury-confirm-btn" style="
                background: linear-gradient(135deg, #D4AF37 0%, #AA8C2C 100%);
                color: #111;
                border: none;
                padding: 10px 25px;
                border-radius: 8px;
                font-size: 15px;
                font-weight: bold;
                font-family: inherit;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
                transition: all 0.2s ease;
            " onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                تأكيد
            </button>
            <button onclick="closeConfirm()" style="
                background: rgba(255, 255, 255, 0.1);
                color: #fff;
                border: 1px solid rgba(255, 255, 255, 0.2);
                padding: 10px 25px;
                border-radius: 8px;
                font-size: 15px;
                font-family: inherit;
                cursor: pointer;
                transition: all 0.2s ease;
            " onmouseover="this.style.background='rgba(255, 255, 255, 0.2)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'">
                إلغاء
            </button>
        </div>
    `;

    document.body.appendChild(popup);

    document.getElementById('luxury-confirm-btn').addEventListener('click', function() {
        closeConfirm();
        if (typeof onConfirm === 'function') {
            onConfirm();
        }
    });

    requestAnimationFrame(() => {
        popup.style.opacity = '1';
        popup.style.transform = 'translate(-50%, -50%)';
    });
}
