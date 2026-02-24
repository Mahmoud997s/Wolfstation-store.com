@foreach ($brands as $brand)
    @if(!$brand->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$brand->brand_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$brand->brand_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
