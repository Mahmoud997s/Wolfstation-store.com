@foreach ($offars as $offar)
    @if(!$offar->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$offar->offar_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$offar->offar_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
