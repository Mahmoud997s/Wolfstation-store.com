@foreach ($selects as $select)
    @if(!$select->shoo)
        متاح <label class="switch">
            <input type="checkbox" onchange="shoo{{$select->select_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$select->select_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
