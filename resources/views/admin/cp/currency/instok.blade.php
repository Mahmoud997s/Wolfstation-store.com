@foreach ($currencys as $currency)
    @if(!$currency->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$currency->currencie_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$currency->currencie_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
