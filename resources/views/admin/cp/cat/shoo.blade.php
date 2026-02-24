@foreach ($cats as $cat)
    @if(!$cat->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$cat->cat_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$cat->cat_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
