@extends('main')
@section('content')

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/about-us.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3>City Tours</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="{{ route('services') }}">Our Services</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>City Tours</li>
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
                        <img src="{{ asset('assets/images/services/city/city-tours.jpg') }}" alt="">
                    </div>
                    <h3 class="service-details__title-1">City Tours</h3>
                    <p class="service-details__text-1">Discover the city in comfort and style with Yaz Luxury’s City
                        Tours. Whether you're exploring iconic landmarks, hidden gems, or planning a relaxing day out,
                        our chauffeured tours offer a personalized and stress‑free way to enjoy the city.</p>

                    <p class="service-details__text-2">Sit back in a luxury vehicle as your chauffeur takes you through
                        scenic routes, popular attractions, and custom-selected stops tailored to your interests.
                        Perfect for visitors, families, couples, and corporate guests seeking a refined tour experience.
                    </p>
                    <ul class="service-details__points-list list-unstyled">
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Choose your preferred attractions or let us suggest the best highlights.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>From sedans to SUVs and sprinters, travel in comfort and style.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Knowledgeable, courteous drivers ensure a smooth and enjoyable tour experience.</p>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-right-arrow"></span>
                            </div>
                            <p>Spend as much time as you want at each attraction your schedule, your pace.</p>
                        </li>
                    </ul>
                    <div class="service-details__img-box">
                        <div class="row">
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/city/2.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-new-product"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">24/7 Support
                                            </h3>
                                        </div>
                                        <p class="service-details__img-box-content-text">Round-the-clock assistance for
                                            bookings and inquiries anytime.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="service-details__img-box-single">
                                    <div class="service-details__img-box-img">
                                        <img src="{{ asset('assets/images/services/city/3.jpg') }}" alt="">
                                    </div>
                                    <div class="service-details__img-box-content">
                                        <div class="service-details__img-box-content-icon-and-title">
                                            <div class="service-details__img-box-content-icon">
                                                <span class="icon-customer-loyalty"></span>
                                            </div>
                                            <h3 class="service-details__img-box-content-title">Safety & Reliability
                                            </h3>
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
                                    <h4>Can I customize my tour itinerary?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes! You can create your own list of attractions, or we can design a route
                                            based on your interests and preferred duration.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion active wow fadeInRight" data-wow-delay="100ms"
                                data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>How long does a city tour usually last?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Most tours are 3–6 hours, but you can extend the time as needed.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Do you offer tours for groups?<i class="fa-solid fa-angle-right"></i></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Absolutely we have vehicles for couples, families, and larger groups.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Can we add photo stops or food breaks?<i class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Yes, feel free to add photo locations, viewpoints, cafés, or restaurant
                                            stops.</p>
                                    </div><!-- /.inner -->
                                </div>
                            </div>
                            <div class="accrodion wow fadeInLeft" data-wow-delay="400ms" data-wow-duration="1500ms">
                                <div class="accrodion-title">
                                    <h4>Will the chauffeur guide us at the attractions?<i
                                            class="fa-solid fa-angle-right"></i>
                                    </h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p>Chauffeurs provide general insights and suggestions but do not act as walking
                                            tour guides.</p>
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