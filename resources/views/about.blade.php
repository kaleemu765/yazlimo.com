@extends('main')
@section('meta_title', 'About Us | Yaz Limousine Transportation Nashville')
@section('meta_description',
    'Learn more about Yaz Limousine Transportation. We are Nashville premiere limo and
    chauffeur
    service provider, dedicated to luxury, safety, and professional excellence.')
@section('content')

    <!--Page Header Start-->
    <section class="page-header">
        <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/about-us.jpg);">
        </div>
        <div class="container">
            <div class="page-header__inner">
                <h3>About Us</h3>
                <div class="thm-breadcrumb__inner">
                    <ul class="thm-breadcrumb list-unstyled">
                        <li><a href="/">Home</a></li>
                        <li><span class="fas fa-angle-right"></span></li>
                        <li>About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!--Page Header End-->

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
                            <h3 class="section-title__title title-animation">Our Expertise Is Found in <span>Luxurious
                                    Transportation Options</span>
                            </h3>
                        </div>
                        <p class="about-one__text">Yaz Limousine provides high-end chauffeur and limousine services that are
                            intended to provide luxury, style, and dependability. Our expertise lies in crafting outstanding
                            travel experiences for business clients, special occasions, and individual travel. Every ride is
                            smooth, fashionable, and stress-free because to our dedication to perfection.</p>
                        <div class="about-one__point-box">
                            <ul class="about-one__point">
                                <li>
                                    <div class="about-one__point-icon">
                                        <span class="icon-luxury-fleet"></span>
                                    </div>
                                    <div class="about-one__point-content">
                                        <h4>Options for a Luxurious Fleet</h4>
                                        <p>For comfort and style, pick from high-end cars..</p>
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
                                        <p>100% Contentment Promise</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="fas fa-check"></span>
                                    </div>
                                    <div class="text">
                                        <p>Arriving on Time</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="d-flex gap-1">
                            <div class="about-one__btn-and-author-box">
                                <div class="about-one__btn-box">
                                    <a href="tel:{{ env('CALL') }}" class="thm-btn">Call Now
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

    <!--Counter One Start-->
    <section class="counter-one">
        <div class="counter-one__bg-shape float-bob-x"
            style="background-image: url(assets/images/shapes/counter-one-bg-shape.png);"></div>
        <div class="container">
            <div class="counter-one__inner">
                <ul class="counter-one__count-list list-unstyled">
                    <li class="wow fadeInLeft" data-wow-delay="100ms">
                        <div class="counter-one__icon">
                            <span class="icon-ontime-travel"></span>
                        </div>
                        <div class="counter-one__count">
                            <h3 class="odometer" data-count="99">0</h3>
                            <span>%</span>
                        </div>
                        <p class="counter-one__text">Arrival On Time</p>
                    </li>

                    <li class="wow fadeInLeft" data-wow-delay="300ms">
                        <div class="counter-one__icon">
                            <span class="icon-user-avatar"></span>
                        </div>
                        <div class="counter-one__count">
                            <h3 class="odometer" data-count="100">0</h3>
                            <span>+</span>
                        </div>
                        <p class="counter-one__text">Client Satisfaction</p>
                    </li>

                    <li class="wow fadeInRight" data-wow-delay="600ms">
                        <div class="counter-one__icon">
                            <span class="icon-luxury-vehicle"></span>
                        </div>
                        <div class="counter-one__count">
                            <h3 class="odometer" data-count="30">0</h3>
                            <span>+</span>
                        </div>
                        <p class="counter-one__text">High-end Automobiles</p>
                    </li>

                    <li class="wow fadeInRight" data-wow-delay="900ms">
                        <div class="counter-one__icon">
                            <span class="icon-years-of-trusted"></span>
                        </div>
                        <div class="counter-one__count">
                            <h3 class="odometer" data-count="5">0</h3>
                            <span>+</span>
                        </div>
                        <p class="counter-one__text">Years of Reliable Service</p>
                    </li>
                </ul>

            </div>
        </div>
    </section>
    <!--Counter One End-->

    <!--About Three Start -->
    <section class="about-three">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 order-2 order-lg-1">
                    <div class="about-three__right wow fadeInRight" data-wow-delay="300ms">
                        <div class="section-title text-left sec-title-animation animation-style2">
                            <div class="section-title__tagline-box">
                                <span class="section-title__tagline-border"></span>
                                <div class="section-title__shape-1">
                                    <i class="fas fa-plane"></i>
                                </div>
                                <h6 class="section-title__tagline">WHY CHOOSE US</h6>
                                <span class="section-title__tagline-border"></span>
                                <div class="section-title__shape-2">
                                    <i class="fas fa-plane"></i>
                                </div>
                            </div>
                            <h3 class="section-title__title title-animation">Your Reliable Partner in <span>Luxurious
                                    Travel</span>
                            </h3>
                        </div>
                        <p class="about-three__text">Selecting Yaz Limousine entails selecting quality. To make every trip
                            seamless, fashionable, and stress-free, we combine high-end cars, skilled drivers, and
                            outstanding service.</p>
                        <div class="about-three__points-box">
                            <ul class="about-three__points list-unstyled">
                                <li>
                                    <div class="icon">
                                        <span class="icon-luxury-vehicle"></span>
                                    </div>
                                    <div class="content">
                                        <h4>Reasonably Priced Luxury</h4>
                                        <p>Take advantage of premium transportation at affordable prices without sacrificing
                                            quality.
                                        </p>
                                    </div>
                                </li>
                                <li>
                                    <div class="icon">
                                        <span class="icon-ontime-travel"></span>
                                    </div>
                                    <div class="content">
                                        <h4>Client Contentment</h4>
                                        <p>To make sure every ride surpasses your expectations, we go above and beyond.</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <ul class="about-three__points-two list-unstyled">
                            <li>
                                <div class="icon">
                                    <span class="icon-check"></span>
                                </div>
                                <p>Expert drivers for a classy and secure experience.</p>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-check"></span>
                                </div>
                                <p>Simple reservations with round-the-clock assistance</p>
                            </li>
                            <li>
                                <div class="icon">
                                    <span class="icon-check"></span>
                                </div>
                                <p>A luxurious fleet customized to meet your demands</p>
                            </li>
                        </ul>
                        <div class="d-flex gap-1">
                            <div class="about-one__btn-and-author-box">
                                <div class="about-one__btn-box">
                                    <a href="{{ route('contact') }}" class="thm-btn">Contact Us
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
                <div class="col-xl-6 order-1 order-lg-2">
                    <div class="about-three__left wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                        <div class="about-three__img-box">
                            <div class="about-three__img">
                                <img src="{{ asset('assets/images/about/why-choose-us-1.jpg') }}" alt="">
                            </div>
                            <div class="about-three__img-2">
                                <img src="{{ asset('assets/images/about/why-choose-us-2.jpg') }}" alt="">
                            </div>
                            <div class="about-three__shape-2 float-bob-y">
                                <img src="{{ asset('assets/images/shapes/about-three-shape-2.png') }}" alt="">
                            </div>
                            <div class="about-three__experience-box">
                                <div class="about-three__count-box">
                                    <h3 class="odometer" data-count="5">00</h3>
                                    <span>+</span>
                                </div>
                                <p class="about-three__experience-text">Years of Experiences</p>
                            </div>
                            <div class="about-three__shape-1 float-bob-x"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--About Three End -->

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
                        <h2>Known for Being Among the Leading <span>High-End Transport Companies!</span></h2>
                        <p>When it comes to high-end limo and chauffeur services, Yaz Limousine is the industry leader.
                            Experience unprecedented levels of comfort, elegance, and dependability.</p>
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
