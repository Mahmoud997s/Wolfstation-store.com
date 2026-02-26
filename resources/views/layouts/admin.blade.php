<!DOCTYPE html>
<html lang="en" dir="rtl">
@if (session('login') != 1)
    <script>
        window.location.href = '/login';
    </script>
@endif

<head>
    <!-- تحديد الترميز قبل أي نص عربي لضمان ظهور الحروف بشكل صحيح -->
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- تم حذف تكرار title هنا لأن وجود أكثر من وسم title يسبب سلوك غير متوقع في المتصفحات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/css/bootstrap.min.css">
    <link href="{{ url('admincss/css/dataTable.css') }}?v={{ time() }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ url('admincss/css/main.css') }}?v={{ time() }}">

    <link rel="stylesheet" href="{{ url('admincss/css/admin-tokens.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ url('admincss/css/admin-components.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ url('admincss/css/admin-phase-x.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('head')
    <!-- SYNC_CHECK_BLADE_2026_02_25_01 -->
</head>

<body class="admin-dashboard" style="overflow-x: hidden;">
    @include('admin.shared.header')
    
    <div class="content w-100" id="content" style="padding: 20px 30px !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; float: none !important;">

        <h1 class="h3 mb-3 font-weight-normal">@yield('title')</h1>
        <hr style="padding:1px;margin:0;width:100%; border-color: rgba(170, 131, 24, 0.3);">
        @yield('app')
    </div>

    <!-- JQuery First -->
    <script src="{{ url('admincss/ajax/jquery.min.js') }}?v={{ time() }}"></script>
    <script src="{{ url('admincss/js/bootstrap.bundle.min.js') }}?v={{ time() }}"></script>
    
    <!-- Shared Helpers (Swal/AJAX Setup) -->
    <script src="{{ url('js/shared/swal.js') }}?v={{ time() }}"></script>

    <!-- Vendor & Core Scripts -->
    <script src="{{ url('admincss/assets/js/main.js') }}?v={{ time() }}"></script>
    <script src="{{ url('admincss/js/all.min.js') }}?v={{ time() }}"></script>
    <script src="{{ url('admincss/js/datatables-simple-demo.js') }}?v={{ time() }}"></script>

    @yield('scripts')
</body>

</html>
