@foreach ($Bannars as $Bannar)
    @if(!$Bannar->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$Bannar->Bannar_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$Bannar->Bannar_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
