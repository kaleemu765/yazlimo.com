@extends('main')
@section('meta_title', 'Yaz Nashville Limo | Elite Luxury Transportation Services Nashville')
@section('meta_description',
    'Experience the finest luxury limo and chauffeur services in Nashville with Yaz Limousine
    Transportation. Specializing in airport transfers, corporate travel, weddings, and special events.')
@section('content')

    <section class="main-slider">
        <div class="swiper-container thm-swiper__slider"
            data-swiper-options='{"slidesPerView": 1, "loop": true,
                "effect": "fade",
                "pagination": {
                "el": "#main-slider-pagination",
                "type": "bullets",
                "clickable": true
                },
                "navigation": {
                "nextEl": "#main-slider__swiper-button-next",
                "prevEl": "#main-slider__swiper-button-prev"
                },
                "autoplay": {
                    "delay": 8000
                } 
            }'>
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="main-slider__pattern-bg"
                        style="background-image: url(assets/images/shapes/main-slider-pattern.png);"></div>
                    <div class="main-slider__bg-box">
                        <div class="main-slider__bg" style="background-image: url(assets/images/backgrounds/1.jpg);"></div>
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="main-slider__content">
                                    <h4 class="main-slider__sub-title">100% SATISFACTION</h4>
                                    <h2 class="main-slider__title">SMART LUXURY <br>
                                        <span>Transportation</span> <br>
                                        <span>Conclusion</span>
                                    </h2>
                                    <p class="main-slider__text">Yaz Limousine offers high-end chauffeur and limo services
                                        that guarantee <br> dependability, comfort, and luxury on every trip.</p>
                                    <div class="d-flex gap-3 align-items-center justify-content-center">
                                        <div class="main-slider__btn-box">
                                            <a href="{{ route('book') }}" class="thm-btn">Book Online
                                                <span><i class="icon-right-arrow"></i></span>
                                            </a>
                                        </div>
                                        <a class="main-slider__btn-box slider-number"
                                            href="tel:{{ env('CALL') }}">{{ env('NUMBER') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="main-slider__pattern-bg"
                        style="background-image: url(assets/images/shapes/main-slider-pattern.png);"></div>
                    <div class="main-slider__bg-box">
                        <div class="main-slider__bg" style="background-image: url(assets/images/backgrounds/2.jpg);"></div>
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="main-slider__content">
                                    <h4 class="main-slider__sub-title">ENJOY THE BEST</h4>
                                    <h2 class="main-slider__title">ELITE LIMO <span> & EXECUTIVE</span></br>TRAVEL</h2>
                                    <p class="main-slider__text">Yaz Limousine provides first-rate transportation that is
                                        customized to meet <br>your needs, from special occasions to airport transfers.</p>
                                    <div class="d-flex gap-3 align-items-center justify-content-center">
                                        <div class="main-slider__btn-box">
                                            <a href="{{ route('book') }}" class="thm-btn">Book Online
                                                <span><i class="icon-right-arrow"></i></span>
                                            </a>
                                        </div>
                                        <a class="main-slider__btn-box slider-number"
                                            href="tel:{{ env('CALL') }}">{{ env('NUMBER') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="main-slider__pattern-bg"
                        style="background-image: url(assets/images/shapes/main-slider-pattern.png);"></div>
                    <div class="main-slider__bg-box">
                        <div class="main-slider__bg" style="background-image: url(assets/images/backgrounds/3.jpg);"></div>
                    </div>
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="main-slider__content">
                                    <h4 class="main-slider__sub-title">YOUR PATH, YOUR STYLE</h4>
                                    <h2 class="main-slider__title">PREMIUM RIDES <span>&<br> CHAUFFEUR </span> SERVICES
                                    </h2>
                                    <p class="main-slider__text">Experience unparalleled elegance and expertise with Yaz.
                                        <br> Every ride in a limousine is an adventure.
                                    </p>
                                    <div class="d-flex gap-3 align-items-center justify-content-center">
                                        <div class="main-slider__btn-box">
                                            <a href="{{ route('book') }}" class="thm-btn">Book Online
                                                <span><i class="icon-right-arrow"></i></span>
                                            </a>
                                        </div>
                                        <a class="main-slider__btn-box slider-number"
                                            href="tel:{{ env('CALL') }}">{{ env('NUMBER') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="swiper-pagination" id="main-slider-pagination"></div>
            <!-- If we need navigation buttons -->

        </div>
    </section>
    <!--Banner One End -->

    <!--Features One Start-->
    <section class="feature-one">
        <div class="container">
            <div class="row">
                <!--Feature One Single Start-->
                <div class="col-xl-3 col-lg-6 col-md-6  wow fadeInLeft animated mb-3" data-wow-delay="100ms"
                    style="visibility: visible; animation-delay: 100ms; animation-name: fadeInLeft;">
                    <div class="feature-one__single">
                        <div class="feature-one__icon">
                            <img src="{{ asset('assets/images/icon/chauffeurs.png') }}" alt="">
                        </div>
                        <div class="feature-one__content">
                            <h3 class="feature-one__title"><a>Professional Chauffeurs</a>
                            </h3>
                            <p class="feature-one__text">Highly trained drivers ensure safety, punctuality, and a premium
                                experience.</p>
                        </div>
                    </div>
                </div>
                <!--Feature One Single End-->
                <!--Feature One Single Start-->
                <div class="col-xl-3 col-lg-6 col-md-6  wow fadeInLeft animated mb-3" data-wow-delay="200ms"
                    style="visibility: visible; animation-delay: 200ms; animation-name: fadeInLeft;">
                    <div class="feature-one__single">
                        <div class="feature-one__icon">
                            <img src="{{ asset('assets/images/icon/safety.png') }}" alt="">
                        </div>
                        <div class="feature-one__content">
                            <h3 class="feature-one__title"><a>Safety & Reliability</a>
                            </h3>
                            <p class="feature-one__text">Every ride is secure, comfortable, and delivered with complete
                                peace of mind.
                            </p>
                        </div>
                    </div>
                </div>
                <!--Feature One Single End-->
                <!--Feature One Single Start-->
                <div class="col-xl-3 col-lg-6 col-md-6  wow fadeInRight animated mb-3" data-wow-delay="500ms"
                    style="visibility: visible; animation-delay: 500ms; animation-name: fadeInRight;">
                    <div class="feature-one__single">
                        <div class="feature-one__icon">
                            <img src="{{ asset('assets/images/icon/fast-service.png') }}" alt="">
                        </div>
                        <div class="feature-one__content">
                            <h3 class="feature-one__title"><a>Fast & On-Time Service</a></h3>
                            <p class="feature-one__text">We promise on-time arrivals for all of your travel requirements.
                            </p>
                        </div>
                    </div>
                </div>
                <!--Feature One Single End-->
                <!--Feature One Single Start-->
                <div class="col-xl-3 col-lg-6 col-md-6  wow fadeInRight animated mb-3" data-wow-delay="700ms"
                    style="visibility: visible; animation-delay: 700ms; animation-name: fadeInRight;">
                    <div class="feature-one__single">
                        <div class="feature-one__icon">
                            <img src="{{ asset('assets/images/icon/247-support.png') }}" alt="">
                        </div>
                        <div class="feature-one__content">
                            <h3 class="feature-one__title"><a>24/7 Assistance
                                </a></h3>
                            <p class="feature-one__text">24-hour support for reservations and questions at any time.
                            </p>
                        </div>
                    </div>
                </div>
                <!--Feature One Single End-->
            </div>
        </div>
    </section>
    <!--Features One End-->

    <!--About One Start-->
    <section class="about-one">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="about-one__left wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="about-one__img-box">
                            <div class="about-one__img">
                                <img src="{{ asset('assets/images/about/about-us.png') }}" alt="">
                            </div>
                            <div class="about-one__review-and-experience-box">
                                <div class="about-one__review-box">
                                    <ul class="list-unstyled about-one__review-list">
                                        <li>
                                            <div class="about-one__review-img">
                                                <img src="{{ asset('assets/images/resources/about-one-review-img-1-1.jpg') }}"
                                                    alt="">
                                            </div>
                                        </li>
                                        <li>
                                            <div class="about-one__review-img">
                                                <img src="{{ asset('assets/images/resources/about-one-review-img-1-2.jpg') }}"
                                                    alt="">
                                            </div>
                                        </li>
                                        <li>
                                            <div class="about-one__review-img">
                                                <img src="{{ asset('assets/images/resources/about-one-review-img-1-3.jpg') }}"
                                                    alt="">
                                            </div>
                                        </li>
                                        <li>
                                            <div class="about-one__review-img">
                                                <img src="{{ asset('assets/images/resources/about-one-review-img-1-4.jpg') }}"
                                                    alt="">
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="about-one__review-star">
                                        <span class="fas fa-star"></span>
                                        <span class="fas fa-star"></span>
                                        <span class="fas fa-star"></span>
                                        <span class="fas fa-star"></span>
                                        <span class="fas fa-star"></span>
                                    </div>
                                    <p class="about-one__review-text">Clients 5.0 (104 Reviews)</p>
                                </div>
                                <div class="about-one__experience-box">
                                    <div class="about-one__experience-count">
                                        <h3 class="odometer" data-count="5">00</h3>
                                        <span>+</span>
                                    </div>
                                    <p class="about-one__experience-count-text">Years Of <br> Experience</p>
                                </div>
                                <div class="about-one__video-link">
                                    <a href="{{ asset('assets/images/vedio/vedio.mp4') }}" class="video-popup">
                                        <div class="about-one__video-icon">
                                            <span class="fa fa-play"></span>
                                            <i class="ripple"></i>
                                        </div>
                                    </a>
                                    <h4 class="about-one__video-title">Watch Video</h4>
                                </div>
                            </div>
                            <div class="about-one__circle-text">
                                <div class="about-one__round-text-box">
                                    <div class="inner">
                                        <div class="about-one__curved-circle rotate-me">
                                            Yaz Limousine welcomes you and offers first-rate travel services.

                                        </div>
                                    </div>
                                    <div class="overlay-icon-box">
                                        <a href="{{ route('about') }}"><i class="icon-plane"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="about-one__shape-1">
                                <img src="{{ asset('assets/images/shapes/about-one-shape-1.png') }}" alt="">
                            </div>
                            <div class="about-one__shape-2">
                                <img src="{{ asset('assets/images/shapes/about-one-shape-2.png') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="about-one__right">
                        <div class="section-title text-left sec-title-animation animation-style2">
                            <div class="section-title__tagline-box">
                                <span class="section-title__tagline-border"></span>
                                <div class="section-title__shape-1">
                                    <i class="fas fa-plane"></i>
                                </div>
                                <h6 class="section-title__tagline">ABOUT US</h6>
                                <span class="section-title__tagline-border"></span>
                                <div class="section-title__shape-2">
                                    <i class="fas fa-plane"></i>
                                </div>
                            </div>
                            <h3 class="section-title__title title-animation">Our Proficiency Stands in
                                <span>Luxurious Transportation Options
                                </span>
                            </h3>
                        </div>
                        <p class="about-one__text">Yaz Limousine provides high-end chauffeur and limousine services that
                            are intended to provide luxury, style, and dependability. Our expertise lies in crafting
                            outstanding travel experiences for business clients, special occasions, and individual
                            travelers. Every ride is smooth, fashionable, and stress-free because to our dedication to
                            perfection. </p>
                        <div class="about-one__point-box">
                            <ul class="about-one__point">
                                <li>
                                    <div class="about-one__point-icon">
                                        <span class="icon-luxury-fleet"></span>
                                    </div>
                                    <div class="about-one__point-content">
                                        <h4>Options for a Luxurious Fleet</h4>
                                        <p>For comfort and style, pick from high-end automobiles.</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="about-one__point-icon">
                                        <span class="icon-support"></span>
                                    </div>
                                    <div class="about-one__point-content">
                                        <h4>24/7 Online Assistance</h4>
                                        <p>Always ready to help with reservations and questions at any time.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="about-one__point-box-two">
                            <ul class="about-one__point-two">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>System of Quality Control</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>Affordable Price</p>
                                    </div>
                                </li>
                            </ul>
                            <ul class="about-one__point-two about-one__point-two--three">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>100% Satisfaction Promise</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>On-Time Arrival</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="d-flex gap-1">
                            <div class="about-one__btn-and-author-box">
                                <div class="about-one__btn-box">
                                    <a href="{{ route('about') }}" class="thm-btn">Read More
                                        <span><i class="icon-right-arrow"></i></span>
                                    </a>
                                </div>
                            </div>
                            <div class="about-one__btn-and-author-box">
                                <div class="about-one__btn-box">
                                    <a href="{{ route('book') }}" class="thm-btn thm-btn--reverse">
                                        Book Online
                                        <span><i class="icon-right-arrow"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--About One End-->

    <!--Services One Start-->
    <section class="services-one">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <div class="section-title__tagline-box">
                    <span class="section-title__tagline-border"></span>
                    <div class="section-title__shape-1">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h6 class="section-title__tagline">Our Services</h6>
                    <span class="section-title__tagline-border"></span>
                    <div class="section-title__shape-2">
                        <i class="fas fa-plane"></i>
                    </div>
                </div>
                <h3 class="section-title__title title-animation">What We <br>
                    <span>Offer</span>
                </h3>
            </div>
            <div class="services-one__carousel owl-theme owl-carousel">
                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/corporate-travel.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span><i class="icon-corporate-travel"></i></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">01</div>
                            <h4 class="services-one__title"><a>Corporate Transportation</a></h4>
                            <p class="services-one__text">We offer an extensive range of executive vehicles. Skilled
                                chauffeurs deliver seamless, on-time transportation for corporate meetings.</p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/hourly.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span><i class="icon-hourly-limo"></i></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">02</div>
                            <h4 class="services-one__title"><a>Hourly Limo</a></h4>
                            <p class="services-one__text">For complete flexibility, we provide hourly limo services. When
                                necessary, take advantage of expert drivers' comfort and convenience..</p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/airport.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-airport-transfer"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">03</div>
                            <h4 class="services-one__title"><a>Airport Transfers</a></h4>
                            <p class="services-one__text">We provide dependable luxury car transportation to the airport.
                                Stress-free travel experiences are ensured by prompt pickups, skilled drivers, and seamless
                                drop-offs.
                            </p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/group.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span><i class="icon-group-transport"></i></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">04</div>
                            <h4 class="services-one__title"><a>Group Transportation</a></h4>
                            <p class="services-one__text">With roomy sprinters, vans, and buses, Yaz Limousine
                                Transportation Corp. guarantees comfortable group transport. Rides that are fashionable,
                                dependable, and safe for everyone to elevate luxury. </p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/wedding.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span><i class="icon-wedding-transport"></i></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">05</div>
                            <h4 class="services-one__title"><a>Wedding Limo</a>
                            </h4>
                            <p class="services-one__text">Yaz Limousine Transportation Corp. uses gorgeous limos to make
                                weddings unique. Couples and guests are certain to arrive in style and on schedule thanks to
                                professional chauffeurs.</p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/wine.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span><i class="icon-wine-tours"></i></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">06</div>
                            <h4 class="services-one__title"><a>Wine Tours</a></h4>
                            <p class="services-one__text">Beautiful limos are used by Yaz Limousine Transportation Corp. to
                                make weddings memorable. Professional chauffeurs guarantee that visitors and couples will
                                arrive in style and on time.
                            </p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/city.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span><i class="icon-city-tour"></i></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">07</div>
                            <h4 class="services-one__title"><a>City Tours</a></h4>
                            <p class="services-one__text">Around the world, Yaz Limousine Transportation Corp. provides
                                guided city excursions.
                                Buses, SUVs, and luxury vehicles offer convenient transportation for tourist excursions.</p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/prom-night.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span><i class="icon-prom-night"></i></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">08</div>
                            <h4 class="services-one__title"><a href="ocean-transport.html">Prom Limo</a></h4>
                            <p class="services-one__text">Yaz Limousine Transportation Corp offers kids chic prom
                                limousines. Throughout the evening, amazing experiences are guaranteed by dependable, safe
                                service.</p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="item">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/night-out.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span><i class="icon-night-out"></i></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">09</div>
                            <h4 class="services-one__title"><a href="emergency-transport.html">Night Out</a></h4>
                            <p class="services-one__text">For nightlife, Yaz Limousine Transportation Corp. provides
                                opulent limos. Expert drivers offer fashionable, secure transportation for events such as
                                concerts and bars.
                            </p>
                            <div class="services-one__btn-box">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->
            </div>
        </div>
    </section>
    <!--Services One End-->

    <!--Fleet Two Start-->
    <section class="services-two">
        <div class="container">
            <div class="section-title text-center sec-title-animation animation-style1">
                <div class="section-title__tagline-box">
                    <span class="section-title__tagline-border"></span>
                    <div class="section-title__shape-1">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h6 class="section-title__tagline">Our Fleet</h6>
                    <span class="section-title__tagline-border"></span>
                    <div class="section-title__shape-2">
                        <i class="fas fa-plane"></i>
                    </div>
                </div>
                <h3 class="section-title__title title-animation">Nashville Finest <br>
                    <span>Limos</span>
                </h3>
            </div>
            <div class="services-two__carousel owl-theme owl-carousel">
                <!--Services Two Single Start-->
                <div class="item">
                    <div class="services-two__single">
                        <div class="services-two__img">
                            <img src="{{ asset('assets/images/fleet/cadialic-xts.jpg') }}" alt="">
                        </div>
                        <div class="services-two__content">
                            <div class="services-two__title mb-3">
                                <h3><a>Cadillac XTS</a></h3>
                            </div>
                            <ul class="services-two__point">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>3 Passengers</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>3 Luggages</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="services-two__btn">
                                <a href="{{ route('book') }}">Book Online <span class="icon-next"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="item">
                    <div class="services-two__single">
                        <div class="services-two__img">
                            <img src="{{ asset('assets/images/fleet/cadiallic-ascalade.jpg') }}" alt="">
                        </div>
                        <div class="services-two__content">
                            <div class="services-two__title mb-3">
                                <h3><a>Cadillac Escalade</a></h3>
                            </div>
                            <ul class="services-two__point">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>6 Passengers</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>6 Luggages</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="services-two__btn">
                                <a href="{{ route('book') }}">Book Online <span class="icon-next"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="item">
                    <div class="services-two__single">
                        <div class="services-two__img">
                            <img src="{{ asset('assets/images/fleet/gmc.jpg') }}" alt="">
                        </div>
                        <div class="services-two__content">
                            <div class="services-two__title mb-3">
                                <h3><a>GMC Yukon Denali</a></h3>
                            </div>
                            <ul class="services-two__point">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>6 Passengers</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>6 Luggages</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="services-two__btn">
                                <a href="{{ route('book') }}">Book Online <span class="icon-next"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="item">
                    <div class="services-two__single">
                        <div class="services-two__img">
                            <img src="{{ asset('assets/images/fleet/chevy-suburban.jpg') }}" alt="">
                        </div>
                        <div class="services-two__content">
                            <div class="services-two__title mb-3">
                                <h3><a>Chevy Suburban</a></h3>
                            </div>
                            <ul class="services-two__point">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>6 Passengers</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>6 Luggages</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="services-two__btn">
                                <a href="{{ route('book') }}">Book Online <span class="icon-next"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="item">
                    <div class="services-two__single">
                        <div class="services-two__img">
                            <img src="{{ asset('assets/images/fleet/sprinter-van.jpg') }}" alt="">
                        </div>
                        <div class="services-two__content">
                            <div class="services-two__title mb-3">
                                <h3><a>Sprinter Van</a></h3>
                            </div>
                            <ul class="services-two__point">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>14 Passengers</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>14 Luggages</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="services-two__btn">
                                <a href="{{ route('book') }}">Book Online <span class="icon-next"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="item">
                    <div class="services-two__single">
                        <div class="services-two__img">
                            <img src="{{ asset('assets/images/fleet/sprinter-ceo.jpg') }}" alt="">
                        </div>
                        <div class="services-two__content">
                            <div class="services-two__title mb-3">
                                <h3><a>Sprinter CEO</a></h3>
                            </div>
                            <ul class="services-two__point">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>9 Passengers</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>6 Luggages</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="services-two__btn">
                                <a href="{{ route('book') }}">Book Online <span class="icon-next"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="item">
                    <div class="services-two__single">
                        <div class="services-two__img">
                            <img src="{{ asset('assets/images/fleet/sprinter-limo.jpg') }}" alt="">
                        </div>
                        <div class="services-two__content">
                            <div class="services-two__title mb-3">
                                <h3><a>Sprinter Limo</a></h3>
                            </div>
                            <ul class="services-two__point">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>12 Passengers</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>0 Luggages</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="services-two__btn">
                                <a href="{{ route('book') }}">Book Online <span class="icon-next"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="item">
                    <div class="services-two__single">
                        <div class="services-two__img">
                            <img src="{{ asset('assets/images/fleet/stretch-limo.jpg') }}" alt="">
                        </div>
                        <div class="services-two__content">
                            <div class="services-two__title mb-3">
                                <h3><a>Stretch Limousine</a></h3>
                            </div>
                            <ul class="services-two__point">
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>10 Passengers</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>3 Luggages</p>
                                    </div>
                                </li>
                            </ul>
                            <div class="services-two__btn">
                                <a href="{{ route('book') }}">Book Online <span class="icon-next"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services Two Single End-->
            </div>
        </div>
    </section>
    <!--Fleet Two End-->

    <!--Testimonial Two Start-->
    <section class="testimonial-two">
        <div class="container">
            <div class="section-title text-left sec-title-animation animation-style1">
                <div class="section-title__tagline-box">
                    <span class="section-title__tagline-border"></span>
                    <div class="section-title__shape-1">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h6 class="section-title__tagline">Client Feedback
                    </h6>
                    <span class="section-title__tagline-border"></span>
                    <div class="section-title__shape-2">
                        <i class="fas fa-plane"></i>
                    </div>
                </div>
                <h3 class="section-title__title title-animation"> Happy
                    Client Feedback <br> <span>About Our Service</span>
                </h3>
            </div>
            <div class="testimonial-two__middle">
                <div class="testimonial-two__carousel owl-carousel owl-theme">
                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__shape-1">
                                    <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                </div>
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">Our flight was delayed 5 times and when we arrived finally
                                    our driver texted to tell us he was in baggage claim. So courteous helpful and
                                    professional, plus a beautiful comfortable vehicle. Wonder service. I wish I can review
                                    10 stars thx YAZ .</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">saed shahin</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->

                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__shape-1">
                                    <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                </div>
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">Great service. Driver very friendly and helped us out with
                                    passengers. Call center very understanding to our changes of time schedules. Made for an
                                    enjoyable function. Recommend them highly. Thank you guys!</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">Brian R</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->

                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__shape-1">
                                    <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                </div>
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">Seamless process from reservation to the car meeting us on
                                    the tarmac right next to our plane, and taking us to our hotel! They were perfect and
                                    the driver was super courteous! This company is top shelf! Definitely will use them
                                    again</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">Michelle Heimes</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->

                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__shape-1">
                                    <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                </div>
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">Great car and drive. Flexible on changing pick time a
                                    couple times. Service is great. Feels pretty expensive to me but maybe that’s the
                                    private black car market. All good!</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">Brian Luoma</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->

                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__shape-1">
                                    <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                </div>
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">Excellent communication beforehand. Driver was early and
                                    texted us. Vehicle was very clean totally up to standards. Driver was extremely friendly
                                    and knowledgeable, great conversatio; offered us cold water and was all around an
                                    excellent trip.!</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">BryantW3</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->

                    <!--Testimonial Two Single Start-->
                    <div class="item">
                        <div class="testimonial-two__single">
                            <div class="testimonial-two__single-inner">
                                <div class="testimonial-two__shape-1">
                                    <img src="assets/images/shapes/testimonial-two-shape-1.png" alt="">
                                </div>
                                <div class="testimonial-two__quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <div class="testimonial-two__ratting">
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                    <span class="fas fa-star"></span>
                                </div>
                                <p class="testimonial-two__text">I will definitely use Nashville Limo for my transportation
                                    needs in Nashville! They were in constant communication. I had to make some changes in
                                    my pick up time and they always answered the phone each time I called. They were early
                                    for my pick up. Beautiful new SUV, very professional and personable driver. I highly
                                    recommend them!</p>
                                <div class="testimonial-two__client-info">
                                    <div class="testimonial-two__client-content">
                                        <h3><a href="testimonials.html">Sharon Vares</a></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--Testimonial Two Single End-->
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial Two End -->

    <section class="cta-one">
        <div class="container">
            <div class="cta-one__inner">
                <div class="cta-one__img">
                    <img src="{{ asset('assets/images/cta/cta.png') }}" alt="">
                </div>
                <div class="cta-one__content">
                    <div class="cta-one__shape-1"
                        style="background-image: url(assets/images/shapes/cta-one-shape-1.png);">
                    </div>
                    <div class="cta-one__shape-bg"
                        style="background-image: url(assets/images/shapes/cta-one-shape-bg.png);"></div>
                    <div class="cta-one__shape-2 float-bob-y">
                        <img src="{{ asset('assets/images/shapes/cta-one-shape-2.png') }}" alt="">
                    </div>
                    <div class="cta-one__shape-3 float-bob-x">
                        <img src="{{ asset('assets/images/shapes/cta-one-shape-3.png') }}" alt="">
                    </div>
                    <div class="cta-content-width">
                        <h2>Acknowledged as One of the Top
                            <span>Exotic Transportation Companies!
                            </span>
                        </h2>
                        <p>YAz Limousine is the industry leader in high-end limo and chauffeur services. Discover
                            unparalleled comfort, elegance, and dependability.</p>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <div class="cta-one__btn-box">
                            <a href="{{ route('book') }}" class="thm-btn">Book Online<span><i
                                        class="icon-right-arrow"></i></span></a>
                        </div>
                        <a class="cta-one__btn-box cta-number" href="tel:{{ env('CALL') }}">{{ env('NUMBER') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
