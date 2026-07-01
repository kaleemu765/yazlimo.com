@extends('main')
@section('meta_title', 'Our Services | Nashville Luxury Limo & Transportation')
@section('meta_description',
    'Explore our range of luxury transport services in Nashville, including corporate travel,
    airport transfers, wedding limos, wine tours, and hourly chauffeur services.')
@section('content')

    <!--Page Header Start-->
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/our-services.jpg);">
        </div>
        <div class="container">
            <div class="page-header__inner">
                <h3>Our Services</h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="/">Home</a></li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>Our Services</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <!-- service-section -->
    <section class="services-one services-page">
        <div class="container">
            <div class="row">
                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/corporate-travel.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-corporate-travel"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">01</div>
                            <h4 class="services-one__title"><a href="{{ route('corporate-transportation') }}">Corporate
                                    Transportation</a></h4>
                            <p class="services-one__text">We provide a wide selection of executive cars. For business
                                meetings, professional chauffeurs guarantee efficient and timely transportation.</p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('corporate-transportation') }}">Read More <span
                                        class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/hourly.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-hourly-limo"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">02</div>
                            <h4 class="services-one__title"><a href="{{ route('hourly-limo') }}">Hourly Limo</a></h4>
                            <p class="services-one__text">For complete flexibility, we provide hourly limo services.
                                Whenever necessary, take advantage of the ease and comfort of having a professional driver.
                            </p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('hourly-limo') }}">Read More <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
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
                            <h4 class="services-one__title"><a href="{{ route('airport-transfers') }}">Airport Transfers</a>
                            </h4>
                            <p class="services-one__text">We provide dependable luxury car transportation to the airport.
                                Stress-free travel experiences are ensured by prompt pickups, skilled drivers, and seamless
                                drop-offs.</p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('airport-transfers') }}">Read More <span
                                        class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/group.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-group-transport"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">04</div>
                            <h4 class="services-one__title"><a href="{{ route('group-transportation') }}">Group
                                    Transportation</a></h4>
                            <p class="services-one__text">With roomy sprinters, vans, and buses, Yaz Limousine
                                Transportation Corp. guarantees comfortable group transport. Rides that are dependable,
                                fashionable, and safe for everyone to elevate luxury. </p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('group-transportation') }}">Read More <span
                                        class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/wedding.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-wedding-transport"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">05</div>
                            <h4 class="services-one__title"><a href="{{ route('wedding-limo') }}">Wedding Limo</a>
                            </h4>
                            <p class="services-one__text">Elegant limos from Yaz Limousine Transportation Corp. make
                                weddings special. Professional drivers make sure that visitors and couples arrive in style
                                and on time.</p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('wedding-limo') }}">Read More <span
                                        class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/wine.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-wine-tours"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">06</div>
                            <h4 class="services-one__title"><a href="{{ route('wine-tours') }}">Wine Tours</a></h4>
                            <p class="services-one__text">Yaz Limousine Transportation Corp. uses luxury cars to conduct
                                wine excursions that are unforgettable. Safety, comfort, and fashionable vineyard
                                experiences are guaranteed with chauffeured rides.

                            </p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('wine-tours') }}">Read More <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/city.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-city-tour"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">07</div>
                            <h4 class="services-one__title"><a href="{{ route('city-tour') }}">City Tours</a></h4>
                            <p class="services-one__text">Around the world, Yaz Limousine Transportation Corp. provides
                                guided city excursions.
                                Buses, SUVs, and luxury vehicles offer convenient transportation for tourist excursions.</p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('city-tour') }}">Read More <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/prom-night.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-prom-night"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">08</div>
                            <h4 class="services-one__title"><a href="{{ route('prom-limo') }}">Prom Limo</a></h4>
                            <p class="services-one__text">Yaz Limousine Transportation Corp. offers kids chic prom
                                limousines. Throughout the evening, amazing experiences are guaranteed by dependable, safe
                                service.</p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('prom-limo') }}">Read More <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->

                <!--Services One Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="services-one__single">
                        <div class="services-one__img-box">
                            <div class="services-one__img">
                                <img src="{{ asset('assets/images/services/night-out.jpg') }}" alt="">
                            </div>
                            <div class="services-one__icon">
                                <span class="icon-night-out"></span>
                            </div>
                        </div>
                        <div class="services-one__content">
                            <div class="services-one__count">09</div>
                            <h4 class="services-one__title"><a href="{{ route('night-out') }}">Night Out</a></h4>
                            <p class="services-one__text">For nightlife, Yaz Limousine Transportation Corp. provides
                                opulent limos. Expert drivers offer chic, safe transportation for events like concerts and
                                bars.</p>
                            <div class="services-one__btn-box d-flex justify-content-center align-items-center gap-3">
                                <a href="{{ route('book') }}">Book Online <span class="icon-right-arrow"></span></a>
                                <a href="{{ route('night-out') }}">Read More <span class="icon-right-arrow"></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Services One Single End-->
            </div>
        </div>
    </section>
    <!-- service-section end -->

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
                        <h2>Recognized as One of The Leading <span>Premium Chauffeur Services!</span></h2>
                        <p>Yaz Limousine defines excellence in luxury limousine and chauffeur services. Discover comfort,
                            sophistication, and dependability like never before.</p>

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
