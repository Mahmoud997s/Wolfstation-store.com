@foreach ($languages as $language)
    @if(!$language->instok)
        متاح <label class="switch">
            <input type="checkbox" onchange="instok{{$language->language_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$language->language_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
