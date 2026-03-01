@extends('home.En.head')
@section('content')
<style>
    /* NUCLEAR IMAGE FIT FIX - EN PRODUCT RELATED */
    .S4_home .item {
        padding: 0 !important;
        margin: 10px !important;
        overflow: hidden !important;
        display: flex !important;
        flex-direction: column !important;
        border: 2px solid var(--btnColor) !important;
        background: #1a1a1a !important;
        border-radius: 15px !important;
    }
    .S4_home .item a, .S4_home .item .box {
        padding: 0 !important;
        margin: 0 !important;
        display: block !important;
        width: 100% !important;
    }
    .S4_home .item img {
        width: 100% !important;
        height: 380px !important;
        object-fit: cover !important;
        display: block !important;
        border-radius: 0 !important;
        margin: 0 !important;
    }
    .Ptoducts .item .add-to-cart, .S4_home .item .add-to-cart {
        width: 100% !important;
        margin-top: auto !important;
        border-radius: 0 0 12px 12px !important;
        padding: 18px !important;
        background: var(--btnColor) !important;
        color: #000 !important;
        font-weight: 900 !important;
        font-size: 18px !important;
        border: none !important;
        display: block !important;
    }
</style>
    @foreach ($posts as $post)
        <?php
            $amrwaae = array('%20', ' ');
            $titel = $post->name;
            $urlpost = str_replace($amrwaae, '-', $titel);
            $urlpost = $post->post_id . '-' . $urlpost . '.html';
        ?>

        <?php    $hfjdsfd = 0; ?>
        <!-- intro to pages -->
        <section class="intro_pages">
            <div class="container">

                <div class="links_1 mt-5">
                    <img src="{{url('imgs/posts', $post->img)}}" alt="">
                    <div class="">
                        <h1>{{$post->name}}</h1>
                        <ul>
                            <li> <a href="{{url('/')}}">الصفحة الرئيسية</a> </li>
                            >>
                            @foreach ($all_cats as $all_cat)
                                @if($all_cat->cat_id == $post->cat_id)
                                            <?php
                                    // $amrwaae=array('%20',' ');
                                    // $titel=$all_cat->url;
                                    $cat_name = $all_cat->name;
                                    // $urlcat=str_replace($amrwaae,'-',$titel);
                                    $urlcat = $all_cat->cat_id;//.'-'.$urlcat.'.html';
                                            ?>
                                            <li> <a href="{{route('category', $urlcat)}}">{{$cat_name}}</a> </li>
                                @endif
                            @endforeach
                            >>
                            @foreach ($all_babs as $all_bab)
                                @if($all_bab->bab_id == $post->bab_id)
                                            <?php
                                    // $amrwaae=array('%20',' ');
                                    // $titel=$all_bab->url;
                                    // $urlbab=str_replace($amrwaae,'-',$titel);
                                    $urlbab = $all_bab->bab_id;//.'-'.$urlbab.'.html';
                                            ?>
                                            <li> <a href="{{route('group', $urlbab)}}">{{$all_bab->name}}</a> </li>
                                @endif
                            @endforeach
                            >>
                            <li> <a href="{{route('product', $urlpost)}}">{{$post->name}}</a> </li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>



        <!-- S1 single product -->
        <section class="S1_Single_product Ptoducts">
            <div class="container">

                <div class="row">
                    <div class="col-lg-7 box">

                        <div id="content-wrapper">


                            <div class="column">
                                <img id=featured src="{{url('imgs/posts/', $post->img)}}">

                                <div id="slide-wrapper">
                                    <img id="slideRight" class="arrow"
                                        src="https://github.com/divanov11/image_slider_frontend/blob/master/images/arrow-right.png?raw=true">

                                    <div id="slider">
                                        <img class="thumbnail active" src="{{url('imgs/posts/', $post->img)}}">

                                        @foreach($imgposts as $imgpost)
                                            @if($imgpost->post_id == $post->post_id)
                                                <img class="thumbnail active" src="{{url('imgs/imgposts/', $imgpost->img)}}">
                                            @endif
                                        @endforeach
                                    </div>
                                    <img id="slideLeft" class="arrow"
                                        src="https://github.com/divanov11/image_slider_frontend/blob/master/images/arrow-left.png?raw=true">

                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="col-lg-5 box">
                        <h3>{{$post->title}}</h3>
                        <p>
                            ({{$post->created_at}})
                            {{$post->describe}}
                        </p>

                        <h5> القسم :<a href="{{route('category', $urlcat)}}">{{$cat_name}}</a> </h5>


                        <ul id="counter" class="adad_sheraa">
                            <li>
                                <img src="{{url('homecss/img/fire.gif')}}" alt="">
                                <span> عدد مرات الشراء </span>
                            </li>
                            <div class="cunt">
                                <li class="counter-value" data-count="3200">0</li>
                                <span>+</span>
                            </div>
                        </ul>







                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="linkq" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" style="background-color: white;border-radius: 0px;
        " data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                    aria-selected="true">الخيارات</button>
                            </li>
                            <li class="linkq" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" style="background-color: white;border-radius: 0px;
        " data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                                    aria-selected="false">التفاصيل</button>
                            </li>
                            <li class="linkq" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" style="background-color: white;border-radius: 0px;
        " data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact"
                                    aria-selected="false">التقييمات</button>
                            </li>

                        </ul>

                        <div class="tab-content" id="pills-tabContent">

                            <div class="tab-pane chose fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab">

                                <ul>
                                    <p>{{$post->ask}}</p>

                                    <?php    $fhkd[1] = $post->cost; ?>


                                </ul>
                                <!-- ربط رقم خيار المنتج هنا -->
                                <?php    $hfjdsfd = 0; ?>

                                @foreach ($carts as $cart)

                                    <?php        $hfjd = 1; ?>


                                    @if($hfjd == 1)

                                        <div class="product_in_cart_container">
                                            <ul>
                                                <li>
                                                    <div class="pro">
                                                        <div class="text">

                                                            <?php            $gerty = 0; ?>
                                                            @foreach ($cartcons as $cartcon)
                                                                @if($cart->cart_id == $cartcon->cart_id)
                                                                    <?php                    $gerty = 1; ?>
                                                                @endif
                                                            @endforeach
                                                            @if($gerty != 1)
                                                                <?php                $KSDAJSA = 1; ?>

                                                                <form class="Login_form" id="form"
                                                                    action="{{route('addcartcon', $cart->cart_id)}}" method="post">
                                                                    @csrf
                                                                    @foreach($post_con_ins as $post_con_in)
                                                                        @if($post_co->post_con_id == $post_con_in->post_con_id)
                                                                            @if($post_con_in->input == 'checkbox')

                                                                                <input class=" mycheck" type="checkbox" name="yes" value="yes" required
                                                                                    role="switch">
                                                                                <label for="yes">{{ $post_con_in->placeholder  }} </label><br>
                                                                            @else
                                                                                <label>{{ $post_con_in->placeholder  }} <span
                                                                                        style="color:red">*!?</span> </label><br>
                                                                                <input class="nav-link inp myInput" type="{{ $post_con_in->input }}"
                                                                                    name="text{{ $post_con_in->post_con_in_id}}"
                                                                                    placeholder="{{ $post_con_in->placeholder  }}" required>
                                                                            @endif
                                                                        @endif
                                                                    @endforeach


                                                                </form>
                                                            @endif


                                                        </div>
                                                    </div>
                                                </li>


                                            </ul>

                                        </div>

                                        <?php            $tre = 0; ?>
                                        @foreach ($post_cons as $post_con)
                                            @if($post_con->post_id == $post->post_id & $tre == 0)
                                                    <span>{{$post_con->name}}</span>
                                                    <span>{{number_format($post_con->le / session('currencie_cost'), 2, '.', '')}}
                                                        {{ session('currencie_name')}}</span>
                                                    <?php                    $conid = $post_con->post_con_id;
                                                $tre = 1; ?>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                                @if($hfjdsfd == 0)
                                    <select onchange="showCustomer(this.value)" class="form-select"
                                        aria-label="Default select example" id="mySelect">
                                        <?php        $dhsd = 1;?>
                                        <option value="">اختر</option>

                                        @foreach ($post_cons as $post_con)
                                            @if($post_con->post_id == $post->post_id)
                                                                        <?php
                                                            $vlau = $post_con->cost;
                                                            $vlaule = $post_con->cost;
                                                            $fhkd[$dhsd] = $post_con->cost;
                                                            $fhkd_id[$dhsd] = $post_con->post_con_id;
                                                            $dhsd++;
                                                ?>
                                                                        <option value="{{$post_con->post_con_id}}">{{$post_con->name}}</option>


                                            @endif
                                        @endforeach
                                    </select>
                                    <br>

                                    @if($post_co)
                                        <div class="product_in_cart_container">
                                            <ul>
                                                <li>
                                                    <div class="pro">
                                                        <div class="text">
                                                            <div class="">
                                                                <form class="Login_form" id="form" action="{{route('addcartconc')}}"
                                                                    method="post">

                                                                    @csrf
                                                                    <select class="form-select" aria-label="Default select example"
                                                                        name="cost" id="mynewSelect">
                                                                        <div id="txtHint">
                                                                        </div>
                                                                    </select>
                                                                    <div id="newtxtHint"></div>






                                                                    <div id="div_id_ajaw">

                                                                        <label>كود الاختيار</label>
                                                                        <input type="text" class="nav-link inp" value="{{$fhkd_id[1]}}"
                                                                            id="selectle" name="select" readonly style="width:60px;">

                                                                        @foreach($post_con_ins as $post_con_in)
                                                                            @if($post_co->post_con_id == $post_con_in->post_con_id)

                                                                                @if($post_con_in->input == 'checkbox')
                                                                                    <input class="form-check-input mycheck" type="checkbox"
                                                                                        name="yes" value="yes" required>
                                                                                    <label for="yes">{{ $post_con_in->placeholder  }} </label><br>

                                                                                @elseif($post_con_in->input != 'checkbox' && $post_con_in->input != 'select')
                                                                                    <label>{{ $post_con_in->placeholder  }} <span
                                                                                            style="color:red">*!?</span> </label><br>
                                                                                    <input class="nav-link inp myInput"
                                                                                        type="{{ $post_con_in->input }}"
                                                                                        name="text{{ $post_con_in->post_con_in_id}}"
                                                                                        placeholder="{{$post_con_in->placeholder}}" required>

                                                                                @endif
                                                                            @endif
                                                                        @endforeach

                                                                        @if(session('user_login') == 0)


                                                                            <span style="color:red">يجب تسجيل الدخول </span>

                                                                        @endif
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>

                                        </div>

                                        <div id="alertOverlay"></div>
                                        <div id="customAlert">
                                            <i class="fa-solid fa-x" onclick="closeAlert()"></i>

                                            <p id="alertMessage"></p>
                                        </div>
                                    @endif

                                    <ul>
                                        <p> <i class="fa-solid fa-money-bill"></i> السعر </p>
                                        <div class="sall">
                                            <span
                                                id="myParagraph">{{number_format($fhkd[1] / session('currencie_cost'), 2, '.', '')}}
                                            </span>
                                        </div>
                                    </ul>
                                @endif

                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">

                                <div class="detils" style="color:white">
                                    {{$post->name}}
                                </div>
                                <div class="detils" style="color:white">
                                    @if($post->imgdes != null)
                                        <img style="width:100%" src="{{url('imgs/posts/', $post->imgdes)}}">
                                    @else
                                        <span style="color:red">لا يوجد صورة </span>

                                    @endif
                                </div>

                                <div class="detils" style="color:white">

                                    @if($post->iframe2 != null)
                                        <?php        echo $post->iframe2; ?>
                                    @else
                                        <span style="color:red">لا يوجد فيديو للشرح </span>
                                    @endif
                                </div>
                                <div class="detils" style="color:white">
                                    <?php    echo $post->text; ?>
                                </div>
                                <div class="detils" style="color:white">
                                    @if($post->iframe != null)
                                        <?php        echo $post->iframe; ?>
                                    @else
                                        <span style="color:red">لا يوجد فيديو للشرح </span>
                                    @endif
                                </div>
                            </div>
                            <div class="tab-pane fade input_shehap_haymlo" id="pills-contact" role="tabpanel"
                                aria-labelledby="pills-contact-tab">
                                <?php    $tayeb = 'post' ?>
                                <form class="Login_form commen"
                                    action="{{route('coments_add', ['post_id' => $post->post_id, 'tayeb' => $tayeb])}}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="input-group flex-nowrap">
                                        <input type="text" name="text" class="form-control" placeholder="Comment"
                                            aria-label="Comment" aria-describedby="addon-wrapping">
                                    </div>
                                    <select class="form-select" aria-label="Default select example" name="rate">
                                        <option selected style="color:white">RATE</option>
                                        <option value="1" style="color:white">1</option>
                                        <option value="2" style="color:white">2</option>
                                        <option value="3" style="color:white">3</option>
                                        <option value="4" style="color:white">4</option>
                                        <option value="5" style="color:white">5</option>
                                    </select>

                                    <div class="input-group mb-3">
                                        <input class="filesa" type="file" class="form-control" id="inputGroupFile02" name="img">
                                        <label class="input-group-text" for="inputGroupFile02"> اضافه صوره الي التقييم </label>
                                    </div>

                                    <button class="add-to-cart">تسجيل</button>
                                </form>
                                <br></br>
                                <?php    $user_imgs = 0; ?>
                                @foreach($coments as $coment)
                                    @if($coment->tayeb == 'post')

                                        @if($coment->post_id == $post->post_id)

                                                    @foreach($users as $user)
                                                        @if($coment->user_id == $user->user_id)
                                                                                <?php 
                                                            $user_ids = $user->user_id;
                                                                                $user_names = $user->name;
                                                                                $user_imgs = $user->img; 
                                                            ?>
                                                        @endif
                                                    @endforeach

                                                    <div class="rate">
                                                        <div class="images">
                                                            <?php                if ($user_imgs != null) {?>
                                                            <img style="height:50px;width:50px;border-radius:50%;"
                                                                src="{{url('imgs/users/', $user_imgs)}}" />
                                                            <?php
                                            } else {?>
                                                            <img style="width:100px;border-radius:50%;" src="{{url('homecss/img/user.webp')}}" />
                                                            <?php
                                            }
                                            ?>
                                                            <div data-tooltip="شراء موثق" data-placement="top" class="pop_up_S_p pop_up">
                                                                <i class="fa-solid  fa-check"></i>
                                                            </div>
                                                        </div>

                                                        <ul class="adad_sheraa">
                                                            <li>

                                                                <span>{{ $user_names}} </span><br></br>
                                                                <span>{{ $coment->text}} </span>
                                                                <ul class="stars">
                                                                    @for($i = 1; $i <= $coment->rate; $i++)
                                                                        <li><i class="fa-solid fa-star"></i></li>
                                                                        {{-- <li><i class="fa-solid fa-star"></i></li>
                                                                        <li><i class="fa-solid fa-star"></i></li>
                                                                        <li><i class="fa-solid fa-star"></i></li>
                                                                        <li><i class="fa-solid fa-star"></i></li> --}}
                                                                    @endfor
                                                                </ul>
                                                                <span style="color: aliceblue"> {{ $coment->created_at}}</span>

                                                            </li>

                                                            {{-- <img src="{{url('imgs/coments',$coment->img)}}" alt="" class="imge"> --}}
                                                            <?php                if ($coment->img != null) {?>
                                                            <img src="{{url('imgs/coments', $coment->img)}}" class="imge">
                                                            <?php
                                            } else {?>

                                                            <?php
                                            }
                                            ?>
                                                        </ul>
                                                    </div>
                                        @endif
                                    @endif

                                @endforeach



                            </div>


                        </div>





                    </div>


                </div>




        </section>


        <div class="foot_final_product">

            <div class="right_side">
                <img src="{{url('homecss/img/product_1.webp')}}" alt="">
                <div class="text">
                    <h4>{{ $post->name }}</h4>
                    <!-- @if($post_co)
                        <span>{{number_format( $post_co->cost/ session('currencie_cost'), 2, '.', '')}} {{ session('currencie_name')}}</span>
                        <span>بدلا من </span>
                        <span> <del>{{number_format($post_co->le/ session('currencie_cost'), 2, '.', '')}} {{ session('currencie_name')}}$</del> </span>
             @endif -->
                </div>
            </div>

            <?php    $conid = ''; ?>

            <div class="lift_side">
                <?php    $tre = 0; ?>
                @if(session('user_login') == 1)

                    @foreach ($post_cons as $post_con)
                        @if($post_con->post_id == $post->post_id & $tre == 0 & $post->shoo == 1)
                            <?php                $conid = $post_con->post_con_id;
                                    $tre = 1; ?>

                            <button type="button" class="add-to-cart" onclick="checkInput()">اضف الى السله</button>

                            <button type="button" class="link_button" onclick="addfav{{$conid}}()"> اضف الى المفضله </button>
                        @elseif($post->shoo != 1)
                            <button type="button" class="add-to-cart"> المنتج غبر متاح</button>

                        @endif
                        <script type="text/javascript">
                            function addcart{{$conid}}() {
                                $.ajax({
                                    type: 'POST',
                                    url: '{{route('addcartpost', $conid)}}',
                                    data: {
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success: function (data) {
                                        if (data >= 1) {
                                            $("#cartnum").text(data);
                                        }
                                    }
                                });
                            }

                            function addfav{{$conid}}() {
                                $.ajax({
                                    type: 'POST',
                                    url: '{{route('addfavtpost', $conid)}}',
                                    data: {
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success: function (datae) {
                                        if (datae >= 1) {
                                            $("#favnum").text(datae);
                                        }
                                    }
                                });
                            }
                        </script>
                    @endforeach
                @else
                    <a class="link_button" href="{{ route('users.create') }}"> من فصلك سجل دخول</a>

                @endif
            </div>


        </div>

        <!-- منتجات قد تعجبك  -->

        <!-- section 4 -->
        @foreach ($collections as $collection)

            <!-- section 4 -->
            <section class="S4_home">
                <div class="container">
                    <div class="intro">
                        <h3>{{$collection->title}}</h3>
                        <p>{{$collection->describe}}</p>
                    </div>

                    <div class="owl-carousel slider_2 owl-theme" id="slider_2">
                        @foreach ($collection_cons as $collection_con)
                            @if($collection->collection_id == $collection_con->collection_id)


                                @foreach ($all_posts as $all_post)
                                    <?php                    $conid = ''; ?>
                                    @if($all_post->post_id == $collection_con->post_id)
                                        <div class="item">
                                            <?php
                                                    $amrwaae = array('%20', ' ');
                                                    $titel = $all_post->name;
                                                    $urlpost = str_replace($amrwaae, '-', $titel);
                                                    $urlpost = $all_post->post_id . '-' . $urlpost . '.html';
                                                ?>
                                            <a href="{{route('product', $urlpost)}}"><img
                                                    src="{{url('imgs/posts', $all_post->img)}}" alt=""></a>
                                            @if($all_post->shoo != 1)
                                                <div class="sold_out">
                                                    نفذت الكميه
                                                </div>
                                            @endif
                                            {{$all_post->post_id}}
                                            @foreach ($all_cats as $all_cat)
                                                @if($all_cat->cat_id == $all_post->cat_id)
                                                    <span>{{$all_cat->name}}</span>
                                                @endif
                                            @endforeach
                                            <h3> <a href="{{route('product', $urlpost)}}">{{$all_post->name}}</a> </h3>
                                            <?php                        $tre = 0; ?>
                                            @foreach ($post_cons as $post_con)
                                                @if($post_con->post_id == $all_post->post_id & $tre == 0)
                                                    <span>{{$post_con->name}}</span>
                                                    <span>{{number_format($post_con->le / session('currencie_cost'), 2, '.', '')}}
                                                        {{ session('currencie_name')}}</span>
                                                    <?php                                $conid = $post_con->post_con_id;
                                                                    $tre = 1; ?>
                                                    @if($post_con->post_id == $all_post->post_id)
                                                        <button onclick="addcart{{$conid}}()" class="link_button add-to-cart">اضف السله </button>

                                                        <button onclick="addfav{{$conid}}()" class="link_button heart"> <i class="fa-regular fa-heart"></i>
                                                        </button>
                                                    @endif
                                                @endif

                                            @endforeach

                                        </div>
                                        <script type="text/javascript">
                                            function addcart{{$conid}}() {
                                                $.ajax({
                                                    type: 'POST',
                                                    url: '{{route('addcartpost', $conid)}}',
                                                    data: {
                                                        _token: '{{ csrf_token() }}'
                                                    },
                                                    success: function (data) {
                                                        if (data >= 1) {
                                                            $("#cartnum").text(data);
                                                        }
                                                    }
                                                });
                                            }

                                            function addfav{{$conid}}() {
                                                $.ajax({
                                                    type: 'POST',
                                                    url: '{{route('addfavtpost', $conid)}}',
                                                    data: {
                                                        _token: '{{ csrf_token() }}'
                                                    },
                                                    success: function (datae) {
                                                        if (datae >= 1) {
                                                            $("#favnum").text(datae);
                                                        }
                                                    }
                                                });
                                            }
                                        </script>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    </div>
                </div>
            </section>
        @endforeach
    @endforeach
    <div id="popup">
        <button id="out" style="color:white!important;  background-color: rgb(245, 107, 107);border:none"> <i
                class="fa-solid fa-x"></i>
        </button>

        <span id="popupMessage"></span>

    </div>


    <script>
        function showCustomer(str) {
            if (str === "") {
                document.getElementById("txtHint").innerHTML = "";
                document.getElementById("newtxtHint").innerHTML = "";
                return;
            }

            // الطلب الأول من ajax
            const xhttp1 = new XMLHttpRequest();
            xhttp1.onreadystatechange = function () {
                if (this.readyState === 4 && this.status === 200) {
                    document.getElementById("txtHint").innerHTML = this.responseText;
                }
            };
            xhttp1.open("GET", "{{url('ajax')}}/" + str, true);
            xhttp1.send();

            // الطلب الثاني من ajaxnew
            const xhttp2 = new XMLHttpRequest();
            xhttp2.onreadystatechange = function () {
                if (this.readyState === 4 && this.status === 200) {
                    document.getElementById("newtxtHint").innerHTML = this.responseText;
                }
            };
            xhttp2.open("GET", "{{url('ajaxnew')}}/" + str, true);
            xhttp2.send();
        }
    </script>



@endsection