<footer class="site-footer section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-12 mb-4 pb-2">
                <a class="navbar-brand mb-2" href="index.html">
                    <i class="fi fi-rs-flower-tulip"></i> <span>Rlaxogud</span>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-6">
                <h6 class="site-footer-title mb-3">{{ __('messages.resources') }}</h6>
                <ul class="site-footer-links">
                    <li class="site-footer-link-item"><a href="#" class="site-footer-link">{{ __('messages.about') }}</a></li>
                    <li class="site-footer-link-item"><a href="#" class="site-footer-link">{{ __('messages.blogs') }}</a></li>
                    <li class="site-footer-link-item"><a href="#" class="site-footer-link">{{ __('messages.experience') }}</a></li>
                    <li class="site-footer-link-item"><a href="#" class="site-footer-link">{{ __('messages.contact') }}</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-4 col-6 mb-4 mb-lg-0">
                <h6 class="site-footer-title mb-3">{{ __('messages.info') }}</h6>
                <p class="text-white d-flex mb-1">
                    <a href="tel: 305-240-9671" class="site-footer-link"> +90 551 123 45 67 </a>
                </p>
                <p class="text-white d-flex">
                    <a href="mailto:info@company.com" class="site-footer-link"> rlaxogud@company.com </a>
                </p>
            </div>

            <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">
                <div class="dropdown">
                    <!-- DROP DOWN BUTONU -->
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                            aria-expanded="false">

                        <!-- Aktif olarak seçilen dilin adını çeviri dosyasından alıyoruz -->
                        {{ __('messages.' . app()->getLocale()) }}

                    </button>

                    <!-- DİL SEÇENEKLERİ LİSTESİ -->
                    <ul class="dropdown-menu">
                        <!-- app.php'deki desteklenen dillerde döngü yapıyoruz -->
                        @foreach(Config::get('app.supported_locales') as $locale)
                            <li>
                                <a class="dropdown-item @if(app()->isLocale($locale)) active @endif"
                                   href="{{ route('lang.change', $locale) }}">

                                    <!-- Dil adını çeviri dosyasından alıyoruz (messages.tr -> Türkçe) -->
                                    {{ __('messages.' . $locale) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
