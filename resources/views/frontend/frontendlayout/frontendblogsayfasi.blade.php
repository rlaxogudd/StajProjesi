<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>Topic Detail Page</title>

    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{URL::asset('dist/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{URL::asset('dist/css/bootstrap-icons.css')}}">
    <link rel="stylesheet" href="{{URL::asset('dist/css/templatemo-topic-listing.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body id="top">

<main>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{route('frontendwelcome')}}">
                <i class="bi-back"></i>
                <span>Rlaxogud</span>
            </a>

            <div class="d-lg-none ms-auto me-4">
                <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-lg-5 me-lg-auto">
                    <li class="nav-item">
                        <a class="nav-link click-scroll">About</a>
                    </li>

                    <li class="nav-item" >
                        <a href="{{route('frontendwelcome')}}" class="nav-link click-scroll" >Blogs</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link click-scroll" >Experience</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link click-scroll" >Contact</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <header class="site-header d-flex flex-column justify-content-center align-items-center">
        <div class="container">
            <div class="row justify-content-center align-items-center">

                <div class="col-lg-5 col-12 mb-5">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{route('frontendwelcome')}}">Homepage</a></li>

                            <li class="breadcrumb-item active" aria-current="page">My Blogs</li>
                        </ol>
                    </nav>

                    <h2 class="text-white">{{ $blog->title }}</h2>

                </div>

                <div class="col-lg-5 col-12">
                    <div class="topics-detail-block bg-white shadow-lg">
                        <img src="{{ asset($blog->coverpic) }}" class="topics-detail-block-image img-fluid">
                    </div>
                </div>

            </div>
        </div>
    </header>


    <section class="topics-detail-section section-padding" id="topics-detail">
        <div class="container">
            <div class="row">

                <div class="col-lg-8 col-12 m-auto">
                    <h3 class="mb-4">{{ $blog->title }}</h3>
                    <p>{!! $blog->content !!}</p>
                </div>

            </div>
        </div>
    </section>

</main>

<footer class="site-footer section-padding">
    <div class="container">
        <div class="row">

            <div class="col-lg-3 col-12 mb-4 pb-2">
                <a class="navbar-brand mb-2" href="index.html">
                    <i class="bi-back"></i>
                    <span>Rlaxogud</span>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <h6 class="site-footer-title mb-3">Resources</h6>

                <ul class="site-footer-links">
                    <li class="site-footer-link-item">
                        <a href="#" class="site-footer-link">About</a>
                    </li>

                    <li class="site-footer-link-item">
                        <a href="#" class="site-footer-link">Blogs</a>
                    </li>

                    <li class="site-footer-link-item">
                        <a href="#" class="site-footer-link">Experience</a>
                    </li>

                    <li class="site-footer-link-item">
                        <a href="#" class="site-footer-link">Contact</a>
                    </li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                <h6 class="site-footer-title mb-3">Information</h6>

                <p class="text-white d-flex mb-1">
                    <a href="tel: 305-240-9671" class="site-footer-link">
                        +90 551 123 45 67
                    </a>
                </p>

                <p class="text-white d-flex">
                    <a href="mailto:info@company.com" class="site-footer-link">
                        rlaxogud@company.com
                    </a>
                </p>
            </div>

            <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        English</button>

                    <ul class="dropdown-menu">
                        <li><button class="dropdown-item" type="button">Turkish</button></li>

                        <li><button class="dropdown-item" type="button">Spanish</button></li>

                        <li><button class="dropdown-item" type="button">Korean</button></li>
                    </ul>
                </div>

            </div>

        </div>
    </div>
</footer>

<!-- JAVASCRIPT FILES -->
<script src="{{URL::asset('dist/js/jquery.min.js')}}"></script>
<script src="{{URL::asset('dist/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{URL::asset('dist/js/jquery.sticky.js')}}"></script>
<script src="{{URL::asset('dist/js/custom.js')}}"></script>

</body>
</html>
