@foreach ($collections as $collection)
    @if(!$collection->shoo)
        نشر <label class="salla-switch">
            <input type="checkbox" onchange="shoo{{$collection->collection_id}}()">
            <span class="slider round"></span>
        </label>
    @else
        إلغاء النشر <label class="salla-switch">
            <input type="checkbox" checked onchange="noshoo{{$collection->collection_id}}()">
            <span class="slider round"></span>
        </label>
    @endif
@endforeach
