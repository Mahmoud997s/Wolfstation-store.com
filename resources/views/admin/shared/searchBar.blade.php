{{-- Search Box - Independent Floating --}}
<div class="position-relative flex-grow-1" style="max-width: 500px; height: 50px; display: flex; align-items: center;">
    <span class="search-icon-rtl text-muted" style="right: 18px; position: absolute; top: 50%; transform: translateY(-50%); z-index: 5;">
        <i class="fas fa-search" style="font-size: 0.95rem; color: rgba(212, 175, 55, 0.7);"></i>
    </span>
    <input type="text" class="form-control form-control-md shadow-lg border-0 salla-input ws-floating-input" id="tableSearch" placeholder="ابحث عن رقم طلب أو اسم عميل..." style="padding-right: 50px !important; border-radius: 12px; height: 100%; width: 100%; background: rgba(15, 15, 15, 0.6) !important; color: #fff; backdrop-filter: blur(15px); border: 1px solid rgba(212, 175, 55, 0.15) !important;">
</div>

{{-- Entries Selector - Independent Floating Card --}}
<div class="d-flex align-items-center gap-2 px-3 shadow-sm ws-floating-card" style="background: rgba(15, 15, 15, 0.4); backdrop-filter: blur(15px); border: 1px solid rgba(212, 175, 55, 0.15); border-radius: 12px; height: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); cursor: pointer;">
    <label for="tableEntries" class="mb-0 text-white-50 small fw-bold text-nowrap">الصفوف:</label>
    <div class="position-relative d-flex align-items-center">
        <select class="form-select form-select-sm border-0 shadow-none salla-select" id="tableEntries" style="width: 85px; cursor: pointer; background: transparent !important; color: #fff !important; padding-right: 10px; -webkit-appearance: none; -moz-appearance: none; appearance: none; font-weight: 600;">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
        <i class="fas fa-chevron-down text-gold-light" style="position: absolute; left: 10px; pointer-events: none; font-size: 0.75rem;"></i>
    </div>
</div>
