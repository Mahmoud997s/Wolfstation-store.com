@foreach ($posts as $post)
    @if(!$post->instok)
        نشر <label class="switch">
            <input type="checkbox" onchange="instok{{$post->post_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$post->post_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
