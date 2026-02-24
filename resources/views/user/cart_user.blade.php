@extends('user.head')
@php
    $user_login = session('user_login');
    if ($user_login == 0) {
        header("Location: /users/create");
        exit(0);
    }
@endphp
@section('content')
    <section class="cart_page">
        <div class="user_packeges">

            <div class="container">
                <div class="row">

                    <div class="col-lg-8">
                        <?php $total = 0; ?>
                        <h3>منتجات في السله </h3>
                        @foreach ($carts as $cart)
                            @foreach ($post_cons as $post_con)
                                @if ($cart->post_con_id == $post_con->post_con_id)
                                    <div class="product_in_cart_container">

                                        <ul>
                                            <li>

                                                <div class="pro">
                                                    <?php            $fhkd[1] = 1 ?>
                                                    <?php            $dhsd = 1;?>
                                                    @foreach ($all_posts as $post)
                                                        @if ($post_con->post_id == $post->post_id)
                                                                                            <?php
                                                                            $vlau = $post_con->cost;
                                                                            $vlaule = $post_con->cost;
                                                                            $fhkd[$dhsd] = $post_con->cost;
                                                                            $fhkd_id[$dhsd] = $post_con->post_con_id;
                                                                            $dhsd++;
                                                            ?>
                                                                                            <img src="{{url('imgs/posts', $post->img)}}" alt="">
                                                        @endif
                                                    @endforeach
                                                    <div class="text">
                                                        <h4>{{ $post_con->name }}</h4>
                                                        <p>{{ $post_con->text }}</p>
                                                        <span> {{number_format($fhkd[1] / session('currencie_cost'), 2, '.', '')}}
                                                            {{ session('currencie_name')}}</span>
                                                        <?php            $total = $total + $post_con->le; ?>
                                                        <form class="Login_form" action="{{route('cart.destroy', $cart->cart_id)}}"
                                                            method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="add-to-cart"> احذف من السله </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </li>


                                        </ul>

                                    </div>
                                @endif
                            @endforeach
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection