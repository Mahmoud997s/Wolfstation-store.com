// [نافذة الإعدادات] - وظائف التحكم في اللغة والعملة وحفظ الإعدادات
// [لماذا هنا] - تفصيل منطق الـ Modal ليكون قابلاً لإعادة الاستخدام ولتقليل الكود في الـ blade

window.open_lang = function() {
    const modalEl = document.getElementById('langModal');
    if (modalEl) {
        const modal = new bootstrap.Modal(modalEl, {
            backdrop: true,
            keyboard: true
        });
        modal.show();
    }
};

window.close_lang = function() {
    const modalEl = document.getElementById('langModal');
    if (modalEl) {
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
    }
};

async function saveSettings() {
    if (typeof settingsConfig === 'undefined') {
        console.error('settingsConfig is missing');
        return;
    }

    const languageId = document.getElementById('languageSelect').value;
    const currencyId = document.getElementById('currencySelect').value;
    const saveBtn = document.querySelector('.btn-save');
    const saveText = document.getElementById('saveText');
    const originalContent = saveText.innerText;

    const currentLang = settingsConfig.currentLang;
    const currentCurrency = settingsConfig.currentCurrency;

    if (languageId == currentLang && currencyId == currentCurrency) {
        window.close_lang();
        return;
    }

    try {
        saveBtn.disabled = true;
        saveText.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        const [langResult, currencyResult] = await Promise.all([
            changeLanguage(languageId),
            changeCurrency(currencyId)
        ]);

        if (langResult.success && currencyResult.success) {
            saveText.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => {
                window.close_lang();
                window.location.reload();
            }, 600);
        } else {
            throw new Error('Failed to save');
        }
    } catch (error) {
        console.error('Error:', error);
        saveBtn.disabled = false;
        saveText.innerText = originalContent;
        alert(settingsConfig.settingsSaveError);
    }
}

function changeLanguage(languageId) {
    if (typeof settingsConfig === 'undefined') return Promise.reject('Config missing');
    return fetch('/change-language', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': settingsConfig.csrfToken
            },
            body: JSON.stringify({
                language_id: languageId
            })
        }).then(res => res.json())
        .catch(error => ({
            success: false,
            message: error.message
        }));
}

function changeCurrency(currencyId) {
    if (typeof settingsConfig === 'undefined') return Promise.reject('Config missing');
    return fetch('/change-currency', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': settingsConfig.csrfToken
            },
            body: JSON.stringify({
                currency_id: currencyId
            })
        }).then(res => res.json())
        .catch(error => ({
            success: false,
            message: error.message
        }));
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        window.close_lang();
    }
});

document.querySelector('.btn-close-custom')?.addEventListener('click', function() {
    window.close_lang();
});
