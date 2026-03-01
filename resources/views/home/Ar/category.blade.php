@extends('layouts.home')
@section('content')
@foreach ($cats as $cat)
<?php
$amrwaae=array('%20',' ');
$titel=$cat->url;
$urlcat=str_replace($amrwaae,'-',$titel);
$urlcat=$cat->cat_id.'-'.$urlcat.'.html';
?>
<section class="intro_pages">
    <div class="container">

        <div class="links_1 mt-5">
            <img src="{{url('imgs/cats',$cat->img)}}" alt="">
            <div class="">
                <h1>{{$cat->name}}</h1>
                <ul>
                    <li> <a href="{{url('/')}}">الصفحة الرئيسية</a> </li>
                    >>
                    <li> <a href="{{route('category',$urlcat)}}">{{$cat->name}}</a> </li>
                </ul>
            </div>
        </div>

    </div>
</section>


<section class="products S4_home">
<div class="container">
<div class="row">

@foreach ($all_posts as $all_post)
<?php $urlpost=$all_post->post_id; ?> 

@endforeach
@foreach ($all_babs as $all_bab)
<?php
$amrwaae=array('%20',' ');
$titel=$all_bab->url;
$urlbab=str_replace($amrwaae,'-',$titel);
$urlbab=$all_bab->bab_id.'-'.$urlbab.'.html';
?>
    <div class="col-lg-3">
        <div class=" box item " >
    
            <a href="{{route('group',$urlbab)}}"><img src="{{url('imgs/babs',$all_bab->img)}}" alt=""></a>
    
            <div class="text">
                <h3> <a href="{{route('group',$urlbab)}}">{{$all_bab->name}}</a> </h3>
            </div>
       @if($all_bab->instok!=1)
                    <div class="sold_out">
                      نفذت الكميه
                    </div>
                    @endif
        </div>
    </div>
@endforeach

</div>    

</div>
</div>    
</section>
@endforeach
<div id="popup">
    <button class="btn btn-dark" id="out" style="color:white!important;  background-color: rgb(245, 107, 107);border:none">            <i class="fa-solid fa-x"></i>
    </button>

            <span id="popupMessage" ></span>

        </div>

  
@endsection
