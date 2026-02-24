@foreach($vitals as $vital)
    <div class="luxury-option-group mb-4">
        <label class="luxury-option-title">{{ $vital->label }} @if($vital->is_required)* @endif</label>
        
        @if($vital->ui_type == 'radio' || $vital->ui_type == 'dropdown' || $vital->ui_type == 'options')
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
                            @if($price > 0)
                                <div class="luxury-option-price">
                                    + {{ number_format($price / ($currencyCost ?? 1), 2, '.', '') }} {{ $currencyName ?? '' }}
                                </div>
                            @endif
                        </label>
                    @endforeach
                @endif
            </div>
        @elseif($vital->ui_type == 'input')
            <input type="text" 
                   name="options[vital_{{ $vital->id }}]" 
                   class="form-control luxury-input" 
                   placeholder="{{ $vital->label }}"
                   @if($vital->is_required) required @endif>
        @endif
    </div>
@endforeach
