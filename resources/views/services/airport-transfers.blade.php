@extends('main')
@section('content')

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url('assets/images/services/airport/airport-banner.jpg');">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3>Airport Transfers</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="{{ route('services') }}">Our Services</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Airport Transfers</li>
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
                        <img src="{{ asset('assets/images/services/airport/airport-transport.jpg') }}" alt="">
                    </div>
                    <h3 class="service-details__title-1">Airport Transfers</h3>
                    <p class="service-details__text-1">Travel to and from the airport with complete peace of mind. At
                        Yaz Luxury, we provide smooth, reliable, and punctual airport transfer services designed to
                        eliminate travel stress. Whether you're arriving or departing, our chauffeurs ensure you enjoy a
                        comfortable, timely, and luxurious ride every time.</p>

                    <p class="service-details__text-2">We monitor flight schedules, manage pickup times, and handle your
                        luggage with care, giving you a seamless airport experience from start to finish.</p>
                    <ul class="service-details__points-list list-unstyled">
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>We track your flight to ensure perfect timing even in case of delays.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Travel in style with premium sedans, SUVs, and executive vehicles.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Experienced drivers provide safe, comfortable, and stress-free travel.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>We take care of timing, luggage, and navigation so you can relax.</p>
                        </li>
                    </ul>
                    <div class="service-details__img-box">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/airport/3.jpeg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-new-product"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Safety & Reliability
                                            </h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">Every ride is secure,
                                            comfortable, and delivered with complete peace of mind.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/airport/3.png') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-customer-loyalty"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Fast & On-Time Service
                                            </h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">We guarantee timely arrivals
                                            for all your travel needs.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="faq-page__single">
                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                            <div class="accrodion wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Do you monitor flight delays?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, we track your flight in real time and adjust pickup times accordingly.
                                        </p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion active wow fadeInRight" data-wow-delay="100ms"
                                data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Where will the chauffeur meet me at the airport? <i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Our chauffeur will meet you at the arrivals area with a name sign for easy
                                            identification.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can I book an airport transfer for someone else? <i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>AbsAbsolutely you can reserve a ride for clients, family, or guests.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>How much time before my flight should I book the pickup?<i
                                            class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We recommend booking at least 24 hours in advance for best availability.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>What vehicles are available for airport transfers? <i
                                            class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Choose from luxury sedans, SUVs, or executive vehicles depending on your
                                            needs.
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