@foreach ($blogseos as $blogseo)
    @if(!$blogseo->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$blogseo->blogseo_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$blogseo->blogseo_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
