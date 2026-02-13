@extends('frontend.frontendlayout.frontendapp')
@section('content')

    <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12 mx-auto"><h1 class="text-white text-center">{{ __('messages.hero_title') }}</h1> <h6
                        class="text-center">{{ __('messages.hero_subtitle') }}</h6>
                </div>
            </div>
        </div>
    </section>

    <section class="featured-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-12 mb-4 mb-lg-0">
                    <div class="custom-block bg-white shadow-lg">
                        <div class="d-flex">
                            <div><h5 class="mb-2">{{ __('messages.web_design_title') }}</h5>
                                <p class="mb-0">{{ __('messages.web_design_desc') }}</p>
                            </div>
                            <span class="badge bg-design rounded-pill ms-auto">14</span>
                        </div>
                        <img src="{{asset('frontend/images/topics/undraw_Remote_design_team_re_urdx.png')}}"
                             class="custom-block-image img-fluid" alt="">
                    </div>
                </div>

                <div class="col-lg-6 col-12">
                    <div class="custom-block custom-block-overlay">
                        <div class="d-flex flex-column h-100"><img
                                src="{{asset('frontend/images/businesswoman-using-tablet-analysis.jpg')}}"
                                class="custom-block-image img-fluid" alt="">
                            <div class="custom-block-overlay-text d-flex">
                                <div><h5 class="text-white mb-2">{{ __('messages.finance_title') }}</h5>
                                    <p class="text-white">{{ __('messages.finance_desc') }}</p>
                                </div>
                                <span class="badge bg-finance rounded-pill ms-auto">25</span>
                            </div>
                            <div class="section-overlay"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="timeline-section section-padding" id="section_2">
        <div class="section-overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-12 text-center"><h2 class="text-white mb-4">{{ __('messages.my_blogs') }}</h2></div>
                <div class="col-lg-10 col-12 mx-auto">
                    <div class="timeline-container">
                        <ul class="vertical-scrollable-timeline" id="vertical-scrollable-timeline">
                            <div class="list-progress">
                                <div class="inner"></div>
                            </div> @foreach($blogs as $blog)
                                <li><a href="{{ route('frontend.blog.detail', $blog->id) }}"><h4
                                            class="text-white mb-3">{{ $blog->title }}</h4></a>
                                    <p class="text-white">{{ \Illuminate\Support\Str::limit(strip_tags($blog->content),
                                       150) }}</p>
                                    <div class="icon-holder"><img src="{{ asset($blog->coverpic) }}"
                                                                  alt="{{ $blog->title }}" class="timeline-image"
                                                                  style="width: 60px; height: 60px; border-radius: 50%;
                                                                   object-fit: cover; border: 2px solid #fff;
                                                                   box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="faq-section section-padding" id="section_3">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-12"><h2 class="mb-4">{{ __('messages.my_experiences') }}</h2></div>
                <div class="clearfix"></div>
                <div class="col-lg-5 col-12"><img src="{{asset('frontend/images/experience.png')}}" class="img-fluid"
                                                  alt="FAQs"></div>
                <div class="col-lg-6 col-12 m-auto">
                    <div class="accordion" id="accordionExample"> @foreach($experience as $key=>$exp)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading{{$key}}">
                                    <button class="accordion-button" {{ $key != 0 ? 'collapsed' : '' }} type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse{{$key}}"
                                            aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                                            aria-controls="collapse{{$key}}"> {{ $exp->caption}} </button>
                                </h2>
                                <div id="collapse{{ $key }}"
                                     class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                                     aria-labelledby="heading{{ $key }}" data-bs-parent="#accordionExample">
                                    <div class="accordion-body"> {!! nl2br(e($exp->topic)) !!} </div>
                                </div>
                            </div>
                        @endforeach </div>
                </div>
            </div>
        </div>
    </section>
    <section class="contact-section section-padding section-bg" id="section_4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-12 text-center"><h2 class="mb-5">{{ __('messages.get_in_touch') }}</h2></div>
                <div class="col-lg-5 col-12 mb-4 mb-lg-0">
                    <iframe class="google-map"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2608.718059960659!2d35.30481367
                            48783!3d37.028700354787304!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15288fc8018
                            d7b2d%3A0x95e693ff4a6bc7c2!2sSeytim%20-%20Seyhan%20Belediyesi%20Teknoloji%20ve%20%C4%B0
                            novasyon%20Merkezi!5e1!3m2!1str!2str!4v1755365584343!5m2!1str!2str"
                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg- mb-md-0 ms-auto"><h4 class="mb-3">{{ __('messages.adana_office') }}</h4>
                    <p>{{ __('messages.office_address') }}</p>
                    <hr>
                    <p class="d-flex align-items-center mb-1"><span class="me-2">{{ __('messages.phone') }}</span> <a
                            href="tel: 305-240-9671" class="site-footer-link"> +90 551 123 45 67 </a></p>
                    <p class="d-flex align-items-center"><span class="me-2">{{ __('messages.email') }}</span>
                        <a href="rlaxogud@gmail.com" class="site-footer-link">rlaxogud@company.com </a>
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
