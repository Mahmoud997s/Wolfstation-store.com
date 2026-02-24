@foreach ($homes as $home)
    @if(!$home->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$home->home_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$home->home_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
