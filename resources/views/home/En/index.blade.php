@extends('home.Ar.head')
@section('content')
<style>
    /* NUCLEAR IMAGE FIT FIX - ENGLISH */
    .S2_home .box, .S2_home .all_catt, .S2_home .sm_box, .S2_home .big_box, .S2_home a {
        padding: 0 !important;
        margin: 0 !important;
        overflow: hidden !important;
        display: block !important;
        border: none !important;
    }
    .S2_home .box img {
        width: 100% !important;
        height: 420px !important; 
        object-fit: cover !important;
        display: block !important;
        border-radius: 15px !important;
    }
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
    .S4_home .item .add-to-cart {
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
    .S4_home .item h3, .S4_home .item span {
        padding: 5px 15px !important;
    }
</style>
    <!-- S1home -->
    <section class="S1_home ">

        <div class="owl-carousel owl-theme" id="slider_1">

            @foreach ($Bannars as $Bannar)
                @if($Bannar->img != null)
                    <a href="{{$Bannar->link}}">
                        <div class="item">
                            <div class=" box">
                                <img src="{{url('imgs/Bannars', $Bannar->img)}}" alt="">
                            </div>
                        </div>
                    </a>
                @endif
            @endforeach


        </div>

    </section>



    <!-- S2home -->
    <section class="S2_home ">
        <div class="container">
            <div class="intro">
                <h3> الاقسام لدينا </h3>
                <hr>
            </div>
            <div class="row rowda">
                @foreach ($all_cats as $all_cat)
                    @if($all_cat->cat_id >= 3)
                        @if($all_cat->cat_id == 3)
                                        <?php
                                        $amrwaae = array('%20', ' ');
                                        $titel = $all_cat->url;
                                        $urlcat = str_replace($amrwaae, '-', $titel);
                                        $urlcat = $all_cat->cat_id . '-' . $urlcat . '.html';
                            ?>
                                        <div class=" big_box  all_catt wow bounceInUp">
                                            <a href="{{route('category', $urlcat)}}">
                                                <div class="box">
                                                    <img src="{{url('imgs/cats', $all_cat->img)}}" alt="">
                                                </div>
                                            </a>
                                        </div>

                        @else
                                        <?php
                                        $amrwaae = array('%20', ' ');
                                        $titel = $all_cat->url;
                                        $urlcat = str_replace($amrwaae, '-', $titel);
                                        $urlcat = $all_cat->cat_id . '-' . $urlcat . '.html';
                            ?>
                                        <div class="sm_box wow bounceInUp">
                                            <a href="{{route('category', $urlcat)}}">
                                                <div class="box">
                                                    <img src="{{url('imgs/cats', $all_cat->img)}}" alt="">
                                                </div>
                                            </a>
                                        </div>
                        @endif
                    @endif
                @endforeach

            </div>
        </div>
    </section>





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
                                <?php                $conid = ''; ?>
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
                                                    <?php                    $tre = 0; ?>
                                                    @foreach ($post_cons as $post_con)
                                                        @if($post_con->post_id == $all_post->post_id & $tre == 0)
                                                            <span>{{$post_con->name}}</span>
                                                            <span>{{number_format($post_con->le / session('currencie_cost'), 2, '.', '')}}
                                                                {{ session('currencie_name')}}</span>
                                                            <?php                            $conid = $post_con->post_con_id;
                                                                        $tre = 1; ?>
                                                            @if($post_con->post_id == $all_post->post_id)
                                                                <button onclick="addcart{{$conid}}()" class="add-to-cart">اضف السله </button>
                                                            @endif

                                                        @endif

                                                    @endforeach


                                                </div>
                                                <script type="text/javascript">
                                                    function addcart{{$conid}}() {
                                                        $.ajax({
                                                            type: 'get',
                                                            url: '{{route('addcartpost', $conid)}}',
                                                            success: function (data) {
                                                                if (data >= 1) {
                                                                    $("#cartnum").text(data);
                                                                }
                                                            }
                                                        });
                                                    }

                                                    function addfav{{$conid}}() {
                                                        $.ajax({
                                                            type: 'get',
                                                            url: '{{route('addfavtpost', $conid)}}',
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



    <!-- section 2 -->
    <section class="S5_home S7_home">
        <div class="container">
            <div class="intro">
                <h3>تصويركم</h3>
                <p> ماذا يقول علائنا عنا </p>
                <hr>
            </div>
            <div class="owl-carousel owl-theme slider_3" id="">
                <?php $rty = 0; ?>
                @foreach ($coments as $coment)
                    @if($coment->img != null & $rty <= 20)
                        <div class="item">
                            <div class="box">
                                <button class="pop_img" data-bs-target="#exampleModalToggle{{$coment->coment_id}}"
                                    data-bs-toggle="modal">
                                    <img class="photo" src="{{url('imgs/coments', $coment->img)}}" alt="">
                                </button>
                                @foreach($users as $user)
                                    @if($user->user_id == $coment->user_id)
                                        <img src="{{url('imgs/users', $user->img)}}" alt="">
                                        <h3>{{$user->name}}</h3>
                                    @endif
                                @endforeach
                                <ul>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i> </li>
                                </ul>
                                <p> {{ $coment->tayeb }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <?php $rty = 0; ?>
            @foreach ($coments as $coment)
                @if($coment->img != null & $rty <= 20)
                        <div class="modal fade" id="exampleModalToggle{{$coment->coment_id}}" aria-hidden="true"
                            aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">

                                <div class="modal-content">
                                    <img src="{{url('imgs/coments', $coment->img)}}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
    </section>




    <!-- section 2 -->
    <section class="S5_home">
        <div class="container">
            <div class="intro">
                <h3>آراء العملاء</h3>
                <p> ماذا يقول علائنا عنا </p>
                <hr>
            </div>
            <div class="owl-carousel owl-theme slider_3" id="">
                <?php $rty = 0; ?>
                @foreach ($coments as $coment)
                    @if($coment->img == null & $rty <= 20)
                        <div class="item">
                            <div class="box">
                                @foreach($users as $user)
                                    @if($user->user_id == $coment->user_id)
                                        <img src="{{url('imgs/users', $user->img)}}" alt="">
                                        <h3>{{$user->name}}</h3>
                                    @endif
                                @endforeach
                                <ul>
                                    <li> <i class="fa-solid fa-star"></i></li>
                                    <li> <i class="fa-solid fa-star"></i></li>
                                    <li> <i class="fa-solid fa-star"></i></li>
                                    <li> <i class="fa-solid fa-star"></i></li>
                                    <li> <i class="fa-solid fa-star"></i> </li>
                                </ul>
                                <p>{{ $coment->tayeb }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach


            </div>



        </div>
    </section>

    <div id="popup">
        <button class="btn btn-dark" id="out"
            style="color:white!important;  background-color: rgb(245, 107, 107);border:none"> <i class="fa-solid fa-x"></i>
        </button>

        <span id="popupMessage"></span>

    </div>

@endsection