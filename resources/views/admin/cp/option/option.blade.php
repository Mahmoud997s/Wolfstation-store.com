@extends('layouts.admin')
@section('title')
    خيارات العناصر
@endsection
@section('app')
    <div class="card mb-4">
        <div class="card-header">
            <div class="sss">
                <button> <a style="color: aliceblue;" href="{{ route('options.create') }}">اضافه</a> </button>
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
                        <th>اسم الخيار</th>
                        <th>النوع</th>
                        <th>الحالة</th>
                        <th>معاينه </th>
                        <th>تعديل</th>
                        <th>مسح</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($options as $option)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                </div>
                            </td>
                            <td>{{ $option->option_id }}</td>
                            <td>{{ $option->name }}</td>
                            <td>{{ $option->type }}</td>
                            <td>
                                <label class="salla-switch">
                                    <input type="checkbox" class="status-toggle" 
                                        data-id="{{ $option->option_id }}" 
                                        data-model="option" 
                                        data-column="shoo"
                                        {{ $option->shoo ? 'checked' : '' }}>
                                    <span class="salla-slider"></span>
                                </label>
                            </td>
                            <td><button onclick="Preview{{ $option->option_id }}()" style="background-color: green;"><i style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></td>
                            <td><button style="background-color: rgb(192, 192, 10);">
                                    <a style="color: aliceblue;" href="{{ route('options.edit', $option->option_id) }}"><i class="fa-solid fa-pen-nib"></i> </a> </button></td>
                            <td> <button class="" data-bs-target="#exampleModalToggle_search{{ $option->option_id }}" data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                            <div class="Preview" id="Preview{{ $option->option_id }}">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview{{ $option->option_id }}()"><i class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <p>{{ $option->option_id }}</p>
                                        <p>{{ $option->name }}</p>
                                        <span>تاريخ النشر : {{ $option->created_at }} </span> <br>
                                        <span>{{ $option->updated_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </tr>
                        <script>
                            function Preview{{ $option->option_id }}() {
                                let Preview{{ $option->option_id }} = document.getElementById("Preview{{ $option->option_id }}");
                                Preview{{ $option->option_id }}.classList.add("Show_Preview")
                            }
                            function Close_Preview{{ $option->option_id }}() {
                                let Preview{{ $option->option_id }} = document.getElementById("Preview{{ $option->option_id }}");
                                Preview{{ $option->option_id }}.classList.remove("Show_Preview")
                            }
                        </script>
                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $option->option_id }}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">
                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متأكد من حذف {{ $option->name }}
                                    </div>
                                    <form action="{{ route('options.destroy', $option->option_id) }}" method="post">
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

@section('scripts')
    <script src="{{ asset('js/Admin/admin_status.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/shared/checkAll.js') }}?v={{ time() }}"></script>
@endsection
