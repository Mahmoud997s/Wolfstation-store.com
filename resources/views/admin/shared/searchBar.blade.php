<div class="d-flex justify-content-between align-items-center mb-4 gap-3 p-3 rounded-3" style="background: rgba(170, 131, 24, 0.03); border: 1px solid rgba(170, 131, 24, 0.1);">
    <div class="position-relative flex-grow-1" style="max-width: 400px;">
        <span class="position-absolute border-0 bg-transparent text-muted" style="top: 50%; right: 15px; transform: translateY(-50%); z-index: 10;">
            <i class="fas fa-search"></i>
        </span>
        <input type="text" class="form-control form-control-md shadow-sm border-0 salla-input" id="tableSearch" placeholder="ابحث..." style="padding-right: 45px; border-radius: 30px;">
    </div>
    
    <div class="d-flex align-items-center gap-2 px-3 py-1 shadow-sm border-0" style="background: rgba(170, 131, 24, 0.05); border-radius: 30px;">
        <label for="tableEntries" class="mb-0 text-white-50 small fw-bold text-nowrap">الصفوف:</label>
        <select class="form-select form-select-sm border-0 shadow-none salla-select" id="tableEntries" style="width: 70px; cursor: pointer; background-color: transparent !important; color: #fff !important;">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
    </div>
</div>
