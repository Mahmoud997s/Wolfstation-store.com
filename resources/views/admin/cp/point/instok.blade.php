@foreach ($points as $point)
    @if(!$point->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$point->point_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$point->point_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
