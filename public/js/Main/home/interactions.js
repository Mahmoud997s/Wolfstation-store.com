// Ensure functions are available globally
window.legacy_addToCart = function(url, id) {
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }
    
    $.ajax({
        type: 'post',
        url: url,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (data) {
            // Check if response is JSON with success/count or just a number (legacy)
            if (data.success) {
                if (data.count !== undefined) {
                    $(".cart-num-badge").text(data.count);
                    if (data.count > 0) $(".cart-num-badge").show();
                }
                // Show Success Toast
                if (typeof WolfStation !== 'undefined' && WolfStation.toast) {
                    WolfStation.toast(data.message || 'تم إضافة المنتج للسلة بنجاح', 'success');
                }
            } else if (parseInt(data) >= 0) {
                 $(".cart-num-badge").text(data);
                 if (parseInt(data) > 0) $(".cart-num-badge").show();
                 
                 // Legacy support success toast
                 if (typeof WolfStation !== 'undefined' && WolfStation.toast) {
                    WolfStation.toast('تم إضافة المنتج للسلة بنجاح', 'success');
                }
            }
        },
        error: function (xhr, status, error) {
            console.error("Error adding to cart:", error);
            if (typeof WolfStation !== 'undefined' && WolfStation.toast) {
                WolfStation.toast("حدث خطأ أثناء الإضافة للسلة", 'error');
            } else {
                alert("حدث خطأ أثناء الإضافة للسلة: " + error);
            }
        }
    });
};

window.addToFav = function(url, id) {
    if (typeof $ === 'undefined') {
        console.error('jQuery is not loaded');
        return;
    }

    $.ajax({
        type: 'get',
        url: url,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (data) {
            // Check if response is HTML (login redirect)
            if (typeof data === 'string' && data.includes('<html')) {
                window.location.href = '/user/login';
                return;
            }
             if (data.success) {
                if (data.count !== undefined) {
                    $(".fav-num-badge").text(data.count);
                    if (data.count > 0) $(".fav-num-badge").show();
                }
                // Show Success Toast
                if (typeof WolfStation !== 'undefined' && WolfStation.toast) {
                    WolfStation.toast(data.message || 'تم إضافة المنتج للمفضلة بنجاح', 'success');
                }
            } else if (parseInt(data) >= 0) {
                 $(".fav-num-badge").text(data);
                 if (parseInt(data) > 0) $(".fav-num-badge").show();
                 
                 // Legacy support success toast
                 if (typeof WolfStation !== 'undefined' && WolfStation.toast) {
                    WolfStation.toast('تم إضافة المنتج للمفضلة بنجاح', 'success');
                }
            }
        },
        error: function (xhr, status, error) {
            console.error("Error adding to favorite:", error);
            if (typeof WolfStation !== 'undefined' && WolfStation.toast) {
                WolfStation.toast("حدث خطأ أثناء الإضافة للمفضلة", 'error');
            }
        }
    });
};
