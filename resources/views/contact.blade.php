@extends('main')
@section('meta_title', 'Contact Us | Yaz Nashville Limo & Luxury Transportation')
@section('meta_description', 'Get in touch with Yaz Nashville Limo for premium transportation quotes. Contact us for
luxury chauffeur services, airport rides, and event transportation in Nashville.')
@section('content')

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/contact-us.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3>Contact Us</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="/">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<section class="contact-info">
    <div class="container">
        <div class="row">
            <!--Contact Two Single Start-->
            <div class="col-xl-4 col-lg-6 wow fadeInLeft animated" data-wow-delay="100ms"
                style="visibility: visible; animation-delay: 100ms; animation-name: fadeInLeft;">
                <a href="tel:{{ env('CALL') }}">
                    <div class="contact-info__single">
                        <div class="contact-info__icon">
                            <span class="icon-phone-call"></span>
                        </div>
                        <p style="color: var(--tanspot-gray);">Contact Us</p>
                        <h5>{{ env('NUMBER') }}</h5>
                    </div>
                </a>
            </div>
            <!--Contact Two Single End-->
            <!--Contact Two Single Start-->
            <div class="col-xl-4 col-lg-6 wow fadeInUp animated" data-wow-delay="200ms"
                style="visibility: visible; animation-delay: 200ms; animation-name: fadeInUp;">
                <a href="mailto:{{ env('EMAIL') }}">
                    <div class="contact-info__single">
                        <div class="contact-info__icon">
                            <span class="icon-email"></span>
                        </div>
                        <p style="color: var(--tanspot-gray);">Mail Us</p>
                        <h5>{{ env('EMAIL') }}</h5>
                    </div>
                </a>
            </div>
            <!--Contact Two Single End-->
            <!--Contact Two Single Start-->
            <div class="col-xl-4 col-lg-6 wow fadeInRight animated" data-wow-delay="400ms"
                style="visibility: visible; animation-delay: 400ms; animation-name: fadeInRight;">
                <div class="contact-info__single">
                    <div class="contact-info__icon">
                        <span class="icon-location1"></span>
                    </div>
                    <p>Our Office Location</p>
                    <h5>2 International Plaza #214, Nashville, TN 37217, US</h5>
                </div>
            </div>
            <!--Contact Two Single End-->
        </div>
    </div>
</section>

<section class="contact-page">
    <div class="container">
        <div class="contact-page__inner">
            <div class="row">
                <div class="col-xl-6 mb-5">
                    <div class="contact-page__right">
                        <h3 class="contact-page__form-title">Get A Free Quote</h3>

                        <div class="result"></div>

                        <form class="contact-form-validated contact-page__form" action="{{ route('contact.submit') }}"
                            method="POST">
                            @csrf
                            <div style="display: none;">
                                <input type="text" name="honey_pot" value="">
                            </div>
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="contact-page__input-box">
                                        <input type="text" name="name" placeholder="Your name" required=""
                                            aria-required="true">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="contact-page__input-box">
                                        <input type="email" name="email" placeholder="Your Email" required=""
                                            aria-required="true">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="contact-page__input-box">
                                        <input type="text" placeholder="Phone" name="number" required=""
                                            aria-required="true">
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6">
                                    <div class="contact-page__input-box">
                                        <input type="text" placeholder="Subject" name="subject" required=""
                                            aria-required="true">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="contact-page__input-box text-message-box">
                                        <textarea name="message" placeholder="Messege" required=""
                                            aria-required="true"></textarea>
                                    </div>
                                    <div class="contact-page__btn-box">
                                        <button type="submit" class="footer-widget__newsletter-btn thm-btn">Send
                                            A Message
                                            <span><i class="icon-right-arrow"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="contact-page__left">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3222.6429380490736!2d-86.69785682360522!3d36.126555805381905!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88646f5ccd496d83%3A0xd5907ef269dbdb27!2sYaz%20Luxury%20Transportation%2C%20limousine%20%26%20Black%20Car%20service!5e0!3m2!1sen!2s!4v1767288552841!5m2!1sen!2s"
                            allowfullscreen="" class="google-map__one"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection