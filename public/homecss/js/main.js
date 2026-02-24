var owl = $("#slider_1");
owl.owlCarousel({
    items: 4,
    loop: true,
    margin: 10,
    navigation: true,
    autoplay: true,
    smartSpeed: 800,
    rtl: true,
    autoplayHoverPause: true,
    nav: true,
    navElement: "dots",
    navText: [
        `<i class="fa-solid fa-chevron-right"></i>`,
        `<i class="fa-solid fa-chevron-left"></i>`,
    ],
    paginationSpeed: 800,
    dots: true,
    dotsEach: true,
    responsive: {
        0: {
            items: 1,
        },
        600: {
            items: 1,
        },
        1100: {
            items: 1,
        },
        1200: {
            items: 1,
        },
    },
});

var owl = $(".slider_2");
owl.owlCarousel({
    items: 4,
    loop: true,
    margin: 0,
    navigation: true,
    autoplay: true,
    autoplayTimeout: 3500,
    autoplayHoverPause: true,
    smartSpeed: 800,
    rtl: true,
    nav: true,
    navElement: "dots",
    navText: [
        `<i class="fa-solid fa-chevron-right"></i>`,
        `<i class="fa-solid fa-chevron-left"></i>`,
    ],
    paginationSpeed: 80,
    dots: true,
    dotsEach: true,
    responsive: {
        0: {
            items: 2,
        },
        600: {
            items: 4,
        },
        1100: {
            items: 5,
        },
        1200: {
            items: 6,
        },
    },
});

var owl = $(".slider_3");
owl.owlCarousel({
    items: 4,
    loop: false,
    margin: 10,
    navigation: true,
    autoplay: true,
    autoplayTimeout: 10000,
    autoplayHoverPause: true,
    smartSpeed: 800,
    rtl: true,
    nav: true,
    navElement: "dots",
    navText: [
        `<i class="fa-solid fa-chevron-right"></i>`,
        `<i class="fa-solid fa-chevron-left"></i>`,
    ],
    paginationSpeed: 80,
    dots: true,
    dotsEach: true,
    navRewind: false,
    responsive: {
        0: {
            items: 1,
        },
        600: {
            items: 2,
        },
        1100: {
            items: 3,
        },
        1200: {
            items: 3,
        },
    },
});

var owl = $("#slider_profile");
owl.owlCarousel({
    items: 4,
    autoplayHoverPause: true,
    loop: true,
    margin: 10,
    navigation: true,
    autoplay: true,
    smartSpeed: 800,
    rtl: true,
    navElement: "dots",
    navText: [
        `<i class="fa-solid fa-chevron-right"></i>`,
        `<i class="fa-solid fa-chevron-left"></i>`,
    ],
    paginationSpeed: 800,
    dots: true,
    dotsData: true,
    responsive: {
        0: {
            items: 1,
        },
        600: {
            items: 1,
        },
        1100: {
            items: 1,
        },
        1200: {
            items: 1,
        },
    },
});

window.addEventListener("scroll", function () {
    let scrollUp = document.querySelector(".scroll_up");
    scrollUp.classList.toggle("scroll_transition", window.scrollY > 150);
    scrollUp.classList.toggle("show_scroll", window.scrollY > 200);
});
let scrollUp = document.querySelector(".scroll_up");

scrollUp.addEventListener("click", function () {
    window.scrollTo({
        top: 0,
        behavior: "smooth",
    });
});

window.addEventListener("scroll", function () {
    let nav = document.querySelector(".navbar");
    nav.classList.toggle("fix", window.scrollY > 150);
});

const sms = document.querySelector("#sms");
const exit = document.querySelector(".exit");
const sidebar = document.querySelector("#sidebar");

sms.addEventListener("click", function () {
    sidebar.classList.toggle("sidebar-display-blo");
});

exit.addEventListener("click", function () {
    sidebar.classList.remove("sidebar-display-blo");
});
function close_sidebar() {
    const sidebar = document.querySelector("#sidebar");
    sidebar.classList.remove("sidebar-display-blo");
}

function change_login_img() {
    let Login = document.getElementById("Login");
    Login.classList.add("change_login_img");
}
function change_login_img_2() {
    let Login = document.getElementById("Login");
    Login.classList.remove("change_login_img");
}

function forma_switch() {
    let Login = document.getElementById("Login");
    let log_btn = document.getElementById("log_btn");
    let reg_btn = document.getElementById("reg_btn");
    Login.classList.add("forma_switch");
    reg_btn.classList.add("active");
    log_btn.classList.remove("active");
}
function forma_switch_remove() {
    let Login = document.getElementById("Login");
    let log_btn = document.getElementById("log_btn");
    let reg_btn = document.getElementById("reg_btn");
    Login.classList.remove("forma_switch");
    reg_btn.classList.remove("active");
    log_btn.classList.add("active");
}

function forma_switch_in_login() {
    let Login = document.getElementById("Login_in_login");
    let log_btn = document.getElementById("log_btn_in_login");
    let reg_btn = document.getElementById("reg_btn_in_login");
    Login.classList.add("forma_switch_in_login");
    reg_btn.classList.add("active");
    log_btn.classList.remove("active");
}
function forma_switch_in_login_remove() {
    let Login = document.getElementById("Login_in_login");
    let log_btn = document.getElementById("log_btn_in_login");
    let reg_btn = document.getElementById("reg_btn_in_login");
    Login.classList.remove("forma_switch_in_login");
    reg_btn.classList.remove("active");
    log_btn.classList.add("active");
}

function fucas() {
    document.getElementById("search_bar").focus();
}

if (typeof window.open_lang === "undefined") {
    window.open_lang = function () {
        let overlay = document.getElementById("lang-overlay");
        if (!overlay) {
            overlay = document.createElement("div");
            overlay.id = "lang-overlay";
            overlay.style.position = "fixed";
            overlay.style.top = "0";
            overlay.style.left = "0";
            overlay.style.width = "100%";
            overlay.style.height = "100%";
            overlay.style.background = "rgba(0, 0, 0, 0.5)";
            overlay.style.zIndex = "999";
            overlay.style.display = "none";
            document.body.appendChild(overlay);
            overlay.addEventListener("click", function () {
                window.close_lang();
            });
        }
        overlay.style.display = "block";
        document.getElementById("lang").style.display = "block";
    };
}

if (typeof window.close_lang === "undefined") {
    window.close_lang = function () {
        const overlay = document.getElementById("lang-overlay");
        if (overlay) {
            overlay.style.display = "none";
        }
        document.getElementById("lang").style.display = "none";
    };
}

document.getElementById("search_bar").addEventListener("input", function () {
    var input = document.getElementById("search_bar");
    var element = document.getElementById("product_in_search");

    if (this.value.trim() !== "") {
        element.style.display = "block";
    } else {
        element.style.display = "none ";
    }
});

let thumbnails = document.getElementsByClassName("thumbnail");

let activeImages = document.getElementsByClassName("active");

for (var i = 0; i < thumbnails.length; i++) {
    thumbnails[i].addEventListener("mouseover", function () {
        console.log(activeImages);

        if (activeImages.length > 0) {
            activeImages[0].classList.remove("active");
        }

        this.classList.add("active");
        document.getElementById("featured").src = this.src;
    });
}

let buttonRight = document.getElementById("slideRight");
let buttonLeft = document.getElementById("slideLeft");

buttonLeft.addEventListener("click", function () {
    document.getElementById("slider").scrollLeft -= 180;
});

buttonRight.addEventListener("click", function () {
    document.getElementById("slider").scrollLeft += 180;
});

function checkInput() {
    const inputs = document.getElementsByClassName("myInput");
    const myForm = document.getElementById("form");
    const checkboxs = document.getElementsByClassName("mycheck");
    const selectOptions = document.querySelectorAll("select[name='selectoption']");
    let isValid = true;

    const setError = (element, isError) => {
        if (isError) {
            element.style.border = "2px solid red";
            element.style.boxShadow = "0 0 8px rgba(255, 0, 0, 0.5)";
            element.addEventListener('input', function() {
                element.style.border = "";
                element.style.boxShadow = "";
            }, { once: true });
            element.addEventListener('change', function() {
                element.style.border = "";
                element.style.boxShadow = "";
            }, { once: true });
        } else {
            element.style.border = "";
            element.style.boxShadow = "";
        }
    };

    for (let i = 0; i < inputs.length; i++) {
        if (inputs[i].value.trim() === "") {
            isValid = false;
            setError(inputs[i], true);
        } else {
            setError(inputs[i], false);
        }
    }

    // تجميع الخيارات التي تم تحويلها إلى Checkbox للتأكد من اختيار واحد على الأقل
    const myChecks = document.querySelectorAll('.mycheck');
    if (myChecks.length > 0) {
        let isAnyChecked = false;
        myChecks.forEach(chk => {
            if (chk.checked) isAnyChecked = true;
        });
        
        if (!isAnyChecked) {
            isValid = false;
            // إظهار خطأ على حاوية الخيارات المتعددة
            const optionsContainer = document.querySelector('.options-container');
            if (optionsContainer) {
                optionsContainer.style.border = "2px solid red";
                optionsContainer.style.boxShadow = "0 0 8px rgba(255, 0, 0, 0.5)";
                optionsContainer.style.padding = "10px";
                optionsContainer.style.borderRadius = "8px";
                optionsContainer.addEventListener('click', function() {
                    optionsContainer.style.border = "";
                    optionsContainer.style.boxShadow = "";
                    optionsContainer.style.padding = "";
                }, { once: true });
            } else {
                // إذا لم توجد الحاوية نضع الخطأ على كل Checkbox
                 myChecks.forEach(chk => setError(chk.nextElementSibling, true));
            }
        }
    }

    // الحفاظ على فحص القوائم المنسدلة إن وجدت
    for (let i = 0; i < selectOptions.length; i++) {
        if (selectOptions[i].value === "") {
            isValid = false;
            setError(selectOptions[i], true);
        } else {
            setError(selectOptions[i], false);
        }
    }

    if (isValid) {
        if (myForm) myForm.submit();
    } else {
        showAlert("برجاء إدخال أو اختيار جميع الخيارات المطلوبة (النصوص، أو خيار واحد على الأقل من القوائم المتعددة) للإضافة للسلة!");
    }
}

function showAlert(message) {
    showLuxuryAlert(message);
}

function closeAlert() {
    const popup = document.getElementById('luxury-alert-popup');
    if (popup) {
        popup.style.opacity = '0';
        popup.style.transform = 'translate(-50%, -60%)';
        setTimeout(() => popup.remove(), 300);
    }
}

function showLuxuryAlert(message) {
    // إزالة أي تنبيه سابق
    const existingPopup = document.getElementById('luxury-alert-popup');
    if (existingPopup) {
        existingPopup.remove();
    }

    // إنشاء العنصر الرئيسي
    const popup = document.createElement('div');
    popup.id = 'luxury-alert-popup';
    
    // ستايل Glassmorphism وألوان الموقع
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
        border: '1px solid rgba(212, 175, 55, 0.3)', // ذهبي خفيف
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

    // المحتوى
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

    // تحريك الدخول
    requestAnimationFrame(() => {
        popup.style.opacity = '1';
        popup.style.transform = 'translate(-50%, -50%)';
    });
}

// تجاوز دالة التنبيه الافتراضية للمتصفح لتستخدم التصميم الفاخر في كامل الموقع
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
    // إزالة أي تنبيه سابق
    const existingPopup = document.getElementById('luxury-confirm-popup');
    if (existingPopup) {
        existingPopup.remove();
    }

    // إنشاء العنصر الرئيسي
    const popup = document.createElement('div');
    popup.id = 'luxury-confirm-popup';
    
    // ستايل Glassmorphism وألوان الموقع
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
        border: '1px solid rgba(212, 175, 55, 0.3)', // ذهبي خفيف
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

    // المحتوى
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

    // تحريك الدخول
    requestAnimationFrame(() => {
        popup.style.opacity = '1';
        popup.style.transform = 'translate(-50%, -50%)';
    });
}
