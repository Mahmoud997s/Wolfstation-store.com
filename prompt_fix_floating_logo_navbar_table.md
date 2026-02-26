# Master Prompt للـ Agent (Admin) — Fix Floating Logo + Full-width Navbar + Center Table

## Problem (Current vs Expected)
**Current:**
- على صفحة `/admin/cats` بعد تعديل الـ navbar لـ full width: اللوجو اختفى.
- اللوجو في التصميم الأصلي كان “طافي/طاير” فوق النافبار (badge فوق الشريط).
- في نفس الصفحة: جدول الأقسام/البانل مش متسنتر في منتصف الشاشة بشكل مضبوط.

**Expected:**
- اللوجو يفضل ظاهر “floating” فوق النافبار زي قبل (بنفس الفكرة).
- النافبار يبقى full-width bar عبر الشاشة.
- محتوى الصفحة (panel + table) يبقى centered + responsive.

## Strict Constraints (لا تفاوض)
- ✅ CSS + Blade فقط.
- ❌ ممنوع Routes/Controllers/DB.
- ✅ Minimal diffs فقط (أقل عدد سطور ممكن).
- ✅ ممنوع تغيير UI layout الجديد جذرياً: فقط إصلاح sizing/positioning.
- ✅ لازم Evidence (قبل/بعد) + ملفات اتغيرت.
- ✅ Regression check بـ grep/search (بدون Browser).

---

## Canonical Investigation Flow (Step-by-step)
1) **Locate Blade page**
   - ابحث عن view الخاصة بـ cats:
     - `resources/views/admin/cats/index.blade.php` أو مسار مشابه.
2) **Locate Admin layout + navbar include**
   - `resources/views/admin/layouts/*.blade.php`
   - partial navbar:
     - `resources/views/admin/partials/navbar.blade.php` أو include مشابه.
3) **Locate Admin CSS**
   - من الـ layout: شوف `<link rel="stylesheet" ...>` للـ admin css
   - غالباً:
     - `public/css/admin.css` أو `public/assets/admin.css`
     - أو `resources/css/admin.css` (لو build pipeline موجود)

---

## Root Cause Hypothesis (اختار واحدة فقط بعد الفحص)
> اللوجو اختفى لأن اللوجو كان absolute/top-negative (floating) لكن بعد تعديل الـ navbar:
- wrapper بقي `overflow:hidden` أو
- wrapper/inner اتغير height/padding فـ اللوجو بقى خارج الإطار واتقص، أو
- z-index اتغير فـ overlay/gradient غطّاه.

لازم تثبت السبب من الـ computed styles / الكود (بدون تخمين).

---

## Required Fix (Minimal) — Preserve Floating Logo
### A) Make navbar wrapper a safe positioning context
- Ensure navbar wrapper is `position:relative`
- Ensure `overflow:visible`
- Add `padding-top` to create “space under” the floating logo (so it doesn't overlap text)

**CSS patch (add/override)**
> طبّقها على الـ selectors الحقيقية عندك بعد ما تحددها من Blade.
```css
/* تعليق: نخلي الشريط مرجع للّوجو الطاير، ونمنع قصّه */
.admin-topbar, .navbar, .topbar {
  position: relative;
  overflow: visible;
  padding-top: 28px;  /* WHY: مساحة تحت اللوجو الطاير */
  min-height: 70px;   /* WHY: ارتفاع كافي للروابط */
}
```

### B) Re-anchor the floating logo (absolute + z-index)
> المطلوب “floating” زي قبل. لو كان في class للـ brand/logo استعملها.
```css
/* تعليق: تثبيت مكان اللوجو فوق الشريط وإظهاره فوق أي overlay */
.navbar .navbar-brand,
.navbar .brand,
.navbar .logo {
  position: absolute;
  top: -18px;         /* WHY: يطلع فوق النافبار */
  left: 50%;
  transform: translateX(-50%);
  z-index: 20;        /* WHY: فوق glow/gradient */
  display: inline-flex;
  align-items: center;
}

/* تعليق: تثبيت مقاس صورة اللوجو */
.navbar .navbar-brand img,
.navbar .brand img,
.navbar .logo img {
  height: 42px;
  width: auto;
  display: block;
  object-fit: contain;
  opacity: 1 !important;
  visibility: visible !important;
}
```

> لو التصميم RTL ومطلوب اللوجو يمين بدل النص:
```css
/* تعليق: لو اللوجو لازم يمين */
.navbar .navbar-brand { right: 16px; left: auto; transform: none; }
```

### C) Full-width bar + Centered inner content (keep theme)
- Background bar full width
- Inner content max-width centered

```css
/* تعليق: خلفية النافبار full width */
.admin-topbar { width: 100%; max-width: none; margin: 0; }

/* تعليق: محتوى داخل النافبار يبقى centered */
.admin-topbar .navbar-inner {
  width: 100%;
  max-width: 1400px;
  margin-left: auto;
  margin-right: auto;
  padding-left: 16px;
  padding-right: 16px;
}
```

> لو `.navbar-inner` مش موجود: أضف wrapper minimal في Blade حول include فقط.

### D) Center the panel/table container
```css
/* تعليق: سنترة محتوى الصفحة */
.admin-page-container {
  width: 100%;
  max-width: 1400px;
  margin-left: auto;
  margin-right: auto;
  padding-left: 16px;
  padding-right: 16px;
}

/* تعليق: ضمان إن table wrapper 100% ومش منزاح */
.admin-panel, .table-wrap, .table-responsive {
  width: 100%;
  margin-left: auto;
  margin-right: auto;
}
```

> لو مفيش wrappers: أضفها في Blade حول محتوى الصفحة فقط (مش كل الـ layout).

---

## Mandatory Evidence Output
1) **Files changed** (paths).
2) **Before/After snippets**:
   - Navbar wrapper styles
   - Logo styles
   - Container centering styles
3) **Reasoning**: اكتب “Root Cause” واحد مثبت (مثلاً overflow hidden كان بيقص اللوجو).
4) **Regression checks**:
   - `grep -R "overflow: hidden" public/css/admin.css resources/css/admin.css`
   - `grep -R "navbar-brand" ...`
   - تأكيد مفيش duplicate rules بتكسر التاني.

---

## Deliverable Format (must)
- تقرير صغير بالعربي:
  - المشكلة / السبب / الحل / الملفات / evidence / regression-confirmation
- Minimal diff patch فقط.

## Start Now
نفّذ التحقيق على الملفات وارجع بالنتيجة + patch.
