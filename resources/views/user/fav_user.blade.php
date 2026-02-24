@extends('user.head')
@php
    $user_login = session('user_login');
    if ($user_login == 0) {
        header("Location: /users/create");
        exit(0);
    }
@endphp
@section('content')
    @if($favs->count() >= 1)
        <section class="products S4_home">
            <div class="user_packeges">

                <div class="container">
                    <h3>منتجات في المفضلات </h3>
                    <?php    $fhkd[1] = 1 ?>
                    <?php    $dhsd = 1;?>
                    <div class="row">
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
                                                            @foreach ($all_posts as $post)
                                                                @if ($post_con->post_id == $post->post_id)
                                                                    <a class="image" href="./singel_product.html"><img src="{{url('imgs/posts', $post->img)}}"
                                                                            alt="" style="height: 210px"></a>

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
            </div>
        </section>
    @else
        <section class="cart_page">
            <div class="user_packeges">
                <div class="alert alert-danger" role="alert">
                    لا يوجد منتجات في المفضلات
                </div>
            </div>
        </section>
    @endif
@endsection