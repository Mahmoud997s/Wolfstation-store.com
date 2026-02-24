@foreach ($selects as $select)
    @if(!$select->instok)
        نشر <label class="switch">
            <input type="checkbox" onchange="instok{{$select->select_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$select->select_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
