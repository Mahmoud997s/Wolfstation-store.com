@foreach ($cats as $cat)
    @if(!$cat->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$cat->cat_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$cat->cat_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
