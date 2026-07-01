@extends('main')
@section('meta_title', 'Our Luxury Fleet | Nashville Limo & Black Car Collection')
@section('meta_description',
    'View our elite fleet of luxury vehicles, including high-end SUVs, stretch limousines, and
    professional black cars for any occasion in Nashville.')
@section('content')

    <!--Page Header Start-->
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/fleet.jpg);">
        </div>
        <div class="container">
            <div class="page-header__inner">
                <h3>Our Fleet</h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="/">Home</a></li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>Our Fleet</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->

    <!--Fleet Two Start-->
    <section class="services-two">
        <div class="container">
            <div class="row">

                <!--Services Two Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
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
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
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
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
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
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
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
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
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
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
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
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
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
                </div>
                <!--Services Two Single End-->

                <!--Services Two Single Start-->
                <div class="col-xl-4 col-lg-6 col-md-6">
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
                </div>
                <!--Services Two Single End-->
            </div>
        </div>
    </section>
    <!--Fleet Two End-->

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
                        <h2>Known as One of the Top Provider <span>Premium Chauffeur Services!</span></h2>
                        <p>Yaz Limousine defines quality in luxury limousine and chauffeur services. Enjoy comfort,
                            style, and reliable service like never before always.</p>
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
