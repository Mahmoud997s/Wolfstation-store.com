@extends('home.En.head')
@section('content')

<div class="app" id="App">





    <div class=" sidebar_prfile" id="">
        <div class="user">
            <img src="{{url('homecss/img/user.webp')}}" alt="">
            <h6>mohamed</h6>
        </div>


        <ul>
            <li> <a href="./profile.html"> الطلبات </a> <i class="fa-solid fa-truck"></i>  </li>
            <li> <a href="./profile.html"> العربه </a> <i class="fa-solid fa-cart-shopping"></i>  </li>
            <li> <a href="./profile.html"> المفضله </a> <i class="fa-regular fa-heart"></i>  </li>
            <li> <a href="./profile.html"> تعديل الحساب </a> <i class="fa-solid fa-gear"></i>  </li>
            <li> <a href="./profile.html"> تسجيل خروج </a> <i class="fa-solid fa-right-to-bracket"></i>  </li>
        </ul>






    </div>



<div class="user_packeges">

<div class="row">

<div class="col-lg-3 col-md-6">
    <div class="box">
        <img src="./img/product_1.webp" alt="">
        <h3> عميل مميز جدا جدا </h3>
        <p>
            لوريم إيبسوم هو نص عشوائي يُستخدم في صناعة التصاميم والطباعة بديلًا عن النصوص العربية القابلة للقراءة. يتميز
            لوريم
        </p>
        <button class="add-to-cart"> ترقيه </button>
    </div>
</div>

<div class="col-lg-3 col-md-6">
    <div class="box">
        <img src="./img/product_1.webp" alt="">
        <h3> عميل مميز جدا جدا </h3>
        <p>
            لوريم إيبسوم هو نص عشوائي يُستخدم في صناعة التصاميم والطباعة بديلًا عن النصوص العربية القابلة للقراءة. يتميز
            لوريم
        </p>
        <button class="add-to-cart"> ترقيه </button>
    </div>
</div>

<div class="col-lg-3 col-md-6">
    <div class="box">
        <img src="./img/product_1.webp" alt="">
        <h3> عميل مميز جدا جدا </h3>
        <p>
            لوريم إيبسوم هو نص عشوائي يُستخدم في صناعة التصاميم والطباعة بديلًا عن النصوص العربية القابلة للقراءة. يتميز
            لوريم
        </p>
        <button class="add-to-cart"> ترقيه </button>
    </div>
</div>

<div class="col-lg-3 col-md-6">
    <div class="box">
        <img src="./img/product_1.webp" alt="">
        <h3> عميل مميز جدا جدا </h3>
        <p> 
            لوريم إيبسوم هو نص عشوائي يُستخدم في صناعة التصاميم والطباعة بديلًا عن النصوص العربية القابلة للقراءة. يتميز لوريم
        </p>
        <button class="add-to-cart"> ترقيه </button>
    </div>
</div>





</div>
</div>















</div>


<section class="cart_page">
    <div class="container">
        <div class="row">
         
            <div class="col-lg-8">
                <?php $total=0; ?>              
                <h3>منتجات في السله </h3>  
                @foreach ($carts as $cart)
                @foreach ($post_cons as $post_con)
                @if ($cart->post_con_id == $post_con->post_con_id)
                <div class="product_in_cart_container">
         
                    <ul>
                        <li>
                            
                            <div class="pro">
                                @foreach ($all_posts as $post)
                                @if ($post_con->post_id == $post->post_id)

                                <img src="{{url('imgs/posts',$post->img)}}" alt="">
                                @endif
                                @endforeach
                                <div class="text">
                                    <h4>{{ $post_con->name }}</h4>
                                    <p>{{ $post_con->text }}</p>
                                    <span> {{ $post_con->le}}</span>
                                    <?php $total=$total+$post_con->le; ?>
                                    <form class="Login_form" action="{{route('cart.destroy',$cart->cart_id)}}" method="post" > 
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
</section>

<div id="popup">
    <button class="btn btn-dark" id="out" style="color:white!important;  background-color: rgb(245, 107, 107);border:none">            <i class="fa-solid fa-x"></i>
    </button>

            <span id="popupMessage" ></span>

        </div>
@endsection