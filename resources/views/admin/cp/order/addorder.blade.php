@extends('layouts.admin')
@section('title')
    الطلبات
@endsection

@section('app')
    <div class="card mb-4">
        <div class="card-header">

            <div class="sss">
                <button> <a target="_blank" style="color: aliceblue;" href="./Add.html">اضافه</a> </button>
                <button id="clear"> حذف الكل </button>
            </div>

            <div class="rrr">
                قائمه الطلبات
                <i class="fas fa-table me-1"></i>

            </div>


        </div>

        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>اختر</th>
                        <th>order id</th>
                        <th>user id</th>
                        <th>الاسم</th>
                        <th>رقم التليفون</th>
                        <th>معاينه</th>
                        <th>تعديل</th>
                        <th>مسح</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($orders as $order)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault">
                                </div>
                            </td>
                            <td>{{ $order->order_id }}</td>
                            @foreach ($users as $user)
                                <?php if($order->user_id==$user->user_id){ ?>
                                <td>{{ $user->user_id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->phone }}</td>
                                <?php } ?>
                            @endforeach

                            <th><button onclick="Preview()" style="background-color: green;"><i style="color: aliceblue;"
                                        class="fa-solid fa-magnifying-glass"></i></button></th>
                            <th><button style="background-color: rgb(192, 192, 10);">
                                    <a style="color: aliceblue;"
                                        href="{{ route('admin.languages.edit', $order->order_id) }}"><i
                                            class="fa-solid fa-pen-nib"></i> </a> </button></th>
                            <th>

                                <button class="" data-bs-target="#exampleModalToggle_search{{ $order->order_id }}"
                                    data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </th>
                            <div class="Preview" id="Preview">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview ()"><i
                                            class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <p>{{ $order->order_id }}</p>
                                    </div>
                                </div>
                            </div>
                        </tr>

                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $order->order_id }}"
                            aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">

                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متاكد من حذف {{ $order->name }}
                                    </div>

                                    <form action="{{ route('orders.destroy', $order->order_id) }}" method="post">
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
