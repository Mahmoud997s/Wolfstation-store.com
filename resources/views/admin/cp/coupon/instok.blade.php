@foreach ($coupons as $coupon)
    @if(!$coupon->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$coupon->coupon_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$coupon->coupon_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
