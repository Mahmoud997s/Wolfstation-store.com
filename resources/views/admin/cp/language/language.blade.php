@extends('layouts.admin')
@section('title')
    اللغات
@endsection
@section('app')
    <div class="card mb-4">
        <div class="card-header">
            <div class="sss">
                <button> <a style="color: aliceblue;" href="{{ route('languages.create') }}">اضافه</a> </button>
                <button id="clear"> حذف الكل </button>
            </div>
            <div class="rrr">
                قائمة اللغات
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
                        <th>الكود</th>
                        <th>معاينه </th>
                        <th>تعديل</th>
                        <th>مسح</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($languages as $language)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                </div>
                            </td>
                            <td>{{ $language->language_id }}</td>
                            <td>{{ $language->name }}</td>
                            <td>{{ $language->code }}</td>
                            <td><button onclick="Preview{{ $language->language_id }}()" style="background-color: green;"><i style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></td>
                            <td><button style="background-color: rgb(192, 192, 10);">
                                    <a style="color: aliceblue;" href="{{ route('languages.edit', $language->language_id) }}"><i class="fa-solid fa-pen-nib"></i> </a> </button></td>
                            <td> <button class="" data-bs-target="#exampleModalToggle_search{{ $language->language_id }}" data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                            <div class="Preview" id="Preview{{ $language->language_id }}">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview{{ $language->language_id }}()"><i class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <p>{{ $language->language_id }}</p>
                                        <p>{{ $language->name }}</p>
                                        <span>تاريخ النشر : {{ $language->created_at }} </span> <br>
                                        <span>{{ $language->updated_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </tr>
                        <script>
                            function Preview{{ $language->language_id }}() {
                                let Preview{{ $language->language_id }} = document.getElementById("Preview{{ $language->language_id }}");
                                Preview{{ $language->language_id }}.classList.add("Show_Preview")
                            }
                            function Close_Preview{{ $language->language_id }}() {
                                let Preview{{ $language->language_id }} = document.getElementById("Preview{{ $language->language_id }}");
                                Preview{{ $language->language_id }}.classList.remove("Show_Preview")
                            }
                        </script>
                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $language->language_id }}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">
                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متأكد من حذف {{ $language->name }}
                                    </div>
                                    <form action="{{ route('languages.destroy', $language->language_id) }}" method="post">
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
