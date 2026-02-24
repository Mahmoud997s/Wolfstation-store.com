@foreach ($prices as $price)
    @if(!$price->instok)
        نشر <label class="switch">
            <input type="checkbox" onchange="instok{{$price->price_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$price->price_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
