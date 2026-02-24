@foreach ($offars as $offar)
    @if(!$offar->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$offar->offar_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$offar->offar_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
