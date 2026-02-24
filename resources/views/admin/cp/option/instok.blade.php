@foreach ($options as $option)
    @if(!$option->instok)
        نشر <label class="switch">
            <input type="checkbox" onchange="instok{{$option->option_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$option->option_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
