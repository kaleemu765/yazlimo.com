@extends('main')
@section('content')

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/about-us.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3>Wine Tours</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="{{ route('services') }}">Our Services</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Wine Tours</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Service Details Start-->
<section class="service-details">
    <div class="container">
        <div class="row">
            <x-service-sidebar />
            <div class="col-xl-8 col-lg-7">
                <div class="service-details__left">
                    <div class="service-details__img">
                        <img src="{{ asset('assets/images/services/wine/wine.jpg') }}" alt="">
                    </div>
                    <h3 class="service-details__title-1">Wine Tours</h3>
                    <p class="service-details__text-1">Savor the journey as much as the destination with Yaz Luxury’s
                        Wine Tours. Enjoy a refined, worry‑free day of tastings and vineyard views while your
                        professional chauffeur handles the driving and timing. Whether it’s a romantic getaway, friends’
                        day out, or a curated group experience, we deliver a smooth, elegant tour tailored to your pace
                        and preferences.</p>

                    <p class="service-details__text-2">From curated itineraries to chilled onboard water and photo‑ready
                        vehicles, we focus on the details so you can focus on the experience.</p>
                    <ul class="service-details__points-list list-unstyled">
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>We tailor routes and timing to your preferred wineries and tasting experiences.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Ride in style with premium sedans, SUVs, or sprinters for groups.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Relax and enjoy tastings your professional chauffeur handles the rest.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Add viewpoints, lunch stops, or extra tastings at your pace.</p>
                        </li>
                    </ul>
                    <div class="service-details__img-box">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/wine/2.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-new-product"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Fast & On-Time Service
                                            </h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">We guarantee timely arrivals
                                            for all your travel needs.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/wine/3.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-customer-loyalty"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Professional Chauffeurs
                                            </h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">Highly trained drivers ensure
                                            safety, punctuality, and a premium experience.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="faq-page__single">
                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                            <div class="accrodion wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can you recommend wineries and plan the route?<i
                                            class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes. Share your preferences (styles, scenery, duration), and we’ll propose a
                                            custom itinerary.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion active wow fadeInRight" data-wow-delay="100ms"
                                data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>How long is a typical wine tour?<i class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Most tours run 4–8 hours, but we can adjust to your schedule.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can we bring our own snacks or buy bottles during the tour?<i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Absolutely. You can bring light snacks, and we provide safe storage for
                                            purchased bottles during the trip.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Do you offer group wine tours?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes. We accommodate couples, small groups, and larger parties with SUVs and
                                            sprinters.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>What’s included in the service? <i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Private chauffeur, luxury vehicle, chilled water, route coordination, and
                                            flexible timing. (Tasting fees and winery reservations are usually
                                            separate.)</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Service Details End-->

@endsection