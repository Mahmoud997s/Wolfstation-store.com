@foreach ($post_cons as $post_con)
    @if(!$post_con->instok)
        نشر <label class="switch">
            <input type="checkbox" onchange="instok{{$post_con->post_con_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        الغاء النشر <label class="switch">
            <input type="checkbox" checked onchange="noinstok{{$post_con->post_con_id}}()">
            <span class="slider round"></span>
        </label>
    @endif


@endforeach
