@foreach ($currencys as $currency)
    @if(!$currency->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$currency->currencie_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$currency->currencie_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
