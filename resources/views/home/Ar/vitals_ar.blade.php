@if(isset($standalone) && $standalone->count() > 0)
    @foreach($standalone as $vital)
        <div class="luxury-option-group">
            <label class="luxury-option-title">{{ $vital->label }} @if($vital->is_required)* @endif</label>
            
            @if($vital->ui_type == 'radio')
                <div class="luxury-option-grid">
                    @if($vital->payload)
                        @foreach($vital->payload as $name => $price)
                            <label class="luxury-option-item">
                                <input type="radio" 
                                       name="options[vital_{{ $vital->id }}]" 
                                       value="{{ $name }}" 
                                       @if($vital->is_required) required @endif
                                       data-price="{{ number_format($price / ($currencyCost ?? 1), 2, '.', '') }}"
                                       onchange="updateTotalPrice()">
                                <div class="luxury-option-box">
                                    {{ $name }}
                                </div>
                                <div class="luxury-option-price">
                                    @if($price > 0)
                                        + {{ number_format($price / ($currencyCost ?? 1), 2, '.', '') }} {{ $currencyName ?? '' }}
                                    @endif
                                </div>
                            </label>
                        @endforeach
                    @endif
                </div>
            @elseif($vital->ui_type == 'dropdown')
                <div class="luxury-select-wrapper">
                    <select class="form-select luxury-input" 
                            name="options[vital_{{ $vital->id }}]" 
                            @if($vital->is_required) required @endif
                            onchange="updateTotalPrice()">
                        <option value="" selected disabled>اختر {{ $vital->label }}...</option>
                        @if($vital->payload)
                            @foreach($vital->payload as $name => $price)
                                <option value="{{ $name }}" data-price="{{ number_format($price / ($currencyCost ?? 1), 2, '.', '') }}">
                                    {{ $name }} 
                                    @if($price > 0) 
                                        (+{{ number_format($price / ($currencyCost ?? 1), 2, '.', '') }} {{ $currencyName ?? '' }}) 
                                    @endif
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
            @elseif($vital->ui_type == 'input')
                <input type="text" 
                       name="options[vital_{{ $vital->id }}]" 
                       class="form-control luxury-input" 
                       placeholder="{{ $vital->label }}"
                       @if($vital->is_required) required @endif>
            @elseif($vital->ui_type == 'checkbox')
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="options[vital_{{ $vital->id }}]" id="vital_{{ $vital->id }}">
                    <label class="form-check-label text-white" for="vital_{{ $vital->id }}">
                        {{ $vital->label }}
                    </label>
                </div>
            @endif
        </div>
    @endforeach
@endif

@if(isset($masters) && $masters->count() > 0)
    @foreach($masters as $master)
        <div class="luxury-option-group">
            <span class="luxury-option-title">{{ $master->label }} @if($master->is_required)* @endif</span>
            <div class="luxury-option-grid">
                @if($master->payload)
                    @foreach($master->payload as $name => $price)
                        <label class="luxury-option-item">
                            <input type="radio" 
                                   name="options[vital_{{ $master->id }}]" 
                                   value="{{ $name }}" 
                                   data-master-id="{{ $master->id }}"
                                   data-label="{{ $name }}"
                                   required
                                   onchange="loadDependentVitals({{ $master->id }}, this.value)">
                            <div class="luxury-option-box">
                                <i class="fas fa-filter me-2"></i> {{ $name }}
                            </div>
                        </label>
                    @endforeach
                @endif
            </div>
        </div>
        
        {{-- Wrapper for children --}}
        <div id="dependent_vitals_{{ $master->id }}" class="dependent-vitals-wrapper" style="display:none; margin-top: 20px;">
            {{-- AJAX will load children here --}}
        </div>
    @endforeach
@endif
