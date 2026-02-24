@extends('home.En.head')
@php
    $user_login=session('user_login');
    if($user_login == 0){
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
<?php $KSDAJSA=0; ?>
<?php $KSDAJSADSD=0; ?>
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

@if($carts->count() >=1)
<section class="cart_page">
    <div class="container">
        <div class="row">
         
            <div class="col-lg-8">
                <?php $total=0; ?>    
                <?php $cost=0; ?>    
                <?php $totalcon =0;
                ?>          

                <?php $totalmin =0;
                ?>          
                <h3>منتجات في السله </h3>  
                @foreach ($carts as $cart)
                @foreach ($post_cons as $post_con)
                @if ($cart->post_con_id == $post_con->post_con_id)
                <div class="product_in_cart_container">
         
                    <ul>
                        <li>
                            
                            <div class="pro">
                                <?php $fhkd[1]=1 ?>
                                    <?php $dhsd = 1;?>


                                @foreach ($posts as $post)
                                @if ($post_con->post_id == $post->post_id)
   <?php
     $vlau=$post_con->cost; 
    $vlaule=$post_con->cost;
    $fhkd[$dhsd]=$post_con->cost;
    $fhkd_id[$dhsd]=$post_con->post_con_id;
    $dhsd++;
    ?>
                                <img src="{{url('imgs/posts',$post->img)}}" alt="">
                                @endif
                                @endforeach
                                <div class="text">
                                    <h4>{{ $post_con->name }}</h4>
                                    <p>{{ $post_con->text }}</p>
                                    <span>{{number_format($fhkd[1]/ session('currencie_cost'), 2, '.', '')}} {{ session('currencie_name')}}</span>
                                                                  

                                    <?php $total=$total+$fhkd[1] ?> 
                                    
                                    <form class="Login_form" action="{{route('cart.destroy',$cart->cart_id)}}" method="post" > 
                                        @csrf
                                        @method('DELETE')
                                    <button class="add-to-cart"> احذف من السله </button>
                                    </form>
                                    <?php $gerty=0; ?>
                                    <br></br>
                                                                         @foreach($post_con_ins as $post_con_in)

                                    @foreach ($cartcons as $cartcon)
                                    @if($cart->cart_id == $cartcon->cart_id)
                                    <?php $gerty=1;
                                    ?>
                                        @if($cart->post_con_id == $post_con_in->post_con_id )
                                <p>{{$post_con_in->placeholder}} : {{$cartcon->text}}</p>
                                    @endif
                                    @endif
                                    @endforeach 
                                                                        @endforeach 

                                    @if($gerty == 0)
                                    <?php $KSDAJSA=1; ?>
                                    <?php $KSDAJSADSD=0; ?>

                                    <form class="Login_form" action="{{route('addcartcon',$cart->cart_id)}}" method="post" > 
                                        @csrf
                                        @foreach($post_con_ins as $post_con_in)
                                        @if($post_con->post_con_id == $post_con_in->post_con_id )
                                        <?php $KSDAJSADSD=1; ?>

                                  @if($post_con_in->input == 'checkbox')

<input class=" mycheck" type="checkbox" id="yes" name="yes" value="yes" required   role="switch"  style="width: 50px;margin:15px;height:15px;">
<label for="yes" >{{ $post_con_in->placeholder  }}  </label><br>
@else
<input class="nav-link inp myInput" type="{{ $post_con_in->input }}" name="text{{ $post_con_in->post_con_in_id}}"  placeholder="{{ $post_con_in->placeholder  }}" style="width: 200px;margin:15px"> 
                                    <label style="color: aliceblue">{{ $post_con_in->placeholder  }} </label><br>
    @endif
                                    @endif
                                    @endforeach
                                    <br></br> <button type="button" onclick="checkInput()" class="add-to-cart">ارسال</button>

                                    </form>              
                                    @endif


                                </div>
                            </div>
                        </li>
                
                        
                    </ul>
                
                </div>
                @endif
                @endforeach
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

                            <form action="{{route('updatedcoupon')}}" method="post" >
                                @csrf
                                <?php $new=0; ?>
                            @foreach($coupons as $coupon)

                            @if($coupon->code == $user_id->coupon)
                            <?php $timstart=date("Y-m-d"); ?> 
                            @if($timstart<=$coupon->end&$timstart>=$coupon->add&$coupon->instok==1)
                            <?php $new=1; 
                            $cost=$coupon->cost;
                            $had=$coupon->had;
                            ?>
                            @endif
                            @endif
                            @endforeach
                            @if($new==1)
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
                $l_total=number_format($total/ session('currencie_cost'), 2, '.', '');
                ?>
                <td> {{$l_total}} {{ session('currencie_name')}} 
            </td>
            </tr>
            @if($new==1)
           <?php  $l_had=number_format($had/ session('currencie_cost'), 2, '.', ''); ?>
            @if($l_had<=$l_total)
@if($plan)
            @if($plan->discount>=1&$plan->Quantity<=$l_total)
            <?php $cost=$cost+$plan->discount; ?>
            @endif
            @endif
            <tr>
                <td> توفير</td>
                <td> <?php $avg=100/$cost; $avgtot=$l_total/$avg ?> {{ number_format($avgtot, 2, '.', '') }}  {{ session('currencie_name')}} 
            </td>
            </tr>
            <tr>
                <td> السعر بعد الخصم </td>
                <td> <?php $aftertot=$l_total- $avgtot; ?> {{ number_format($aftertot, 2, '.', '') }}  {{ session('currencie_name')}} 
            </td>
            </tr>
            @else
            <td> اقل مجموع للاستفادة من الخصم </td>
            <td> {{ $l_had }} {{ session('currencie_name')}} </td>

            @endif
@endif

                 
            </table>


            @if($KSDAJSA==1&$KSDAJSADSD==1)
            <a class="add-to-cart" onclick="myFunction()"> اكمل الطلب </a>
           @else
            <a class="add-to-cart" href="{{ route('addorder',$cost) }}"> اكمل الطلب </a>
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
    <button  id="out" style="color:white!important;  background-color: rgb(245, 107, 107);border:none">            <i class="fa-solid fa-x"></i>
    </button>

            <span id="popupMessage" ></span>

        </div>

 
@endsection
