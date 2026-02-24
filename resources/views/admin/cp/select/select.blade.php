@extends('layouts.admin')
@section('title')
    الخيارات المحددة
@endsection
@section('app')
    <div class="card mb-4">
        <div class="card-header">
            <div class="sss">
                <button> <a style="color: aliceblue;" href="{{ route('selects.create') }}">اضافه</a> </button>
                <button id="clear"> حذف الكل </button>
            </div>
            <div class="rrr">
                قائمة الخيارات المحددة
                <i class="fas fa-table me-1"></i>
            </div>
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>اختر</th>
                        <th>id</th>
                        <th>اسم الخيار</th>
                        <th>المنتج الملحق</th>
                        <th>معاينه </th>
                        <th>تعديل</th>
                        <th>مسح</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($selects as $select)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                </div>
                            </td>
                            <td>{{ $select->select_id }}</td>
                            <td>{{ $select->name }}</td>
                            @foreach ($posts as $post)
                                @if ($post->post_id == $select->post_id)
                                    <td>{{ $post->name }}</td>
                                @endif
                            @endforeach
                            <td><button onclick="Preview{{ $select->select_id }}()" style="background-color: green;"><i style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></td>
                            <td><button style="background-color: rgb(192, 192, 10);">
                                    <a style="color: aliceblue;" href="{{ route('selects.edit', $select->select_id) }}"><i class="fa-solid fa-pen-nib"></i> </a> </button></td>
                            <td> <button class="" data-bs-target="#exampleModalToggle_search{{ $select->select_id }}" data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>

                            <div class="Preview" id="Preview{{ $select->select_id }}">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview{{ $select->select_id }}()"><i class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <p>{{ $select->select_id }}</p>
                                        <p>{{ $select->name }}</p>
                                        <span>تاريخ النشر : {{ $select->created_at }} </span> <br>
                                        <span>{{ $select->updated_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </tr>
                        <script>
                            function Preview{{ $select->select_id }}() {
                                let Preview{{ $select->select_id }} = document.getElementById("Preview{{ $select->select_id }}");
                                Preview{{ $select->select_id }}.classList.add("Show_Preview")
                            }
                            function Close_Preview{{ $select->select_id }}() {
                                let Preview{{ $select->select_id }} = document.getElementById("Preview{{ $select->select_id }}");
                                Preview{{ $select->select_id }}.classList.remove("Show_Preview")
                            }
                        </script>
                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $select->select_id }}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">
                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متأكد من حذف {{ $select->name }}
                                    </div>
                                    <form action="{{ route('selects.destroy', $select->select_id) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="btn btn-danger">نعم</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
