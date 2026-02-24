@foreach ($promotions as $promotion)
    @if(!$promotion->shoo)
        متاح <label class="switch">
            <input type="checkbox" onchange="shoo{{$promotion->promotion_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$promotion->promotion_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
