<!doctype html>
<html lang="ar">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.101.0">
    <link rel="stylesheet" href="{{url('admincss/css/bootstrap.min.css')}}" />
    <script src="{{url('js/bootstrap.js')}}"></script>
<link rel="stylesheet" href="{{url('admincss/css/main.css')}}">
    <link rel="stylesheet" href="{{url('admincss/css/dataTable.css')}}" />

    <title>@yield('title')</title>

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>


    <div onclick="addclas2ss()" class="close_sidebar">
    <i class="fa-solid fa-bars"></i>
    </div>
    
    <!-- Custom styles for this template -->
    <link href="signin.css" rel="stylesheet">
  </head>
  <body style="background-image: url('login.jpeg');background-repeat: no-repeat;
  background-attachment: fixed;
  background-size: 100% 100%;text-center;text-align:right;direction:rtl;">

  <div class="container">
  <div class="row ">
      <div class="col-md-4">
      </div>

  <div class="col-md-4 "></br></br></br>
    @yield('content')
  </div>

     <div class="col-md-4 ">
     </div>
</div>
</div>


<script src="{{url('js/jquery-3.5.1.min.js')}}"></script>
<script src="{{url('./js/owl.carousel.min.js')}}"></script>
<script src="{{url('./js/all.min.js')}}"></script>
<script src="{{url('./js/bootstrap.bundle.min.js')}}"></script>
<script src="{{url('./js/1.JS')}}"></script>
<script src="{{url('./js/demo/chart-area-demo.js')}}"></script>
<script src="{{url('./js/main.js')}}"></script>

  </body>
</html>
