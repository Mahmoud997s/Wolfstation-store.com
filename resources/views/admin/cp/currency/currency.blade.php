@extends('layouts.admin')
@section('title')
    العملات
@endsection
@section('app')
    <div class="card mb-4">
        <div class="card-header">
            <div class="sss">
                <button> <a style="color: aliceblue;" href="{{ route('currencys.create') }}">اضافه</a> </button>
                <button id="clear"> حذف الكل </button>
            </div>
            <div class="rrr">
                قائمة العملات
                <i class="fas fa-table me-1"></i>
            </div>
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>اختر</th>
                        <th>id</th>
                        <th>العملة</th>
                        <th>القيمة</th>
                        <th>الترميز</th>
                        <th>معاينه </th>
                        <th>تعديل</th>
                        <th>مسح</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($currencys as $currency)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                </div>
                            </td>
                            <td>{{ $currency->currencie_id }}</td>
                            <td>{{ $currency->name }}</td>
                            <td>{{ $currency->cost }}</td>
                            <td>{{ $currency->code }}</td>
                            <td><button onclick="Preview{{ $currency->currencie_id }}()" style="background-color: green;"><i style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></td>
                            <td><button style="background-color: rgb(192, 192, 10);">
                                    <a style="color: aliceblue;" href="{{ route('currencys.edit', $currency->currencie_id) }}"><i class="fa-solid fa-pen-nib"></i> </a> </button></td>
                            <td> <button class="" data-bs-target="#exampleModalToggle_search{{ $currency->currencie_id }}" data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                            <div class="Preview" id="Preview{{ $currency->currencie_id }}">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview{{ $currency->currencie_id }}()"><i class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <p>{{ $currency->currencie_id }}</p>
                                        <p>{{ $currency->name }}</p>
                                        <span>تاريخ النشر : {{ $currency->created_at }} </span> <br>
                                        <span>{{ $currency->updated_at }}</span>
                                    </div>
                                </div>
                            </div>
                        </tr>
                        <script>
                            function Preview{{ $currency->currencie_id }}() {
                                let Preview{{ $currency->currencie_id }} = document.getElementById("Preview{{ $currency->currencie_id }}");
                                Preview{{ $currency->currencie_id }}.classList.add("Show_Preview")
                            }
                            function Close_Preview{{ $currency->currencie_id }}() {
                                let Preview{{ $currency->currencie_id }} = document.getElementById("Preview{{ $currency->currencie_id }}");
                                Preview{{ $currency->currencie_id }}.classList.remove("Show_Preview")
                            }
                        </script>
                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $currency->currencie_id }}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">
                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متأكد من حذف {{ $currency->name }}
                                    </div>
                                    <form action="{{ route('currencys.destroy', $currency->currencie_id) }}" method="post">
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
