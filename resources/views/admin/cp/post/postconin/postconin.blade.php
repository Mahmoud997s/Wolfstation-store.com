@extends('admin.cp.head')
@section('title')
 خيارات خيارات المنتجات
@endsection
@section('app')


<div class="card-body">
    @foreach($postcon as $item)
    <?php $postcon=$item->post_con_id ?> 

    @endforeach

    @foreach($postconins as $postconin)
    <?php $postconin=$postconin->post_con_id ?> 
    @endforeach



    <button> <a style="color: aliceblue;" href="{{route('addpost',$postcon)}}">اضافه</a>  </button>
    <br></br>
    <table id="datatablesSimple">
        <thead>
            <tr>
                <th>id</th>
                <th>Input</th>
                <th>Placeholder</th>
                <th> Value</th>
                <th> حذف</th>
            </tr>
        </thead>

<tbody>

    @foreach($postconins as $postconin)
    @foreach ($postcons as $postcon)

    @if($postcon->post_con_id == $postconin->post_con_id )

    <tr>
  
        <td>{{$postconin->post_con_in_id}}</td>
        <td>{{$postconin->input}}</td>
        <td>{{$postconin->placeholder}}</td>
        <td>{{$postconin->value}}</td>
       <td> <button class="" data-bs-target="#exampleModalToggle_search{{$postconin->post_con_in_id}}"  data-bs-toggle="modal">
            <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
       </button></td>
    </tr>
    @endif
    <div class="modal search_bar fade" id="exampleModalToggle_search{{$postconin->post_con_in_id}}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog pt-5 pb-5">
    
            <div class="modal-content aaassaaswed modal-dialog-centered">
                <div class="alert alert-danger" role="alert">
                    هل انت متاكد من حذف {{$postconin->input}}
                </div>
    
          <form action="{{route('postconin.destroy',$postconin->post_con_in_id)}}" method="post">
           @method('DELETE')
           @csrf
          <button type="submit" class="btn btn-danger" href="">نعم</button>
          </form>
    
            </div>
        </div>
    </div>
@endforeach
    @endforeach

    </tbody>
</div>
@endsection