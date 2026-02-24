@foreach ($coments as $coment)
    @if(!$coment->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$coment->coment_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$coment->coment_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
