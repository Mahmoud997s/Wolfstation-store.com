@extends('layouts.admin')
@section('title')
    خيارات العناصر
@endsection
@section('app')
    <div class="card mb-4">
        <div class="card-header">
            <div class="sss">
                <button id="clear"> حذف الكل </button>
            </div>
            <div class="rrr">
                قائمة خيارات العناصر
                <i class="fas fa-table me-1"></i>
            </div>
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>اختر</th>
                        <th>id</th>
                        <th>الاسم</th>
                        <th>المنتج</th>
                        <th>معاينه </th>
                        <th>تعديل</th>
                        <th>مسح</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($post_con_ins as $post_con_in)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                </div>
                            </td>
                            <td>{{ $post_con_in->post_con_in_id }}</td>
                            <td>{{ $post_con_in->name }}</td>
                            @foreach ($posts as $post)
                                @if ($post->post_id == $post_con_in->post_id)
                                    <td>{{ $post->name }}</td>
                                @endif
                            @endforeach
                            <td><button onclick="Preview{{ $post_con_in->post_con_in_id }}()" style="background-color: green;"><i style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></td>
                            <td><button style="background-color: rgb(192, 192, 10);">
                                    <a style="color: aliceblue;" href="{{ route('postcons.edit', $post_con_in->post_con_in_id) }}"><i class="fa-solid fa-pen-nib"></i> </a> </button></td>
                            <td> <button class="" data-bs-target="#exampleModalToggle_search{{ $post_con_in->post_con_in_id }}" data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>

                            <div class="Preview" id="Preview{{ $post_con_in->post_con_in_id }}">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview{{ $post_con_in->post_con_in_id }}()"><i class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <p>{{ $post_con_in->post_con_in_id }}</p>
                                        <p>{{ $post_con_in->name }}</p>
                                        <span>تاريخ النشر : {{ $post_con_in->created_at }} </span> <br>
                                        <span>{{ $post_con_in->updated_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </tr>
                        <script>
                            function Preview{{ $post_con_in->post_con_in_id }}() {
                                let Preview{{ $post_con_in->post_con_in_id }} = document.getElementById("Preview{{ $post_con_in->post_con_in_id }}");
                                Preview{{ $post_con_in->post_con_in_id }}.classList.add("Show_Preview")
                            }
                            function Close_Preview{{ $post_con_in->post_con_in_id }}() {
                                let Preview{{ $post_con_in->post_con_in_id }} = document.getElementById("Preview{{ $post_con_in->post_con_in_id }}");
                                Preview{{ $post_con_in->post_con_in_id }}.classList.remove("Show_Preview")
                            }
                        </script>
                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $post_con_in->post_con_in_id }}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">
                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متأكد من حذف {{ $post_con_in->name }}
                                    </div>
                                    <form action="{{ route('postcons.destroy', $post_con_in->post_con_in_id) }}" method="post">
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
