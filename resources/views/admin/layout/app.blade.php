<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>AdminLTE 3 | Dashboard</title>

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="{{URL::asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}} ">
    <link rel="stylesheet" href="{{URL::asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}} ">
    <link rel="stylesheet" href="{{URL::asset('plugins/jqvmap/jqvmap.min.css')}} ">
    <link rel="stylesheet" href="{{URL:: asset('dist/css/adminlte.min.css')}}">
    <link rel="stylesheet" href="{{URL::asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
    <link rel="stylesheet" href="{{URL::asset('plugins/daterangepicker/daterangepicker.css')}}">
    <link rel="stylesheet" href="{{URL::asset('plugins/summernote/summernote-bs4.min.css')}}">
    <link rel="stylesheet" href="{{URL::asset('plugins/fontawesome-free/frontend-css/all.min.frontend-css')}} ">
    <link rel="stylesheet" href="{{URL::asset('plugins/button.css')}}">

    @yield('css')

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <div class="preloader flex-column justify-content-center align-items-center">
        <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
    </div>

    @include('admin.layout.navbar') <!--navbar.blade.php dosyasını import ettik-->

    <!-- Main Sidebar Container -->

    @include('admin.layout.sidebar') <!--sidebar.blade.php dosyasını import ettim -->


    @yield('content') <!--değişken olarak adlandırdık -->


    @include('admin.layout.footer')  <!--footer.blade.php dosyasını import ettik -->

    <aside class="control-sidebar control-sidebar-dark">
    </aside>
</div>

<script src="{{URL::asset('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{URL::asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<script src="{{URL::asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{URL::asset('plugins/chart.js/Chart.min.js')}}"></script>
<script src="{{URL::asset('plugins/sparklines/sparkline.js')}}"></script>
<script src="{{URL::asset('plugins/jqvmap/jquery.vmap.min.js')}}"></script>
<script src="{{URL::asset('plugins/jqvmap/maps/jquery.vmap.usa.js')}}"></script>
<script src="{{URL::asset('plugins/jquery-knob/jquery.knob.min.js')}}"></script>
<script src="{{URL::asset('plugins/moment/moment.min.js')}}"></script>
<script src="{{URL::asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
<script src="{{URL::asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<script src="{{URL::asset('plugins/summernote/summernote-bs4.min.js')}}"></script>
<script src="{{URL::asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<script src="{{URL::asset('dist/js/adminlte.js')}}"></script>

@yield('js')
</body>
</html>
