@extends('main')
@section('content')

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/about-us.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3>Night Out</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="{{ route('services') }}">Our Services</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Night Out</li>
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
                        <img src="{{ asset('assets/images/services/night-out/night-out.jpg') }}" alt="">
                    </div>
                    <h3 class="service-details__title-1">Night Out</h3>
                    <p class="service-details__text-1">Turn your evening into an experience with Yaz Luxury’s Night Out
                        Service. Whether it’s a romantic dinner, concert, birthday celebration, club hopping, or a VIP
                        event, enjoy a seamless night with a professional chauffeur, luxury vehicle, and zero parking or
                        driving stress.</p>

                    <p class="service-details__text-2">Arrive in style, travel safely, and focus on making memories
                        we’ll handle the rest.</p>
                    <ul class="service-details__points-list list-unstyled">
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Your driver stays on standby, ready when you are between stops.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Choose premium sedans, SUVs, or stretch limos for the perfect entrance.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Skip parking, traffic, and rideshare waits enjoy the night on your terms.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Plan your itinerary or let us coordinate a smooth, timed route.</p>
                        </li>
                    </ul>
                    <div class="service-details__img-box">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/night-out/2.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-new-product"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Professional Chauffeurs
                                            </h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">Experienced chauffeurs who know
                                            Nashville’s nightlife scene.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/night-out/3.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-customer-loyalty"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Luxury Fleet
                                            </h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">Premium sedans, SUVs, and
                                            stretch limos for every group size.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="faq-page__single">
                        <div class="accrodion-grp" data-grp-name="faq-one-accrodion">
                            <div class="accrodion wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Is the chauffeur available the entire evening?<i
                                            class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Absolutely. Your chauffeur remains on standby and coordinates pickups when
                                            you’re ready to move.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion active wow fadeInRight" data-wow-delay="100ms"
                                data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Do you allow last‑minute time extensions?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, subject to vehicle availability. Just let your chauffeur know and we’ll
                                            adjust the schedule when possible.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can I book multiple stops for my night out?<i
                                            class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, you can book multiple stops for your night out. Just let your chauffeur
                                            know and we’ll adjust the schedule when possible.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Do you allow last‑minute time extensions?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, subject to vehicle availability. Just let your chauffeur know and we’ll
                                            adjust the schedule when possible.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="400ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can you arrange a surprise pickup or special occasion setup?<i
                                            class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes we can help coordinate surprise arrivals and light in‑vehicle touches
                                            on request.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="500ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4> Is alcohol allowed in the vehicle?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Alcohol policies depend on local regulations and passenger age. All guests
                                            must comply with legal drinking ages and safety policies.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="600ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>How early should I book for weekends?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>We recommend booking at least 3–5 days in advance for peak evenings (Fri–Sat).</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</section>
<!--Service Details End-->

@endsection