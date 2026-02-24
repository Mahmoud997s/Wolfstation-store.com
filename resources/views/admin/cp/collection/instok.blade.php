@foreach ($collections as $collection)
    @if(!$collection->instok)
        متاح <label class="salla-switch">
            <input type="checkbox" onchange="instok{{$collection->collection_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        غير متاح <label class="salla-switch">
            <input type="checkbox" checked onchange="noinstok{{$collection->collection_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
