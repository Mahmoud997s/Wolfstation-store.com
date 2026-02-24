@foreach ($blogseos as $blogseo)
    @if(!$blogseo->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$blogseo->blogseo_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$blogseo->blogseo_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
