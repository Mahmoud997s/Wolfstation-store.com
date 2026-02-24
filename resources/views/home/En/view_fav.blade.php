@extends('home.En.head')
@php
    $user_login = session('user_login');
    if ($user_login == 0) {
        header("Location: /users/create");
        exit(0);
    }
@endphp
@section('content')
    <section class="intro_pages">
        <div class="container">

            <div class="links_1 mt-5">
                <img src="{{ url('homecss/img/catt_1.webp') }}" alt="">
                <div class="">
                    <h1>المفضله</h1>
                    <ul>
                        <li> <a href="./index.html">الصفحة الرئيسية</a> </li>
                        >>
                        <li> <a href="./blog.html">المدونه</a> </li>
                    </ul>
                </div>
            </div>

        </div>
    </section>
    @if($favs->count() >= 1)
        <section class="products S4_home">
            <div class="container">
                <h3>منتجات في المفضلات </h3>



                <div class="row">
                    <?php    $fhkd[1] = 1 ?>
                    <?php    $dhsd = 1;?>
                    @foreach ($favs as $fav)
                        @foreach ($post_cons as $post_con)
                            @if ($fav->post_con_id == $post_con->post_con_id)
                                        <?php
                                            $vlau = $post_con->cost;
                                            $vlaule = $post_con->cost;
                                            $fhkd[$dhsd] = $post_con->cost;
                                            $fhkd_id[$dhsd] = $post_con->post_con_id;
                                            $dhsd++;
                                ?>
                                        <div class="col-lg-3">
                                            <div class=" box ">

                                                <div class="item">
                                                    @foreach ($posts as $post)
                                                        @if ($post_con->post_id == $post->post_id)
                                                            <a class="image" href="./singel_product.html"><img src="{{url('imgs/posts', $post->img)}}"
                                                                    alt=""></a>

                                                            <span> {{  $post->describe }}</span>
                                                            <?php                        $urlpost = $post->post_id; ?>
                                                            <h3> <a href="{{route('Product', $urlpost)}}"> {{$post_con->name }}</a> </h3>
                                                            <span> سعر رهيب </span>
                                                            <span> {{number_format($fhkd[1] / session('currencie_cost'), 2, '.', '')}}
                                                                {{ session('currencie_name')}} </span>
                                                            <form class="Login_form" action="{{route('like.destroy', $fav->like_id)}}" method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="add-to-cart"> احذف من المفضلات </button>
                                                            </form>
                                                        @endif
                                                    @endforeach
                                                </div>

                                            </div>
                                        </div>
                            @endif
                        @endforeach
                    @endforeach

                    <button class="link_button add-to-cart mt-3"> احذف الجميع من المفضله </button>

                </div>

            </div>
        </section>
    @else
        <div class="user_packeges">

            <div class="alert alert-danger" role="alert">
                لا يوجد منتجات في المفضلات
            </div>
        </div>
    @endif

    <div id="popup">
        <button class="btn btn-dark" id="out"
            style="color:white!important;  background-color: rgb(245, 107, 107);border:none"> <i class="fa-solid fa-x"></i>
        </button>

        <span id="popupMessage"></span>

    </div>


@endsection