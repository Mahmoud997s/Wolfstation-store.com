@extends('layouts.admin')
@section('title')
    خيارات المنتجات
@endsection
@section('app')
    <div class="card mb-4">
        <div class="card-header">
            <div class="sss">
                <button> <a style="color: aliceblue;" href="{{ route('prices.create') }}">اضافه</a> </button>
                <button id="clear"> حذف الكل </button>
            </div>
            <div class="rrr">
                قائمه خيارات المنتجات
                <i class="fas fa-table me-1"></i>
            </div>
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>اختر</th>
                        <th>id</th>
                        <th> خيارات المنتجات</th>
                        <th>معاينه </th>
                        <th>تعديل</th>
                        <th>مسح</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($prices as $price)
                        <tr>
                            <td>
                                <div class="form-check">
                                    <input onclick="clearAll()" class="form-check-input" type="checkbox" value=""
                                        id="flexCheckDefault">
                                </div>
                            </td>
                            <td>{{ $price->price_id }}</td>
                            @foreach ($posts as $post)
                                @if ($post->post_id == $price->post_id)
                                    <td>{{ $price->name }}</td>
                                @endif
                            @endforeach
                            <td><button onclick="Preview{{ $price->price_id }}()" style="background-color: green;"><i
                                        style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></td>
                            <td><button style="background-color: rgb(192, 192, 10);">
                                    <a style="color: aliceblue;" href="{{ route('prices.edit', $price->price_id) }}"><i
                                            class="fa-solid fa-pen-nib"></i> </a> </button></td>
                            <td> <button class="" data-bs-target="#exampleModalToggle_search{{ $price->price_id }}"
                                    data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>

                            <div class="Preview" id="Preview{{ $price->price_id }}">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview{{ $price->price_id }}()"><i
                                            class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <div class="d-inline" id="instok{{ $price->price_id }}">
                                            @if (!$price->instok)
                                                نشر <label class="switch">
                                                    <input type="checkbox" onchange="instok{{ $price->price_id }}()">
                                                    <span class="slider round"></span>
                                                </label>
                                            @else
                                                الغاء النشر <label class="switch">
                                                    <input type="checkbox" checked
                                                        onchange="noinstok{{ $price->price_id }}()">
                                                    <span class="slider round"></span>
                                                </label>
                                            @endif
                                        </div>

                                        <script>
                                            function instok{{ $price->price_id }}() {
                                                const xhttp = new XMLHttpRequest();
                                                xhttp.onload = function() {
                                                    document.getElementById("instok{{ $price->price_id }}").innerHTML = this.responseText;
                                                }
                                                xhttp.open("GET", "{{ route('.in_stock', $price->price_id) }}");
                                                xhttp.send();
                                            }
                                        </script>
                                        <script>
                                            function noinstok{{ $price->price_id }}() {
                                                const xhttp = new XMLHttpRequest();
                                                xhttp.onload = function() {
                                                    document.getElementById("instok{{ $price->price_id }}").innerHTML = this.responseText;
                                                }
                                                xhttp.open("GET", "{{ route('.out_of_stock', $price->price_id) }}");
                                                xhttp.send();
                                            }
                                        </script>
                                        <div class="d-inline" id="shoo{{ $price->price_id }}">
                                            @if (!$price->shoo)
                                                متاح <label class="switch">
                                                    <input type="checkbox" onchange="shoo{{ $price->price_id }}()">
                                                    <span class="slider round"></span>
                                                </label>
                                            @else
                                                غير متاح <label class="switch">
                                                    <input type="checkbox" checked
                                                        onchange="noshoo{{ $price->price_id }}()">
                                                    <span class="slider round"></span>
                                                </label>
                                            @endif
                                        </div>
                                        <script>
                                            function shoo{{ $price->price_id }}() {
                                                const xhttp = new XMLHttpRequest();
                                                xhttp.onload = function() {
                                                    document.getElementById("shoo{{ $price->price_id }}").innerHTML = this.responseText;
                                                }
                                                xhttp.open("GET", "{{ route('.visible', $price->price_id) }}");
                                                xhttp.send();
                                            }
                                        </script>
                                        <script>
                                            function noshoo{{ $price->price_id }}() {
                                                const xhttp = new XMLHttpRequest();
                                                xhttp.onload = function() {
                                                    document.getElementById("shoo{{ $price->price_id }}").innerHTML = this.responseText;
                                                }
                                                xhttp.open("GET", "{{ route('.hidden', $price->price_id) }}");
                                                xhttp.send();
                                            }
                                        </script>
                                        <a href='{{ route('.touch', $price->price_id) }}'
                                            class='btn btn-outline-info pull-right'><i class='fa fa-check'></i>تحديث</a>


                                        <p>{{ $price->price_id }}</p>
                                        <img style="width:250px; height: 250px;"
                                            src="{{ url('imgs/prices/', $price->img) }}"> <br>
                                        <p>{{ $price->name }}</p>
                                        {{ $price->text }}
                                    </div>
                                </div>
                            </div>
                        </tr>
                        <script>
                            function Preview{{ $price->price_id }}() {
                                let Preview{{ $price->price_id }} = document.getElementById("Preview{{ $price->price_id }}");
                                Preview{{ $price->price_id }}.classList.add("Show_Preview")
                            }

                            function Close_Preview{{ $price->price_id }}() {
                                let Preview{{ $price->price_id }} = document.getElementById("Preview{{ $price->price_id }}");
                                Preview{{ $price->price_id }}.classList.remove("Show_Preview")
                            }
                        </script>
                        <div class="modal search_bar fade" id="exampleModalToggle_search{{ $price->price_id }}"
                            aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">

                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متأكد من حذف {{ $price->name }}
                                    </div>

                                    <form action="{{ route('prices.destroy', $price->price_id) }}" method="post">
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
