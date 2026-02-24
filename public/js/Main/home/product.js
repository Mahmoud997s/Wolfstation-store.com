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
    // Logic is handled in Blade onclick mostly, but if called directly:
    // This relies on Blade passing the route or checking auth in Blade.
    // The original code had @auth check inside the function definition.
    // We will assume the onclick in HTML handles the arguments correctly, 
    // OR we need to use the passed redirect route.
    console.warn('reserveNow called directly - ensure correct redirect route is passed');
}

// وظيفة إضافة المنتج للسلة مع جمع كافة الخيارات المختارة (نصوص، قوائم، أسعار إضافية)
function legacy_addToCart(postId, redirectAfter = null) {
    if (typeof productConfig === 'undefined') {
        console.error('productConfig is missing');
        return;
    }

    const options = {};

    // 1. جمع الخيارات ذات الأسعار الإضافية
    document.querySelectorAll('.option-price-checkbox:checked').forEach(cb => {
        const optId = cb.id.replace('option-', '');
        options[`opt_${optId}`] = optId; // حفظ معرف الخيار
    });

    // 2. جمع المدخلات النصية
    document.querySelectorAll('.custom-option-input').forEach(input => {
        if (input.value.trim() !== '') {
            const inputName = input.dataset.inputName || `input_${input.dataset.inputId}`;
            options[inputName] = input.value;
        }
    });

    // 3. جمع مربعات الاختيار (التحديد)
    document.querySelectorAll('.custom-option-select:checked').forEach(cb => {
        // نستخدم اسم المجموعة (يجب إضافته في HTML أو استخراجه) كوصف، أو استخدام name
        // المضاف مسبقاً في blade هو name="select_{id}" 
        // الأفضل استخدام معرف الخيار الأب لجمعها معاً
        const optionName = cb.dataset.optionName || `selectGroup_${cb.dataset.optionId}`;
        
        if (!options[optionName]) {
            options[optionName] = [];
        }
        options[optionName].push(cb.dataset.name);
    });

    fetch(productConfig.cartStoreRoute, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': productConfig.csrfToken
        },
        body: JSON.stringify({
            post_id: postId,
            options: options // إرسال المصفوفة الجديدة
        })
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (redirectAfter) {
                    window.location.href = redirectAfter;
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: 'تمت العملية',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500,
                        background: '#1a1a1a',
                        color: '#ffffff'
                    }).then(() => {
                        location.reload();
                    });
                }
            } else {
                if (data.message.includes('تسجيل الدخول')) {
                    Swal.fire({
                        icon: 'info',
                        title: 'يجب تسجيل الدخول',
                        text: 'لإكمال عملية الشراء، يرجى تسجيل الدخول أو إنشاء حساب جديد.',
                        showCancelButton: true,
                        showDenyButton: true,
                        confirmButtonText: 'تسجيل الدخول',
                        denyButtonText: 'إنشاء حساب جديد',
                        cancelButtonText: 'إلغاء',
                        confirmButtonColor: '#d4af37',
                        denyButtonColor: '#2d5aa0',
                        cancelButtonColor: '#6c757d',
                        background: '#1a1a1a',
                        color: '#ffffff'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = productConfig.loginRoute;
                        } else if (result.isDenied) {
                            window.location.href = productConfig.registerRoute;
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: data.message,
                        confirmButtonText: 'حسناً',
                        confirmButtonColor: '#d4af37',
                        background: '#1a1a1a',
                        color: '#ffffff'
                    });
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ أثناء الاتصال بالخادم',
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#d4af37',
                background: '#1a1a1a',
                color: '#ffffff'
            });
        });
}
