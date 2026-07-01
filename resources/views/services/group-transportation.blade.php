@extends('main')
@section('content')

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/services/group-transport/group-banner.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3>Group Transportation</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="{{ route('services') }}">Our Services</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Group Transportation</li>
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
                        <img src="{{ asset('assets/images/services/group-transport/group-transport.jpg') }}" alt="">
                    </div>
                    <h3 class="service-details__title-1">Group Transportation</h3>
                    <p class="service-details__text-1">Travel together in comfort and style with Yaz Luxury’s Group
                        Transportation. Whether it’s a corporate outing, conference shuttle, wedding party, family trip,
                        concert, or special event, we provide coordinated, spacious, and elegant transportation tailored
                        to your group’s size and schedule.</p>

                    <p class="service-details__text-2">From planning routes to on‑site coordination, our team ensures
                        every passenger enjoys a smooth, punctual, and premium experience.</p>
                    <ul class="service-details__points-list list-unstyled">
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Premium SUVs, sprinters, and mini-buses designed for group comfort and luggage.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>We manage multiple pickups, drop-offs, and staged departures with precision.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Experienced, courteous drivers focused on safety, timing, and service.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Perfect for conferences, team events, weddings, tours, and VIP groups.</p>
                        </li>
                    </ul>
                    <div class="service-details__img-box">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/group-transport/2.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-new-product"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Professional Chauffeurs
                                            </h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">Highly trained drivers ensure
                                            safety, punctuality, and a premium experience.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/group-transport/3.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-customer-loyalty"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">24/7 Support</h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">Round-the-clock assistance for
                                            bookings and inquiries anytime.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="faq-page__single">
                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                            <div class="accrodion wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>What group sizes can you accommodate?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We can arrange vehicles for small groups (5–7), mid-size groups (8–14), and
                                            larger groups (15–28+) using luxury SUVs, sprinters, and executive
                                            mini-buses.
                                        </p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion active wow fadeInRight" data-wow-delay="100ms"
                                data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can you handle multiple pickup and drop-off locations?<i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes. We’ll plan a route and schedule to include multiple stops while keeping
                                            everything on time.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Do you offer wedding or event shuttle services?<i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Absolutely. We provide dedicated shuttles for weddings, receptions, corporate
                                            events, and large functions with on-site coordination if needed.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>How far in advance should I book for a group? <i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We recommend booking at least 3–7 days in advance (earlier for peak dates) to
                                            secure the right vehicles and timing.
                                        </p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can we customize the itinerary? <i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes. We’ll tailor the route, timing, and vehicle mix to your event schedule
                                            and preferences.
                                        </p>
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