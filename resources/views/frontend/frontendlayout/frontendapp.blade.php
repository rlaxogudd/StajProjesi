<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Rlaxogud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{URL::asset('frontend/frontend-css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{URL::asset('frontend/frontend-css/bootstrap-icons.css')}}" rel="stylesheet">
    <link href="{{URL::asset('frontend/frontend-css/templatemo-topic-listing.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-straight/css/uicons-regular-straight.css">

    @yield('frontend-css')

</head>

<body id="top">
<main>
    @include('frontend.frontendlayout.frontendnavbar')

    @yield('content')

    @yield('fronted.frontendlayout.frontendwelcome')

</main>

    @include('frontend.frontendlayout.frontendfooter')


<!-- JAVASCRIPT FILES -->

<script src="{{URL::asset('frontend/frontend-js/jquery.min.js')}}"></script>
<script src="{{URL::asset('frontend/frontend-js/bootstrap.bundle.min.js')}}"></script>
<script src="{{URL::asset('frontend/frontend-js/jquery.sticky.js')}}"></script>
<script src="{{URL::asset('frontend/frontend-js/click-scroll.js')}}"></script>
<script src="{{URL::asset('frontend/frontend-js/custom.js')}}"></script>
@yield('frontend-js')

</body>
</html>
