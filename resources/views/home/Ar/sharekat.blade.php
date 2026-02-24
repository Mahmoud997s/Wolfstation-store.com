@extends('home.Ar.head')
@section('content')
<section class="intro_pages">
    <div class="container">

        <div class="links_1 mt-5">
            <img src="{{url('homecss/img/catt_1.webp')}}" alt="">
            <div class="">
                <h1>شركات تعاونا معها</h1>
                <ul>
                    <li> <a href="./index.html">الصفحة الرئيسية</a> </li>
                    >>
                    <li> <a href="./sharekat.html">شركات تعاونا معها</a> </li>
                </ul>
            </div>
        </div>

    </div>
</section>



<!-- blog -->
<section class="S1_blog Single_blog">
<div class="container">
<div class="row">
    
    <div class="col-lg-3">
        <div class="box">
            <img src="{{url('homecss/img/catt_1.webp')}}" alt="">
        <h3><a href="./singel_blog.html"> اسم الشركه </a> </h3>
            <p>
                شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها 
            </p>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="box">
            <img src="{{ url('homecss/img/catt_1.webp') }}" alt="">
            <h3><a href="./singel_blog.html"> اسم الشركه </a> </h3>
            <p>
                شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها
            </p>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="box">
            <img src="{{ url('homecss/img/catt_1.webp') }}" alt="">
            <h3><a href="./singel_blog.html"> اسم الشركه </a> </h3>
            <p>
                شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها
            </p>
        </div>
    </div>

    <div class="col-lg-3">
        <div class="box">
            <img src="{{ url('homecss/img/catt_1.webp') }}" alt="">
            <h3><a href="./singel_blog.html"> اسم الشركه </a> </h3>
            <p>
                شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها شركات تعاونا معها
            </p>
        </div>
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