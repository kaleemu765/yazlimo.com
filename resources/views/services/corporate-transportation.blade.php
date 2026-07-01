@extends('main')
@section('content')

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/services/corporate/corporate-banner.jpg)">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3>Corporate Transportation</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="{{ route('services') }}">Our Services</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Corporate Transportation</li>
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
                        <img src="{{ asset('assets/images/services/corporate/corporate-tranport.jpg') }}" alt="">
                    </div>
                    <h3 class="service-details__title-1">Corporate Transportation</h3>
                    <p class="service-details__text-1">Experience seamless, sophisticated, and punctual travel designed
                        exclusively for business professionals. At Yaz Limousine, we understand the importance of making
                        the right impression whether you're heading to a corporate meeting, airport transfer, or hosting
                        VIP clients. Our service is built to deliver comfort, privacy, and reliability for every
                        executive journey.</p>

                    <p class="service-details__text-2">Our corporate transportation solutions are crafted for busy
                        professionals who value time, efficiency, and luxury. With premium vehicles and trained
                        chauffeurs, we ensure every ride reflects the highest standard of professionalism.</p>
                    <ul class="service-details__points-list list-unstyled">
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>We prioritize punctuality to keep your schedule running smoothly—every time.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Our drivers are trained, discreet, and committed to delivering a first‑class experience.
                            </p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Choose from a selection of high‑end vehicles suited for executive travel.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Simple, fast, and efficient booking designed for business needs.</p>
                        </li>
                    </ul>
                    <div class="service-details__img-box">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/corporate/2.jpg') }}" alt="">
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
                                        <img src="{{ asset('assets/images/services/corporate/3.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-customer-loyalty"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Safety & Reliability</h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">Every ride is secure,
                                            comfortable, and delivered with complete peace of mind.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="faq-page__single">
                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                            <div class="accrodion wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Do you offer recurring corporate bookings?<i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, we provide scheduled, recurring bookings for daily, weekly, or monthly
                                            corporate travel needs.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion active wow fadeInRight" data-wow-delay="100ms"
                                data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can I book transportation for my clients or employees? <i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Absolutely! You can reserve rides on behalf of staff, executives, or VIP
                                            guests.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Do you provide airport pickups for business travelers? <i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, we offer reliable airport transfer services with real‑time flight
                                            monitoring.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>What type of vehicles are available for corporate rides? <i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We offer a range of vehicles to suit your corporate needs, including luxury
                                            sedans, SUVs, and minivans.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>How far in advance do I need to book? <i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>You can book anytime advance reservations are recommended, but last‑minute
                                            requests are also accommodated when available.</p>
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