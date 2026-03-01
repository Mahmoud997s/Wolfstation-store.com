// [قسم المنتج] - وظائف صفحة المنتج: التبويبات، تغيير الصور، حساب السعر، والإضافة للسلة
// [لماذا هنا] - لمنع تداخل المتغيرات ولتنظيم الكود، مع الاعتماد على productConfig للمتغيرات الديناميكية

document.addEventListener('DOMContentLoaded', function() {
    initDependencyFiltering();
});

function initDependencyFiltering() {
    const allOptionGroups = document.querySelectorAll('.option-group');
    
    // وظيفة لتحديث رؤية المجموعات بناءً على الاختيارات الحالية
    function updateVisibility() {
        const selectedValues = {};
        
        // جمع كل القيم المختارة حالياً
        document.querySelectorAll('.option-checkbox-input:checked').forEach(input => {
            const group = input.closest('.option-group');
            if (group) {
                const optId = group.dataset.optionId;
                if (!selectedValues[optId]) selectedValues[optId] = [];
                
                // البحث عن الاسم (سواء من dataset.name أو نص الـ label)
                const valueName = input.dataset.name || input.nextElementSibling.querySelector('span:first-child').textContent.trim();
                selectedValues[optId].push(valueName);
            }
        });

        allOptionGroups.forEach(group => {
            const dependsOn = group.dataset.dependsOn;
            const dependsValue = group.dataset.dependsValue;

            if (dependsOn && dependsOn !== "") {
                const parentSelectedValues = selectedValues[dependsOn] || [];
                if (parentSelectedValues.includes(dependsValue)) {
                    group.classList.remove('d-none');
                } else {
                    group.classList.add('d-none');
                    // إلغاء تحديد الخيارات داخل المجموعة المخفية
                    group.querySelectorAll('.option-checkbox-input:checked').forEach(cb => {
                        cb.checked = false;
                        // تحديث السعر إذا كان من نوع priced options
                        if (cb.classList.contains('option-price-checkbox')) {
                            calculateTotal();
                        }
                    });
                }
            }
        });
    }

    // إضافة مستمع للأحداث على كل المدخلات التي قد تؤثر على التبعية
    document.querySelectorAll('.option-checkbox-input').forEach(input => {
        input.addEventListener('change', updateVisibility);
    });

    // التشغيل لأول مرة
    updateVisibility();
}

function switchTab(event, tabId) {
    const button = event.currentTarget;
    const container = button.closest('.product-details');

    container.querySelectorAll('.product-tab').forEach(tab => {
        tab.classList.remove('active');
    });

    container.querySelectorAll('.product-tab-content').forEach(content => {
        content.classList.remove('active');
    });

    button.classList.add('active');
    document.getElementById(tabId).classList.add('active');
}

function changeImage(postId, imageUrl, thumbnailElement) {
    const mainImage = document.getElementById('main-image-' + postId);
    if (mainImage) {
        mainImage.src = imageUrl;
    }

    const container = thumbnailElement.closest('div').parentElement;
    const thumbnails = container.querySelectorAll('.thumbnail');
    thumbnails.forEach(thumb => thumb.classList.remove('active'));
    thumbnailElement.classList.add('active');
}

function calculateTotal() {
    const checkboxes = document.querySelectorAll('.option-price-checkbox:checked');
    let total = 0;

    checkboxes.forEach(checkbox => {
        total += parseFloat(checkbox.dataset.price);
    });

    // Use global config if available, otherwise fallback (safety)
    const currencyCost = (typeof productConfig !== 'undefined') ? productConfig.currencyCost : 1;
    const currencyName = (typeof productConfig !== 'undefined') ? productConfig.currencyName : '';
    
    const convertedTotal = total / currencyCost;

    const totalElement = document.getElementById('total-price');
    if (totalElement) {
        totalElement.textContent = `${convertedTotal.toFixed(2)} ${currencyName}`;
    }
}

// وظيفة "احجز الآن" تقوم بإضافة المنتج للسلة ثم تحويل المستخدم لصفحة الدفع مباشرة
function reserveNow(postId) {
    // Logic is handled in Blade onclick mostly or by calling the global addToCart
    console.warn('reserveNow called directly - ensure correct redirect route is passed');
}

// NOTE: addToCart is now handled globally by addToCartAnimation.js
