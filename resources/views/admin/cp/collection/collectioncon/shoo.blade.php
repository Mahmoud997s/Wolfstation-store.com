@foreach ($collectioncons as $collectioncon)
    @if(!$collectioncon->shoo)
        نشر <label class="salla-switch">
            <input type="checkbox" onchange="shoo{{$collectioncon->collectioncon_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        إلغاء النشر <label class="salla-switch">
            <input type="checkbox" checked onchange="noshoo{{$collectioncon->collectioncon_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
