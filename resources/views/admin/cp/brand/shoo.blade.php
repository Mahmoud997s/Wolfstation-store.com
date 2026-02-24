@foreach ($brands as $brand)
    @if(!$brand->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$brand->brand_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$brand->brand_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
