<header class="main-header">
    <div class="main-menu__top">
        <div class="main-menu__top-inner">
            <ul class="list-unstyled main-menu__contact-list">
                <li>
                    <a href="tel:{{ env('CALL') }}" class="d-flex gap-1">
                        <div class="icon">
                            <i class="icon-phone-call"></i>
                        </div>
                        <div class="text">
                            <p>{{ env('NUMBER') }}</p>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="mailto:{{ env('EMAIL') }}" class="d-flex gap-1">
                        <div class="icon">
                            <i class="icon-email"></i>
                        </div>
                        <div class="text">
                            <p>{{ env('EMAIL') }}</p>
                        </div>
                    </a>
                </li>
                <li>
                    <div class="icon">
                        <i class="icon-location1"></i>
                    </div>
                    <div class="text">
                        <p>2 International Plaza #214, Nashville, TN 37217, US</p>
                    </div>
                </li>
            </ul>
            <div class="main-menu__top-right">
                <div class="main-menu__social">
                    <a href="https://www.youtube.com/@Yazluxurytransportation"><i class="fab fa-youtube"></i></a>
                    <a href="https://www.facebook.com/people/Yaz-Luxury-Transportation/61583407544573/"><i
                            class="fab fa-facebook"></i></a>
                    <a href="https://www.linkedin.com/company/yazluxurytransportation/"><i
                            class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>
    <nav class="main-menu">
        <div class="main-menu__wrapper">
            <div class="main-menu__wrapper-inner">
                <div class="main-menu__logo-mobile">
                    <a href="/"><img src="{{ asset('assets/images/logo/logo.svg') }}" alt=""
                            style="width: 170px; height: auto;"></a>
                </div>
                <div class="main-menu__main-menu-box main-menu__main-menu-box--left">
                    <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                    <ul class="main-menu__list">
                        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                            <a href="{{ route('home') }}">Home</a>
                        </li>

                        <li class="{{ request()->routeIs('book') ? 'active' : '' }}">
                            <a href="{{ route('book') }}">Book Online</a>
                        </li>

                        <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
                            <a href="{{ route('about') }}">About Us</a>
                        </li>
                    </ul>
                </div>

                <div class="main-menu__logo-center">
                    <div class="main-menu__logo">
                        <a href="/"><img src="{{ asset('assets/images/logo/logo.svg') }}" alt=""
                                style="width: 170px; height: auto;"></a>
                    </div>
                </div>

                <div class="main-menu__main-menu-box main-menu__main-menu-box--right">
                    <ul class="main-menu__list">
                        <li class="{{ request()->routeIs('services') ? 'active' : '' }}">
                            <a href="{{ route('services') }}">Our Services</a>
                        </li>

                        <li class="{{ request()->routeIs('fleets') ? 'active' : '' }}">
                            <a href="{{ route('fleets') }}">Our Fleet</a>
                        </li>

                        <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                            <a href="{{ route('contact') }}">Contact Us</a>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </nav>
</header>

<div class="stricky-header stricked-menu main-menu">
    <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
</div><!-- /.stricky-header -->