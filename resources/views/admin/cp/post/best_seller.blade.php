@foreach ($posts as $post)
    @if(!$post->is_best_seller)
        الأكثر مبيعاً <label class="switch">
            <input type="checkbox" onchange="best_seller{{$post->post_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        إزالة من الأكثر مبيعاً <label class="switch">
            <input type="checkbox" checked onchange="no_best_seller{{$post->post_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
