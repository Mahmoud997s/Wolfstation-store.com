// [صفحة السلة] - وظائف تحديث الكمية، تطبيق الكوبون، وإتمام الطلب
// [لماذا هنا] - فصل منطق السلة المعقد الذي يحتوي على حسابات وأجاكس لملف مستقل مع استخدام cartConfig

let appliedDiscount = 0; // Global variable to store discount

function updateCartTotalsUI(response) {
    const baseTotalEl = document.getElementById('base-total');
    const optionsTotalEl = document.getElementById('options-total');
    const grandTotalEl = document.getElementById('grand-total');
    const discountRow = document.getElementById('discount-row');
    const discountAmountEl = document.getElementById('discount-amount');

    if (baseTotalEl && response.cart_count !== undefined) {
        baseTotalEl.textContent = response.cart_count;
    }
    if (optionsTotalEl && response.cart_options_total !== undefined) {
        optionsTotalEl.textContent = response.cart_options_total + ' ' + (response.currency_name || cartConfig.currencyName);
    }
    if (grandTotalEl && response.cart_grand_total !== undefined) {
        grandTotalEl.textContent = response.cart_grand_total + ' ' + (response.currency_name || cartConfig.currencyName);
        if (!response.discount_value) grandTotalEl.removeAttribute('data-original-total');
    }

    if (response.discount_value && parseFloat(response.discount_value) > 0) {
        if (discountRow) discountRow.style.setProperty('display', 'flex', 'important');
        if (discountAmountEl) {
            discountAmountEl.textContent = '- ' + parseFloat(response.discount_value).toFixed(2) + ' ' + (response.currency_name || cartConfig.currencyName);
        }
        const msgEl = document.getElementById('coupon-message');
        if (msgEl && msgEl.style.display !== 'none' && response.discount_text) {
            msgEl.textContent = 'تم تطبيق الخصم بنجاح! (' + response.discount_text + ')';
        }
        appliedDiscount = parseFloat(response.discount_value);
    } else {
        if (discountRow) discountRow.style.setProperty('display', 'none', 'important');
        appliedDiscount = 0;
    }
}

function changeQty(cartId, delta) {
    if (typeof cartConfig === 'undefined') return;
    
    const input = document.getElementById('qty-' + cartId);
    let currentQty = parseInt(input.value);
    let newQty = currentQty + delta;

    if (newQty < 1) return;

    $.ajax({
        url: `/cart/${cartId}`,
        type: 'PATCH',
        data: {
            _token: cartConfig.csrfToken,
            quantity: newQty
        },
        success: function(response) {
            if (response.success) {
                // Update input value
                input.value = response.quantity;

                // Update Line Total
                const lineTotalEl = document.getElementById('line-total-' + cartId);
                if(lineTotalEl && response.line_total !== undefined) {
                    lineTotalEl.textContent = (response.line_total / cartConfig.currencyCost).toFixed(2) + ' ' + cartConfig.currencyName;
                }

                // Update Summary Totals
                updateCartTotalsUI(response);
            }
        },
        error: function(xhr) {
                 if (typeof showLuxuryAlert !== 'undefined') {
                     showLuxuryAlert('خطأ في تحديث الكمية');
                 } else {
                     alert('خطأ في تحديث الكمية');
                 }
        }
    });
}

function applyCoupon() {
    if (typeof cartConfig === 'undefined') return;

    const codeInput = document.getElementById('coupon_code');
    const code = codeInput.value.trim();
    const messageEl = document.getElementById('coupon-message');
    const discountRow = document.getElementById('discount-row');
    const discountAmountEl = document.getElementById('discount-amount');
    const grandTotalEl = document.getElementById('grand-total');
    const btn = document.getElementById('apply-coupon-btn');

    if (!code) {
        messageEl.textContent = 'يرجى إدخال كود الكوبون';
        messageEl.style.color = '#e53e3e';
        messageEl.style.display = 'block';
        return;
    }

    // Reset UI
    messageEl.style.display = 'none';
    btn.textContent = '...';
    btn.disabled = true;

    $.ajax({
        url: cartConfig.checkCouponRoute,
        type: "POST",
        data: {
            _token: cartConfig.csrfToken,
            code: code
        },
        success: function(response) {
            if (response.success) {
                const currentTotalText = grandTotalEl.getAttribute('data-original-total') || grandTotalEl.textContent;
                if (!grandTotalEl.getAttribute('data-original-total')) {
                    // Strip commas and non-numeric chars (except dot)
                    const cleanVal = currentTotalText.replace(/,/g, '').replace(/[^\d.]/g, '');
                    grandTotalEl.setAttribute('data-original-total', parseFloat(cleanVal));
                }

                const currentTotal = parseFloat(grandTotalEl.getAttribute('data-original-total'));
                const couponCost = parseFloat(response.discount_value);
                const couponType = response.discount_type || 'percentage';
                const currencyRate = cartConfig.currencyCost;

                let discountValue = 0;
                let discountText = '';

                if (couponType === 'percentage') {
                    discountValue = currentTotal * (couponCost / 100);
                    discountText = couponCost + '%';
                } else {
                    // Fixed Amount: Convert from base currency (USD) to displayed currency
                    discountValue = couponCost * currencyRate;
                    discountText = discountValue.toFixed(2) + ' ' + cartConfig.currencyName;
                }

                // Ensure discount doesn't exceed total
                if (discountValue > currentTotal) {
                    discountValue = currentTotal;
                }

                appliedDiscount = discountValue;

                messageEl.textContent = 'تم تطبيق الخصم بنجاح! (' + discountText + ')';
                messageEl.style.color = '#38a169';
                messageEl.style.display = 'block';

                discountRow.style.setProperty('display', 'flex', 'important');

                discountAmountEl.textContent = '- ' + discountValue.toFixed(2) + ' ' + cartConfig.currencyName;

                const newTotal = currentTotal - discountValue;
                grandTotalEl.textContent = newTotal.toFixed(2) + ' ' + cartConfig.currencyName;
                grandTotalEl.style.color = '#38a169';

                codeInput.disabled = true;
                btn.textContent = 'تم';
                btn.style.background = '#38a169';
            } else {
                messageEl.textContent = response.message;
                messageEl.style.color = '#e53e3e';
                messageEl.style.display = 'block';
                btn.textContent = 'تطبيق';
                btn.disabled = false;
            }
        },
        error: function() {
            messageEl.textContent = 'حدث خطأ في الشبكة';
            messageEl.style.color = '#e53e3e';
            messageEl.style.display = 'block';
            btn.textContent = 'تطبيق';
            btn.disabled = false;
        }
    });
}

function proceedToCheckout() {
    if (typeof cartConfig === 'undefined') return;

    let isValid = true;
    
    // التحقق من خيارات كل المنتجات في السلة
    const optionGroups = document.querySelectorAll('.option-group');
    optionGroups.forEach(group => {
        // التحقق من القوائم أو خيارات الراديو (radios)
        const radios = group.querySelectorAll('input[type="radio"].cart-option-input');
        if (radios.length > 0) {
            let isChecked = false;
            radios.forEach(r => {
                if (r.checked) isChecked = true;
            });
            if (!isChecked) {
                isValid = false;
                const wrapper = group.querySelector('.option-grid-wrapper');
                if (wrapper) {
                    wrapper.style.border = "2px solid red";
                    wrapper.style.boxShadow = "0 0 8px rgba(255, 0, 0, 0.5)";
                    wrapper.style.borderRadius = "8px";
                    wrapper.style.padding = "5px";
                    
                    wrapper.addEventListener('click', function() {
                        wrapper.style.border = "";
                        wrapper.style.boxShadow = "";
                        wrapper.style.padding = "";
                    }, { once: true });
                }
            }
        }

        // التحقق من النصوص
        const textInputs = group.querySelectorAll('input[type="text"].cart-option-input-text');
        textInputs.forEach(input => {
            if (input.value.trim() === '') {
                isValid = false;
                input.style.border = "2px solid red";
                input.style.boxShadow = "0 0 8px rgba(255, 0, 0, 0.5)";
                
                input.addEventListener('input', function() {
                    input.style.border = "";
                    input.style.boxShadow = "";
                }, { once: true });
            }
        });
    });

    if (!isValid) {
        // عرض التنبيه ومنع الانتقال
        if (typeof showLuxuryAlert === 'function') {
            showLuxuryAlert('برجاء إدخال أو اختيار جميع الخيارات المطلوبة للمنتجات في السلة قبل إتمام الطلب!');
        } else {
            if (typeof showLuxuryAlert !== 'undefined') showLuxuryAlert('برجاء إدخال أو اختيار جميع الخيارات المطلوبة للمنتجات في السلة قبل إتمام الطلب!');
            else alert('برجاء إدخال أو اختيار جميع الخيارات المطلوبة للمنتجات في السلة قبل إتمام الطلب!');
        }
        return;
    }

    const totalText = document.getElementById('grand-total').textContent.trim();
    // Remove commas and currency text, keep numbers and dot
    const cleanTotal = totalText.replace(/,/g, '').replace(/[^\d.]/g, '');
    const total = parseFloat(cleanTotal);
    // If discount applied, total is already reduced.
    // We need to pass the DISCOUNTED total.
    // But we should also pass the coupon code to backend in 'addorder' eventually.

    const absoluteTotal = total * cartConfig.currencyCost;

    // Append coupon if applied?
    let url = cartConfig.addOrderUrl;
    if (appliedDiscount > 0) {
        const code = document.getElementById('coupon_code').value.trim();
        url += `?coupon=${code}`;
    }

    window.location.href = url;
}

document.addEventListener('DOMContentLoaded', function() {
    const wrappers = document.querySelectorAll('.cart-options-wrapper');
    wrappers.forEach(wrapper => {
        const cartId = wrapper.getAttribute('data-cart-id');
        if (cartId) {
            handleConditionalOptions(cartId);
        }
    });
});

function handleConditionalOptions(cartId) {
    const wrapper = document.getElementById('options-wrapper-' + cartId);
    if (!wrapper) return;

    const optionGroups = wrapper.querySelectorAll('.option-group');
    optionGroups.forEach(group => {
        const dependsOn = group.getAttribute('data-depends-on');
        const dependsValue = group.getAttribute('data-depends-value');

        if (dependsOn && dependsValue) {
            let isParentChecked = false;
            
            // تحقق من جميع المدخلات المحددة (سواء كانت radio أو select)
            const parentElements = wrapper.querySelectorAll(`.cart-option-input`);
            
            parentElements.forEach(el => {
                if(el.tagName.toLowerCase() === 'select') {
                    if (el.value === dependsValue) isParentChecked = true;
                } else if (el.type === 'radio' && el.checked) {
                    if (el.value === dependsValue || el.dataset.name === dependsValue) {
                        isParentChecked = true;
                    } else if (el.nextElementSibling && el.nextElementSibling.textContent.trim() === dependsValue) {
                        isParentChecked = true;
                    }
                }
            });
            
            if (isParentChecked) {
                group.style.display = 'block';
            } else {
                group.style.display = 'none';
                
                // Clear inputs if hidden
                const childInputs = group.querySelectorAll('.cart-option-input');
                childInputs.forEach(input => {
                    if (input.type === 'radio' || input.type === 'checkbox') {
                        if (input.checked) {
                            input.checked = false;
                            const lbl = group.querySelector(`label[for="${input.id}"]`);
                            if (lbl) lbl.classList.remove('active');
                        }
                    } else {
                        input.value = '';
                    }
                });
            }
        }
    });
}

/**
 * ✅ تحديث خيارات المنتج من السلة عبر أجاكس
 */
function updateCartOptions(cartId) {
    if (typeof cartConfig === 'undefined') return;

    handleConditionalOptions(cartId);

    const wrapper = document.getElementById('options-wrapper-' + cartId);
    if (!wrapper) return;

    // تحديث الشكل الجمالي للأزرار فوراً
    const allLabels = wrapper.querySelectorAll('.option-btn');
    allLabels.forEach(lbl => lbl.classList.remove('active'));
    
    const checkedRadios = wrapper.querySelectorAll('input[type="radio"]:checked');
    checkedRadios.forEach(radio => {
        const lbl = wrapper.querySelector(`label[for="${radio.id}"]`);
        if (lbl) lbl.classList.add('active');
    });

    // جمع بيانات الخيارات
    const formData = new FormData();
    formData.append('_token', cartConfig.csrfToken);
    
    const inputs = wrapper.querySelectorAll('.cart-option-input');
    inputs.forEach(input => {
        const name = input.getAttribute('name').replace(`options_${cartId}`, 'options');
        
        if (input.type === 'radio' || input.type === 'checkbox') {
            if (input.checked) {
                formData.append(name, input.value);
            }
        } else {
             formData.append(name, input.value);
        }
    });

    // تأثير بصري بسيط أثناء التحميل
    wrapper.style.opacity = '0.6';
    wrapper.style.pointerEvents = 'none';

    $.ajax({
        url: `/cart/${cartId}/options`,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            wrapper.style.opacity = '1';
            wrapper.style.pointerEvents = 'auto';
            
            if (response.success) {
                // تحديث سعر المنتج نفسه
                const itemTotalEl = document.getElementById('line-total-' + cartId);
                if (itemTotalEl) {
                    itemTotalEl.textContent = response.item_total + ' ' + response.currency_name;
                }
                
                // تحديث ملخص السلة
                updateCartTotalsUI(response);

                // تصفير الكوبون إذا كان مطبقاً والمنتج اتغير لدرجة تلغيه (Backend would return 0 discount_value if so)
                if(!response.discount_value || parseFloat(response.discount_value) == 0) {
                    const messageEl = document.getElementById('coupon-message');
                    if (messageEl) messageEl.style.display = 'none';
                    
                    const codeInput = document.getElementById('coupon_code');
                    if (codeInput) {
                        codeInput.value = '';
                        codeInput.disabled = false;
                    }
                    
                    const btn = document.getElementById('apply-coupon-btn');
                    if (btn) {
                        btn.textContent = 'تطبيق';
                        btn.disabled = false;
                        btn.style.background = '';
                    }
                }
            }
        },
        error: function(xhr) {
            wrapper.style.opacity = '1';
            wrapper.style.pointerEvents = 'auto';
            const errorMsg = xhr.responseJSON ? xhr.responseJSON.message : 'حدث خطأ في النظام أثناء تحديث الخيارات';
            if (typeof showLuxuryAlert !== 'undefined') showLuxuryAlert(errorMsg);
            else alert(errorMsg);
        }
    });
}

/**
 * ✅ حذف منتج من السلة بدون تحديث الصفحة
 */
function removeCartItem(cartId) {
    if (typeof cartConfig === 'undefined') return;

    if (typeof showLuxuryConfirm !== 'undefined') {
        showLuxuryConfirm('هل أنت متأكد من حذف هذا المنتج من السلة؟', function() {
            executeRemoveCartItem(cartId);
        });
    } else {
        // Fallback for extreme cases (script not loaded), but still call it
        console.error('showLuxuryConfirm is not defined! Executing without confirmation for fallback, or please check scripts.');
        executeRemoveCartItem(cartId);
    }
}

function executeRemoveCartItem(cartId) {
    const itemContainer = document.getElementById('cart-item-' + cartId);
    if (itemContainer) {
        itemContainer.style.transition = 'all 0.5s ease';
        itemContainer.style.opacity = '0.5';
        itemContainer.style.pointerEvents = 'none';
        itemContainer.innerHTML += '<div style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,0.5); border-radius:12px; z-index:10;"><i class="fas fa-spinner fa-spin fa-2x text-white"></i></div>';
    }

    $.ajax({
        url: `/cart/${cartId}`,
        type: 'DELETE',
        data: {
            _token: cartConfig.csrfToken
        },
        success: function(response) {
            if (response.success) {
                // Remove element with animation
                if (itemContainer) {
                    itemContainer.style.opacity = '0';
                    itemContainer.style.transform = 'scale(0.9)';
                    setTimeout(() => {
                        itemContainer.remove();
                        
                        // Check if cart is empty
                        if (document.querySelectorAll('.cart-product-container').length === 0) {
                            window.location.reload(); // Reload to show empty cart message
                        }
                    }, 500);
                }

                // Update totals
                updateCartTotalsUI(response);
                
                const baseTotalEl = document.getElementById('base-total');
                // Effect for base total 
                if (baseTotalEl) {
                    // Start animation
                    baseTotalEl.style.transition = 'transform 0.2s';
                    baseTotalEl.style.transform = 'scale(1.2)';
                    
                    setTimeout(() => {
                        baseTotalEl.style.transform = 'scale(1)';
                    }, 200);
                }
                
                // Update header cart count if exists
                const headerCount = document.querySelector('.cart-count-badge'); // Example selector
                if (headerCount && response.cart_count !== undefined) headerCount.textContent = response.cart_count;

            } else {
                 if (typeof showLuxuryAlert !== 'undefined') {
                     showLuxuryAlert(response.message || 'فشل في حذف المنتج');
                 } else {
                     alert(response.message || 'فشل في حذف المنتج');
                 }
                 if (itemContainer) {
                    itemContainer.style.opacity = '1';
                    itemContainer.style.pointerEvents = 'auto';
                 }
            }
        },
        error: function(xhr) {
             if (typeof showLuxuryAlert !== 'undefined') {
                 showLuxuryAlert('حدث خطأ أثناء الاتصال بالسيرفر');
             } else {
                 alert('حدث خطأ أثناء الاتصال بالسيرفر');
             }
            if (itemContainer) {
                itemContainer.style.opacity = '1';
                itemContainer.style.pointerEvents = 'auto';
            }
        }
    });
}

function closeLuxuryAlert() {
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
        <button onclick="closeLuxuryAlert()" style="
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

// Override window.alert as fallback for cart.blade.php logic
if (typeof window.alert !== 'undefined') {
    window.alert = function(message) {
        showLuxuryAlert(message);
    };
}
