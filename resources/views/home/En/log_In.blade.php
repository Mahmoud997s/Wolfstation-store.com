@extends('home.En.head')
@section('content')




<!-- intro to pages -->
<section class="intro_pages">
    <div class="container">

        <div class="links_1 mt-5">
            <img src="{{url('homecss/img/catt_1.webp')}}" alt="">
            <div class="">
                <h1>الحساب</h1>
                <ul>
                    <li> <a href="./index.html">الصفحة الرئيسية</a> </li>
                    >>
                    <li> <a href="{{ route('users.create') }}">انشاء حساب</a> </li>
                </ul>
            </div>
        </div>

    </div>
</section>

<section class="Login forma" id="Login_in_login">
<div class="contaoner">
    <div class="images">
        <img class="open_e"  src="{{url('homecss/img/wolf.gif')}}" alt="">
        <img class="close_e"  src="{{url('homecss/img/blog-image-5.jpg')}}" alt="">
    </div>
    
    <div class="switch">
        <button id="log_btn_in_login " onclick="forma_switch_in_login_remove()" class="log_btn  active log">تسجيل دخول</button>
        <button id="reg_btn_in_login" onclick="forma_switch_in_login()" class="log_btn reg"> انشاء حساب </button>
    </div>

    <form class="Login_form" action="{{route('logingo_user')}}" method="post" >

        @csrf
        <label for="">الايميل</label>
        <input type="email" name="email" placeholder="" onfocus="change_login_img_2()">
        <label for="">كلمه السر</label>
        <input type="password" name="pass" placeholder="" onfocus="change_login_img()"> 

        <button class="add-to-cart">تسجيل</button>    
    </form>

    <form  class="regist"  action="{{route('users.store')}}" method="post">
        @csrf
        <label for="">الاسم</label>
        <input type="text" name="name"  placeholder="" onfocus="change_login_img_2()">
        
        <label for="">الايميل</label>
        <input type="email"  name="email" placeholder="" onfocus="change_login_img_2()">
        
        <label for="">رقم الهاتف</label>
        <input type="number"  name="phone" placeholder="" onfocus="change_login_img_2()">
        
        <label for="">كلمه السر</label>
        <input type="password"  name="pass" placeholder="" onfocus="change_login_img()">
    
        <button class="add-to-cart">تسجيل</button>
    </form>



</div>
</section>
<div id="popup">
    <button class="btn btn-dark" id="out" style="color:white!important;  background-color: rgb(245, 107, 107);border:none">            <i class="fa-solid fa-x"></i>
    </button>

            <span id="popupMessage" ></span>

        </div>
        <script>
    $(document).ready(function () {
        // Bind the submit event to the login form
        $('#loginFor').on('submit', function (e) {
            e.preventDefault();

            // Clear previous popup message
            $('#popup').hide();
            $('#popupMessage').text('');

            // Get form data
            var email = $('#emaill').val();
            var pass = $('#passs').val();

            // Get CSRF token from the page
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // Send AJAX request to login
            $.ajax({
                url: '{{ route("logingo_user") }}', // Make sure the route is correct
                method: 'POST',
                data: {
                    _token: csrfToken,  // Pass the CSRF token
                    email: email,
                    pass: pass,
                },
                success: function (response) {
                    if (response.success) {
                        // If login is successful, redirect to home or another page
                        window.location.href = '/'; // Adjust this URL to where you want to redirect
                    } else {
                        // If login fails, show the error message in the popup
                        $('#popupMessage').text(response.message);
                        $('#popup').show();
                    }
                },
                error: function (xhr, status, error) {
                    // Handle error if AJAX request fails
                    $('#popupMessage').text('An error occurred. Please try again.');
                    $('#popup').show();
                }
            });
        });

        $('#out').on('click', function (e) {
            e.preventDefault();

// Clear previous popup message
$('#popup').hide();
        })

    });
</script>

@endsection