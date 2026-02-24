@foreach ($coupons as $coupon)
    @if(!$coupon->shoo)
        <label class="switch" title="مخفي">
            <input type="checkbox" onchange="shoo{{$coupon->coupon_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        <label class="switch" title="مفعل">
            <input type="checkbox" checked onchange="noshoo{{$coupon->coupon_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
