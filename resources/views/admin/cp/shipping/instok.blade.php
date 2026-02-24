@foreach ($shippings as $shipping)
    @if(!$shipping->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$shipping->shipping_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$shipping->shipping_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
