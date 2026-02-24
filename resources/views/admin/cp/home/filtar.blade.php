@extends('admin.cp.head')
@section('title')
الصفحة الرئيسية
@endsection
@section('app')

<div class="card mb-4">
    <div class="card-header">

        <div class="sss">
            <button> <a style="color: aliceblue;" href="{{route('homes.create')}}">اضافه</a>  </button>
            <button id="clear"> حذف الكل </button>
        </div>

        <div class="rrr">
           الصفحة الرئيسية
            <i class="fas fa-table me-1"></i>

        </div>


    </div>

    <div class="card-body">
        <table id="datatablesSimple">
            <thead>
                <tr>
                    <th>اختر</th>
                    <th>id</th>
                    <th>اللغة</th>
                    <th>الصفحة الرئيسية</th>
                    <th>معاينه</th>
                    <th>تعديل</th>
                    <th>مسح</th>
                </tr>
            </thead>

<tbody>

@foreach ($homes as $home)
<tr>
    <td>
        <div class="form-check">
            <input onclick="clearAll()" class="form-check-input" type="checkbox" value=""
                id="flexCheckDefault">
        </div>
    </td>
    <td>{{$home->home_id}}</td>
@foreach ($languages as $language)
<?php if ($home->language_id==$language->language_id) { ?>
    <td>{{$language->name}}</td>
<?php } ?>
@endforeach
    <td>{{$home->title}}</td>
    <th><button  onclick="Preview()"  style="background-color: green;"><i style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></th>
    <th><button style="background-color: rgb(192, 192, 10);">
    <a style="color: aliceblue;" href="{{ route('homes.edit',$home->home_id) }}"><i class="fa-solid fa-pen-nib"></i>  </a> </button></th>
    <th>

    <button class="" data-bs-target="#exampleModalToggle_search{{$home->home_id}}"  data-bs-toggle="modal">
         <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
    </button>
    </th>
<div class="Preview" id="Preview">
<div class="content">
    <button class="close" onclick="Close_Preview ()"><i class="fa-regular fa-circle-xmark"></i></button>
    <div class="form_add">
    <p>{{$home->home_id}}</p>
    <p>{{$home->title}}</p>
    </div>
</div>
</div>
</tr>

<div class="modal search_bar fade" id="exampleModalToggle_search{{$home->home_id}}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog pt-5 pb-5">

        <div class="modal-content aaassaaswed modal-dialog-centered">
            <div class="alert alert-danger" role="alert">
                هل انت متاكد من حذف {{$home->title}}
            </div>

      <form action="{{route('homes.destroy',$home->home_id)}}" method="post">
       @method('DELETE')
       @csrf
      <button type="submit" class="btn btn-danger" href="">نعم</button>
      </form>

        </div>
    </div>
</div>


@endforeach


</tbody>

        </table>
    </div>
</div>


</div>


@endsection
