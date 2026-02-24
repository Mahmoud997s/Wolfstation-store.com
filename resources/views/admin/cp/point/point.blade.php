@extends('layouts.admin')
@section('title')
    النقاط
@endsection
@section('app')
    <div class="card mb-4">
        <div class="card-header">
            <div class="sss">
                <button> <a style="color: aliceblue;" href="{{ route('points.create') }}">اضافه</a> </button>
                <button id="clear"> حذف الكل </button>
            </div>
            <div class="rrr">
                قائمة النقاط
                <i class="fas fa-table me-1"></i>
            </div>
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>اختر</th>
                        <th>id</th>
                        <th>اسم العميل</th>
                        <th>عدد النقاط</th>
                        <th>معاينه </th>
                        <th>تعديل</th>
                        <th>مسح</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($points as $point)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                </div>
                            </td>
                            <td>{{ $point->point_id }}</td>
                            @foreach ($users as $user)
                                @if ($user->id == $point->user_id)
                                    <td>{{ $user->name }}</td>
                                @endif
                            @endforeach
                            <td>{{ $point->point }}</td>
                            <td><button onclick="Preview{{ $point->point_id }}()" style="background-color: green;"><i style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></td>
                            <td><button style="background-color: rgb(192, 192, 10);">
                                    <a style="color: aliceblue;" href="{{ route('points.edit', $point->point_id) }}"><i class="fa-solid fa-pen-nib"></i> </a> </button></td>
                            <td> <button class="" data-bs-target="#exampleModalToggle_search{{ $point->point_id }}" data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>

                            <div class="Preview" id="Preview{{ $point->point_id }}">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview{{ $point->point_id }}()"><i class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <p>{{ $point->point_id }}</p>
                                        <span>تاريخ النشر : {{ $point->created_at }} </span> <br>
                                        <span>{{ $point->updated_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </tr>
                        <script>
                            function Preview{{ $point->point_id }}() {
                                let Preview{{ $point->point_id }} = document.getElementById("Preview{{ $point->point_id }}");
                                Preview{{ $point->point_id }}.classList.add("Show_Preview")
                            }
                            function Close_Preview{{ $point->point_id }}() {
                                let Preview{{ $point->point_id }} = document.getElementById("Preview{{ $point->point_id }}");
                                Preview{{ $point->point_id }}.classList.remove("Show_Preview")
                            }
                        </script>
                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $point->point_id }}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">
                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متأكد من حذف النقاط لهذا العميل؟
                                    </div>
                                    <form action="{{ route('points.destroy', $point->point_id) }}" method="post">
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
