@foreach ($collectioncons as $collectioncon)
    @if(!$collectioncon->instok)
        متاح <label class="salla-switch">
            <input type="checkbox" onchange="instok{{$collectioncon->collectioncon_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="salla-switch">
            <input type="checkbox" checked onchange="noinstok{{$collectioncon->collectioncon_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
