<!--End Brand One--><!--Site Footer Start-->
<footer class="site-footer">
    <div class="site-footer__shape-bg" style="background-image: url(assets/images/shapes/site-footer-shape-bg.png);">
    </div>
    <div class="container">
        <div class="site-footer__middle">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="100ms">
                    <div class="footer-widget__column footer-widget__about">
                        <div class="footer-widget__logo">
                            <a href="/"><img src="{{ asset('assets/images/logo/logo.svg') }}" alt=""
                                    style="height: auto; width: 235px; margin-top: -25px;"></a>
                        </div>
                        <p class="footer-widget__about-text">Secure other greater pleasures, or else he
                            endures
                            pains to avoid worse pains selection </p>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="200ms">
                    <div class="footer-widget__column footer-widget__usefull-link">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">Quick Links</h3>
                        </div>
                        <div class="footer-widget__link-box">
                            <ul class="footer-widget__link list-unstyled">
                                <li><a href="/">Home</a></li>
                                <li><a href="{{ route('book') }}">Book Online</a></li>
                                <li><a href="{{ route('about') }}">About Us</a></li>
                                <li><a href="{{ route('services') }}">Our Services</a></li>
                                <li><a href="{{ route('fleets') }}">Our Fleet</a></li>
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="300ms">
                    <div class="footer-widget__column footer-widget__services">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">Official info</h3>
                        </div>
                        <ul class="footer-widget__contact list-unstyled">
                            <li>
                                <a href="tel:{{ env('CALL') }}" class="d-flex gap-3">
                                    <div class="icon">
                                        <span class="icon-phone-call"></span>
                                    </div>
                                    <div class="content">
                                        <p>{{ env('NUMBER') }}</p>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="mailto:{{ env('EMAIL') }}" class="d-flex gap-3">
                                    <div class="icon">
                                        <span class="icon-email"></span>
                                    </div>
                                    <div class="content">
                                        <p>{{ env('EMAIL') }}</p>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="d-flex gap-3">
                                    <div class="icon">
                                        <span class="icon-location1"></span>
                                    </div>
                                    <div class="content">
                                        <p>2 International Plaza #214, Nashville, TN 37217, US</p>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="400ms">
                    <div class="footer-widget__contact-box">
                        <div class="footer-widget__title-box">
                            <h3 class="footer-widget__title">Social Links</h3>
                        </div>
                        <div class="site-footer__social">
                            <a href="https://www.youtube.com/@Yazluxurytransportation" target="_blank"> <i
                                    class="fa-brands fa-youtube"></i></a>
                            <a href="https://www.facebook.com/people/Yaz-Luxury-Transportation/61583407544573/"
                                target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="https://www.linkedin.com/company/yazluxurytransportation/" target="_blank"><i
                                    class="fa-brands fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="site-footer__bottom">
        <div class="container">
            <div class="site-footer__bottom-inner">
                <p class="site-footer__bottom-text">© Copyright {{ date('Y') }} - <a>Yaz Nashville Limo</a> All Rights
                    Reserved. A website by <a href="https://bmgroupinc.com/" target="_blank">BM_IT</a>
                </p>
            </div>
        </div>
    </div>
</footer>
<!--Site Footer End-->