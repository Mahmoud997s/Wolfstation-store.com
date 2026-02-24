@foreach ($points as $point)
    @if(!$point->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$point->point_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$point->point_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
