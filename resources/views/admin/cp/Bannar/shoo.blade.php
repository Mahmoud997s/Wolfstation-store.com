@foreach ($Bannars as $Bannar)
    @if(!$Bannar->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$Bannar->Bannar_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$Bannar->Bannar_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
