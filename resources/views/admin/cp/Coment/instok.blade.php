@foreach ($coments as $coment)
    @if(!$coment->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$coment->coment_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$coment->coment_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
