@foreach ($shippings as $shipping)
    @if(!$shipping->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$shipping->shipping_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$shipping->shipping_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
