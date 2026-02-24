@extends('admin.cp.head')
@section('title')
    الصفحة الرئيسية
@endsection
@section('app')

    <div class="card mb-4">
        <div class="card-header">

            <div class="sss">
                <button> <a style="color: aliceblue;" href="{{route('homes.create')}}">اضافه</a> </button>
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
                        <th>معاينه </th>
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
                                <?php        if ($home->language_id == $language->language_id) { ?>
                                <td>{{$language->name}}</td>
                                <?php        } ?>
                            @endforeach
                            <td><a href="{{route('homes.filter', $home->home_id)}}"> {{$home->title}}</a></td>

                            <td><button onclick="Preview{{$home->home_id}}()" style="background-color: green;"><i
                                        style="color: aliceblue;" class="fa-solid fa-magnifying-glass"></i></button></td>
                            <td><button style="background-color: rgb(192, 192, 10);"><a style="color: aliceblue;"
                                        href="{{ route('homes.edit', $home->home_id) }}"><i class="fa-solid fa-pen-nib"></i> </a>
                                </button></td>
                            <td><button class="" data-bs-target="#exampleModalToggle_search{{$home->home_id}}"
                                    data-bs-toggle="modal">
                                    <i style="color: aliceblue;" class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>

                            <div class="Preview" id="Preview{{$home->home_id}}">
                                <div class="content">
                                    <button class="close" onclick="Close_Preview{{$home->home_id}}()"><i
                                            class="fa-regular fa-circle-xmark"></i></button>
                                    <div class="form_add">
                                        <div class="d-inline" id="shoo{{$home->home_id}}">
                                            @if(!$home->shoo)
                                                نشر <label class="switch">
                                                    <input type="checkbox" onchange="shoo{{$home->home_id}}()">
                                                    <span class="slider round"></span>
                                                </label>
                                            @else
                                                الغاء النشر <label class="switch">
                                                    <input type="checkbox" checked onchange="noshoo{{$home->home_id}}()">
                                                    <span class="slider round"></span>
                                                </label>
                                            @endif
                                        </div>
                                        <script>
                                            function shoo{{$home->home_id}}() {
                                                const xhttp = new XMLHttpRequest();
                                                xhttp.onload = function () {
                                                    document.getElementById("shoo{{$home->home_id}}").innerHTML = this.responseText;
                                                }
                                                xhttp.open("GET", "{{route('homes.visible', $home->home_id)}}");
                                                xhttp.send();
                                            }
                                        </script>
                                        <script>
                                            function noshoo{{$home->home_id}}() {
                                                const xhttp = new XMLHttpRequest();
                                                xhttp.onload = function () {
                                                    document.getElementById("shoo{{$home->home_id}}").innerHTML = this.responseText;
                                                }
                                                xhttp.open("GET", "{{route('homes.hidden', $home->home_id)}}");
                                                xhttp.send();
                                            }
                                        </script>
                                        <div class="d-inline" id="instok{{$home->home_id}}">
                                            @if(!$home->instok)
                                                متاح <label class="switch">
                                                    <input type="checkbox" onchange="instok{{$home->home_id}}()">
                                                    <span class="slider round"></span>
                                                </label>
                                            @else
                                                غير متاح <label class="switch">
                                                    <input type="checkbox" checked onchange="noinstok{{$home->home_id}}()">
                                                    <span class="slider round"></span>
                                                </label>
                                            @endif
                                        </div>
                                        <script>
                                            function instok{{$home->home_id}}() {
                                                const xhttp = new XMLHttpRequest();
                                                xhttp.onload = function () {
                                                    document.getElementById("instok{{$home->home_id}}").innerHTML = this.responseText;
                                                }
                                                xhttp.open("GET", "{{route('homes.in_stock', $home->home_id)}}");
                                                xhttp.send();
                                            }
                                        </script>
                                        <script>
                                            function noinstok{{$home->home_id}}() {
                                                const xhttp = new XMLHttpRequest();
                                                xhttp.onload = function () {
                                                    document.getElementById("instok{{$home->home_id}}").innerHTML = this.responseText;
                                                }
                                                xhttp.open("GET", "{{route('homes.out_of_stock', $home->home_id)}}");
                                                xhttp.send();
                                            }
                                        </script>
                                        <a href='{{route('homes.touch', $home->home_id)}}'
                                            class='btn btn-outline-info pull-right'><i class='fa fa-check'></i>تحديث</a>

                                        <p>{{$home->home_id}}</p>
                                        <p>{{$home->title}}</p>
                                        @if($home->img)
                                            <img style="width:250px; height: 250px;" src="{{url('imgs/homes/', $home->img)}}"> <br>
                                        @else
                                            <img style="width:250px; height: 250px;" src="{{url('imgs/homes/avatar1.png')}}"> <br>
                                        @endif
                                        <span>تاريخ النشر : {{$home->created_at}} </span> <br>
                                        <span>{{$home->updated_at}}</span>
                                        <p>{{$home->describe}}</p>
                                        <p>{{$home->kyword}}</p>
                                        <h2>{{$home->name}}</h2>
                                        <?php    echo $home->text; ?>
                                    </div>
                                </div>
                            </div>
                        </tr>
                        <script>
                            function Preview{{$home->home_id}}() {
                                let Preview{{$home->home_id}} = document.getElementById("Preview{{$home->home_id}}");
                                Preview{{$home->home_id}}.classList.add("Show_Preview")
                            }
                            function Close_Preview{{$home->home_id}}() {
                                let Preview{{$home->home_id}} = document.getElementById("Preview{{$home->home_id}}");
                                Preview{{$home->home_id}}.classList.remove("Show_Preview")
                            }
                        </script>

                        <div class="modal search_bar fade" id="exampleModalToggle_search{{$home->home_id}}" aria-hidden="true"
                            aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog pt-5 pb-5">

                                <div class="modal-content aaassaaswed modal-dialog-centered">
                                    <div class="alert alert-danger" role="alert">
                                        هل انت متأكد من حذف {{$home->title}}
                                    </div>

                                    <form action="{{route('homes.destroy', $home->home_id)}}" method="post">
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
