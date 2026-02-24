<br> 
    @foreach($selects as $select)
        <p style="color:var(--wolf-gold); font-weight:bold; margin-bottom: 10px;">{{$select->name}}</p>
        <div class="options-container" style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 20px;">
            @foreach($options as $option)
                @if($option->select_id == $select->select_id)
                    <div class="form-check custom-checkbox-wrapper p-0 m-0">
                        <input class="form-check-input d-none mycheck cart-option-input" type="checkbox" name="selectoption[{{$select->name}}][]" value="{{$option->name}}" id="opt-{{$option->id}}">
                        <label class="option-btn w-100 {{ app()->getLocale() == 'ar' ? 'text-end' : 'text-start' }}" style="cursor:pointer; display:block; padding:8px 15px; border:1px solid rgba(255,255,255,0.1); border-radius:8px; transition:all 0.3s; color:#fff;" for="opt-{{$option->id}}" onclick="this.classList.toggle('active'); this.style.borderColor = this.classList.contains('active') ? '#d4af37' : 'rgba(255,255,255,0.1)';">
                            {{$option->name}}
                        </label>
                    </div>
                @endif
            @endforeach
        </div>
    @endforeach
<br>
