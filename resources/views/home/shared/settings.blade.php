<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#langModal" style="display:none;">
    Open Settings
</button>

<!-- Modal Popup -->
<div class="modal fade" id="langModal" tabindex="-1" aria-labelledby="langModalLabel" aria-hidden="true"
    data-bs-backdrop="true" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 450px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; background: #1e1e1e;">
            <div class="modal-header border-0 flex-column align-items-center pt-4 pb-2" style="position: relative;">
                <!-- Theme Colored Close Button (Matches card style) -->
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close" 
                    style="position: absolute; top: 15px; left: 15px;">
                    <i class="fas fa-times"></i>
                </button>

                <h5 class="modal-title fw-bold text-white m-0 pt-2" id="langModalLabel" style="font-size: 1.5rem; letter-spacing: 0.5px;">
                    {{ __('main.settings') }}
                </h5>
            </div>

            <div class="modal-body px-4 py-3">
                <!-- Language Select -->
                <div class="mb-4">
                    <label for="languageSelect" class="form-label d-flex align-items-center gap-2 mb-2 text-white-50" style="font-size: 0.9rem;">
                        <i class="fas fa-language" style="color: #d4af37;"></i>
                        <span>{{ __('main.language') }}</span>
                    </label>
                    <div class="input-wrapper-custom">
                        <select class="form-select custom-modal-select no-arrow" id="languageSelect">
                            @foreach ($all_langauges as $all_langauge)
                                <option value="{{ $all_langauge->id }}"
                                    {{ $all_langauge->id == session('language_id') ? 'selected' : '' }}>
                                    {{ $all_langauge->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Currency Select -->
                <div class="mb-4">
                    <label for="currencySelect" class="form-label d-flex align-items-center gap-2 mb-2 text-white-50" style="font-size: 0.9rem;">
                        <i class="fas fa-money-bill-wave" style="color: #d4af37;"></i>
                        <span>{{ __('main.currency') }}</span>
                    </label>
                    <div class="input-wrapper-custom">
                        <select class="form-select custom-modal-select no-arrow" id="currencySelect">
                            @foreach ($all_currencys as $all_currency)
                                <option value="{{ $all_currency->currencie_id }}"
                                    {{ $all_currency->currencie_id == session('currencie_id') ? 'selected' : '' }}>
                                    {{ $all_currency->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button type="button" class="btn btn-modal-primary w-100 py-3 fw-bold btn-save text-center"
                    onclick="saveSettings()" style="border-radius: 12px; font-size: 1.1rem;">
                    <span id="saveText">{{ __('main.save') }}</span>
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    const settingsConfig = {
        currentLang: '{{ session('language_id') }}',
        currentCurrency: '{{ session('currencie_id') }}',
        csrfToken: '{{ csrf_token() }}',
        settingsSaveError: '{!! __('main.settings_save_error') !!}'
    };
</script>
<script src="{{ asset('js/Main/shared/settings.js') }}"></script>
