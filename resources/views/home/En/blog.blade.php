@extends('home.En.head')
@section('content')

<section class="intro_pages_blog" style="background-image:url(homecss/img/s6.jpg)">
    <div class="container">
    <div class="box">
    
        <span>المقالات المقالات المقالات</span>
        <h1> المقالات </h1>
        <p>
                بطاقة تفعيل ويندوز 10 هي منتج أساسي لمستخدمي أنظمة التشغيل ويندوز. تعمل هذه البطاقة على تفعيل نسخة ويندوز 10، مما
                يسمح للمستخدمين بالوصول إلى جميع الميزات والخصائص الكاملة للنظام
                بطاقة تفعيل ويندوز 10 هي منتج أساسي لمستخدمي أنظمة التشغيل ويندوز. تعمل هذه البطاقة على تفعيل نسخة ويندوز 10، مما
                يسمح للمستخدمين بالوصول إلى جميع الميزات والخصائص الكاملة للنظام
        </p>
    
    </div>
    </div>
    </section>
    
    
    
    <!-- blog -->
    <section class="S1_blog Single_blog">
    <div class="container">
    <div class="row">
    <div class="col-lg-12">
    
    <div class="row ">
    @foreach ($blogseos as $blogseo)
        
     <div class="col-lg-4 ">
        <div class="box">
            <img src="{{url('imgs/blogseos/',$blogseo->img)}}" alt="">
            <span>{{$blogseo->updated_at}} </span>
            <h3> <a href="{{route('singleblog',$blogseo->blogseo_id)}}">{{ $blogseo->title }} </a> </h3>
            <p>
                {{ $blogseo->describe }}
            </p>
        </div>
    </div>
    @endforeach

    
    
    
    <button class="add-to-cart">  تحميل المزيد  </button>
    
    
    
    
    </div>        
    
    
    
    </div>
    
        </div>
    
    </div>    
    </section>
    <div id="popup" >
    <button class="btn btn-dark" id="out" style="color:white!important;  background-color: rgb(245, 107, 107);border:none">            <i class="fa-solid fa-x"></i>
    </button>

            <span id="popupMessage" ></span>

        </div>

@endsection