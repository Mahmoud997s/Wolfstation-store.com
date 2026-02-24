@foreach ($languages as $language)
    @if(!$language->shoo)
        نشر <label class="switch">
            <input type="checkbox" onchange="shoo{{$language->language_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$language->language_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
