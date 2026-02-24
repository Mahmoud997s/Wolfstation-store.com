@extends('home.Ar.head')
@section('content')
<section class="intro_pages">
    <div class="container">

        <div class="links_1 mt-5">
            <img src="{{url('homecss/img/catt_1.webp')}}" alt="">
            <div class="">
                <h1>مقاله</h1>
                <ul>
                    <li> <a href="./index.html">الصفحة الرئيسية</a> </li>
                    >>
                    <li> <a href="./blog.html">المدونه</a> </li>
                </ul>
            </div>
        </div>

    </div>
</section>



<div class="Single_blog">
<div class="container">

    <div class="row">
        @foreach($blogseos as $blogseo)
        <div class="col-lg-8 right_side">


<li><img src="{{url('imgs/blogseos/',$blogseo->img)}}" alt=""></li>
          
            <h3>{{ $blogseo->title }}</h3>
            
            <h4>{{ $blogseo->name }}</h4>
            <p>
{{ $blogseo->text }}
            </p>
            @endforeach


  

            <div class="comments">
<h3 class="mb-3">اضف تعليق</h3>
<div class="form">
    <?php $tayeb='blog' ?>
    <form class="Login_form commen" action="{{route('coments_add',['post_id'=>$blogseo->blogseo_id,'tayeb'=>$tayeb])}}" method="post" enctype="multipart/form-data" >
        @csrf

        <div class="input-group flex-nowrap" >
            <input type="text" name="text" class="form-control"  placeholder="Comment" aria-label="Comment" aria-describedby="addon-wrapping">
          </div>
     
        <select class="form-select" aria-label="Default select example" name="rate" >
            
            <option selected style="color:black">RATE</option>
            <option value="1" style="color:black">1</option>
            <option value="2"style="color:black">2</option>
            <option value="3" style="color:black">3</option>
            <option value="4" style="color:black">4</option>
            <option value="5" style="color:black">5</option>
          </select>
        
            <div class="input-group mb-3" >
                <input class="filesa" type="file" class="form-control" id="inputGroupFile02" name="img">
                <label class="input-group-text" for="inputGroupFile02"> اضافه صوره الي التقييم </label>
              </div>

        <button class="add-to-cart">تسجيل</button>    
    </form>
</div>
<h3 class="mb-3">التعليقات</h3>

@foreach($coments as $coment)
@if($coment->tayeb=='blog')

@if($coment->post_id==$blogseo->blogseo_id)

                <ul>
                    <?php if($user_id->img!=null){?>
                    <li><img style="height:50px;width:50px;border-radius:50%;" src="{{url('imgs/users/',$user_id->img)}}" /></li>
                        
                            <?php
                        }else {?>
                       <li><img style="width:100px;border-radius:50%;" src="{{url('homecss/img/user.webp')}}" /></li> 
                            <?php
                        }
                            ?>  
                    
                    <li>
                        <span>{{$user_id->updated_at}}</span>
                        <h4> {{ $user_id->name}}</h4>

                        <ul class="stars">
                            @for($i=1 ; $i<=$coment->rate ;$i++)
                            <li><i class="fa-solid fa-star"></i></li>
                            @endfor
                        </ul>
                        <p>{{ $coment->text}}</p>
                    </li>
                </ul>
                @endif
                @endif

@endforeach

            

            </div>

        </div>

    <div class="col-lg-4 left_side">
        <h3> مقالات اخري </h3>               
        
       @foreach($allblogseos as $allblogseo)
        <ul>
            <li><img src="{{url('imgs/blogseos/',$allblogseo->img)}}" alt=""></li>
            <li>
                <h5> {{  $allblogseo->name}}</h5>
                <span>{{ $allblogseo->updated_at }}</span>
            </li>
        </ul>

 @endforeach
    </div>

    </div>
</div>    
</div>

<div id="popup">
    <button class="btn btn-dark" id="out" style="color:white!important;  background-color: rgb(245, 107, 107);border:none">            <i class="fa-solid fa-x"></i>
    </button>

            <span id="popupMessage" ></span>

        </div>
   
@endsection