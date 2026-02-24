@extends('home.Ar.head')
@php
    $user_login = session('user_login');
    if ($user_login == 0) {
        header("Location: /users/create");
        exit(0);
    }
@endphp

@section('content')
<style>
/* CSS fix for iPhone 14 Pro Max & smaller screens (<= 430px) */
@media (max-width: 430px) {
    /* Product container column layout to avoid squishing */
    .cart_page .pro {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 15px;
    }
    
    .cart_page .pro img {
        width: 100%;
        max-width: 250px;
        height: auto;
        margin: 0 auto;
    }

    .cart_page .pro .text {
        width: 100%;
        padding: 0 10px;
        box-sizing: border-box;
    }

    /* Fix fixed-width inputs causing horizontal overflow */
    .cart_page .myInput {
        width: 100% !important;
        max-width: 100%;
        margin: 10px 0 !important;
        box-sizing: border-box;
    }

    /* Align checkboxes properly on mobile */
    .cart_page .mycheck {
        margin: 10px 5px !important;
    }

    /* Fix invoice box and table overflow */
    .cart_page .col-lg-4 .box {
        padding: 15px;
        margin-top: 20px;
        width: 100%;
        box-sizing: border-box;
    }

    .cart_page table {
        width: 100%;
        table-layout: auto;
    }

    .cart_page table td {
        font-size: 14px;
        padding: 8px 5px !important;
        word-break: break-word;
    }

    /* Fix coupon input and buttons inside table */
    .cart_page table input[type="text"] {
        width: 100% !important;
        box-sizing: border-box;
        margin-bottom: 10px;
    }

    .cart_page .add-to-cart {
        width: 100%;
        display: block;
        box-sizing: border-box;
        text-align: center;
    }

    /* Intro section text scaling */
    .intro_pages h1 { font-size: 24px; }
    .intro_pages p { font-size: 14px; }
}
</style>
    <?php $KSDAJSA = 0; ?>
    <?php $KSDAJSADSD = 0; ?>
    <!-- intro to pages -->
    <section class="intro_pages">
        <div class="container">

            <div class="links mt-5">
                <div class="container">
                    <h1>سله المشتريات</h1>
                    <p>تعرف علي جميع منتجاتنا و اسعارها </p>
                    <ul>
                        <li> <a href="{{url('/')}}">الصفحة الرئيسية</a> </li>
                        >>
                        <li> <a href="">السله</a> </li>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <style>
        .cart_page .col-lg-4 {
            position: sticky;
            top: 100px;
            height: fit-content;
            align-self: flex-start;
        }
        .product_in_cart_container {
            margin-bottom: 20px;
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 8px;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }
        .cart_page {
            overflow: visible; /* Needed for sticky to work */
        }
    </style>

    @if($carts->count() >= 1)
        <section class="cart_page">
            <div class="container">
                <div class="row">

                    <div class="col-lg-8">
                        <?php    $total = 0; ?>
                        <?php    $cost = 0; ?>
                        <?php    $totalcon = 0;
                        ?>
                        <?php    $hfjdsfd = 0; ?>

                        <?php    $totalmin = 0;
                        ?>
                        <h3>منتجات في السله </h3>
                        @foreach ($carts as $cart)
                            @foreach ($posts as $post)
                                @if ($cart->post_id == $post->post_id)
                                                <div class="product_in_cart_container">

                                                    <ul>
                                                        <li>

                                                            <div class="pro">
                                                                <?php                $fhkd[1] = 1 ?>
                                                                <?php                $dhsd = 1;?>


                                                                <?php
                                                $vlau = $post->cost;
                                                $vlaule = $post->cost;
                                                $fhkd[$dhsd] = $post->cost;
                                                $fhkd_id[$dhsd] = $post->post_id;
                                                $dhsd++;
                                    ?>
                                                                <img src="{{url('imgs/posts', $post->img)}}" alt="">
                                                                <div class="text">
                                                                    <h4>{{ $post->name }}</h4>
                                                                    <span dir="ltr">{{number_format($fhkd[1] / session('currencie_cost'), 2, '.', '')}} {{ session('currencie_name') }}</span>


                                                                    <?php                $total = $total + $fhkd[1] ?>

                                                                    <form class="Login_form" action="{{route('cart.destroy', $cart->cart_id)}}"
                                                                        method="post">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button class="add-to-cart"> احذف من السله </button>
                                                                    </form>
                                                                    <br></br>

                                                                    @if($hfjdsfd == 1)
                                                                                                            <label>ASK</label>
                                                                                                            <select onchange="showCustomer(this.value)" class="form-select"
                                                                                                                aria-label="Default select example" id="mySelect">
                                                                                                                <?php                    $dhsd = 1;
                                                                                            $post_co = 1;
                                                                                            $avelpost = 0;
                                                                        ?>
                                                                                                                <option value="">اختر</option>

                                                                                                                @foreach ($post_cons as $post_con)
                                                                                                                    @if($post_con->post_id == $post->post_id)
                                                                                                                                                            <?php
                                                                                                                                                $vlau = $post_con->cost;
                                                                                                                                                $vlaule = $post_con->cost;
                                                                                                                                                $fhkd[$dhsd] = $post_con->cost;
                                                                                                                                                $fhkd_id[$dhsd] = $post_con->post_con_id;
                                                                                                                                                $post_co = $post_con->post_con_id;
                                                                                                                                                $dhsd++;
                                                                                                                                                $avelpost = 1;
                                                                                                                        ?>
                                                                                                                                                            <option value="{{$post_con->post_con_id}}">{{$post_con->name}}</option>


                                                                                                                    @endif
                                                                                                                @endforeach
                                                                                                            </select>
                                                                                                            <br>

                                                                                                            @if($post_co & $avelpost = 1)
                                                                                                                <div class="product_in_cart_container">
                                                                                                                    <ul>
                                                                                                                        <li>
                                                                                                                            <div class="pro">
                                                                                                                                <div class="text">
                                                                                                                                    <div class="">
                                                                                                                                        <form class="Login_form" id="form"
                                                                                                                                            action="{{route('addcartcon', $post->post_id)}}"
                                                                                                                                            method="post">

                                                                                                                                            @csrf
                                                                                                                                            <select class="form-select"
                                                                                                                                                aria-label="Default select example" name="cost"
                                                                                                                                                id="mynewSelect">
                                                                                                                                                <div id="txtHint">
                                                                                                                                                </div>
                                                                                                                                            </select>
                                                                                                                                            <div id="newtxtHint"></div>






                                                                                                                                            <div id="div_id_ajaw">

                                                                                                                                                <label>كود الاختيار</label>
                                                                                                                                                <input type="text" class="nav-link inp"
                                                                                                                                                    value="{{$fhkd_id[1]}}" id="selectle"
                                                                                                                                                    name="select" readonly style="width:60px;">

                                                                                                                                                @foreach($post_con_ins as $post_con_in)
                                                                                                                                                    @if($post_co == $post_con_in->post_con_id)

                                                                                                                                                        @if($post_con_in->input == 'checkbox')
                                                                                                                                                            <input class="form-check-input mycheck"
                                                                                                                                                                type="checkbox" name="yes" value="yes" required>
                                                                                                                                                            <label for="yes">{{ $post_con_in->placeholder  }}
                                                                                                                                                            </label><br>

                                                                                                                                                        @elseif($post_con_in->input != 'checkbox' && $post_con_in->input != 'select')
                                                                                                                                                            <label>{{ $post_con_in->placeholder  }} <span
                                                                                                                                                                    style="color:red">*!?</span> </label><br>
                                                                                                                                                            <input class="nav-link inp myInput"
                                                                                                                                                                type="{{ $post_con_in->input }}"
                                                                                                                                                                name="text{{ $post_con_in->post_con_in_id}}"
                                                                                                                                                                placeholder="{{$post_con_in->placeholder}}"
                                                                                                                                                                required>

                                                                                                                                                        @endif
                                                                                                                                                    @endif
                                                                                                                                                @endforeach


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
                                                                                                                    <span id="myParagraph" dir="ltr">{{number_format($fhkd[1] / session('currencie_cost'), 2, '.', '')}} {{ session('currencie_name') }}</span>
                                                                                                                </div>
                                                                                                            </ul>

                                                                                                            <?php                    $conid = $post->post_id; ?>

                                                                                                            <button type="button" class="add-to-cart" onclick="checkInput()">ارسال </button>


                                                                    @endif

                                                                </div>
                                                            </div>
                                                        </li>


                                                    </ul>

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

                                                </script>
                                @endif
                            @endforeach


                    </div>

                    <div class="col-lg-4">
                        <div class="box">
                            <h3> الفاتوره </h3>

                            <table>
                                <tr>
                                    <td>عدد المنتجات</td>
                                    <td> {{$carts->count()}}</td>
                                </tr>

                                <tr>
                                    <td>كوبون خصم</td>
                                    <td>

                                        <form action="{{route('updatedcoupon')}}" method="post">
                                            @csrf
                                            <?php    $new = 0; ?>
                                            @foreach($coupons as $coupon)

                                                @if($coupon->code == $user_id->coupon)
                                                    <?php            $timstart = date("Y-m-d"); ?>
                                                    @if($timstart <= $coupon->end & $timstart >= $coupon->add & $coupon->instok == 1)
                                                                            <?php                $new = 1;
                                                        $cost = $coupon->cost;
                                                        $had = $coupon->had;
                                                                    ?>
                                                    @endif
                                                @endif
                                            @endforeach
                                            @if($new == 1)
                                                <p>تم التفعيل</p>
                                            @else
                                                <input type="text" name="coupon" placeholder="coupon">
                                                <button type="submit" class="add-to-cart"> تفعيل</button>
                                            @endif

                                        </form>
                                    </td>
                                </tr>

                                <tr>
                                    <td>المجموع</td>
                                    <?php 
                        $l_total = number_format($fhkd[1] / session('currencie_cost'), 2, '.', '');
                        ?>
                                    <td> <span dir="ltr">{{$l_total}} {{ session('currencie_name')}}</span>
                                    </td>
                                </tr>
                                @if($new == 1)
                                    <?php        $l_had = number_format($had / session('currencie_cost'), 2, '.', ''); ?>
                                    @if($l_had <= $l_total)
                                                    @if($plan)
                                                        @if($plan->discount >= 1 & $plan->Quantity <= $l_total)
                                                            <?php                    $cost = $cost + $plan->discount; ?>
                                                        @endif
                                                    @endif
                                                    <tr>
                                                        <td> توفير</td>
                                                        <td> <?php            $avg = 100 / $cost;
                                        $avgtot = $l_total / $avg ?> <span dir="ltr">{{ number_format($avgtot, 2, '.', '') }} {{ session('currencie_name')}}</span>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td> السعر بعد الخصم </td>
                                                        <td> <?php            $aftertot = $l_total - $avgtot; ?> <span dir="ltr">{{ number_format($aftertot, 2, '.', '') }} {{ session('currencie_name')}}</span>
                                                        </td>
                                                    </tr>
                                    @else
                                        <td> اقل مجموع للاستفادة من الخصم </td>
                                        <td> <span dir="ltr">{{ $l_had }} {{ session('currencie_name')}}</span> </td>

                                    @endif
                                @endif


                            </table>


                            @if($KSDAJSA == 1 & $KSDAJSADSD == 1)
                                <a class="add-to-cart" onclick="myFunction()"> اكمل الطلب </a>
                            @else
                                <a class="add-to-cart" href="{{ route('addorder', $cost) }}"> اكمل الطلب </a>
                            @endif
                            <script>
                                function myFunction() {
                                    alert("اكمل البيانات");
                                }
                            </script>
                        </div>
                    </div>
                </div>
        </section>
    @else
        <div class="user_packeges">

            <div class="alert alert-danger" role="alert">
                لا يوجد منتجات في السلة
            </div>
        </div>
    @endif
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