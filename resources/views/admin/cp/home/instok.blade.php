@foreach ($homes as $home)
    @if(!$home->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$home->home_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$home->home_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
