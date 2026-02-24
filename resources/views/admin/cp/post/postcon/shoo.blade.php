@foreach ($post_cons as $post_con)
    @if(!$post_con->shoo)
        متاح <label class="switch">
            <input type="checkbox" onchange="shoo{{$post_con->post_con_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="switch">
            <input type="checkbox" checked onchange="noshoo{{$post_con->post_con_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
