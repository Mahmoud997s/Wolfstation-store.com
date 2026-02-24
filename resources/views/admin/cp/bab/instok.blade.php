@foreach ($babs as $bab)
    @if(!$bab->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$babt->bab_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$bab->bab_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
