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
    <style>
        /* DEBUG (INLINE - NO CACHE) */
        body { outline: 10px solid green !important; }
    </style>
    <!-- DEBUG_LAYOUTS_ADMIN_LOADED -->
    @yield('head')
    <!-- SYNC_CHECK_BLADE_2026_02_25_01 -->
</head>

<body class="admin-dashboard" style="overflow-x: hidden;">
    @include('admin.shared.header')
    
    <div class="dash-container" id="content">
        @hasSection('title')
            <div class="admin-legacy-header px-4 pt-3">
                <h1 class="h3 font-weight-normal text-gold">@yield('title')</h1>
                <hr style="border-color: rgba(170, 131, 24, 0.2); margin-top: 10px;">
            </div>
        @endif
        
        @yield('app')
    </div>

    <!-- Portal for Overlay Cards and Floating UI Components -->
    <div id="ui-portal"></div>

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
