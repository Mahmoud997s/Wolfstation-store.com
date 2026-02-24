@foreach ($babs as $bab)
    @if(!$bab->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$bab->bab_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$bab->bab_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
