@foreach ($prices as $price)
    @if(!$price->shoo)
        متاح <label class="switch">
            <input type="checkbox" onchange="shoo{{$price->price_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$price->price_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
