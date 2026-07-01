@php
$services = [
['name' => 'Corporate Transportation', 'route' => 'corporate-transportation'],
['name' => 'Hourly Limo', 'route' => 'hourly-limo'],
['name' => 'Airport Transfers', 'route' => 'airport-transfers'],
['name' => 'Group Transportation', 'route' => 'group-transportation'],
['name' => 'Wedding Limo', 'route' => 'wedding-limo'],
['name' => 'Wine Tours', 'route' => 'wine-tours'],
['name' => 'City Tours', 'route' => 'city-tour'],
['name' => 'Prom Limo', 'route' => 'prom-limo'],
['name' => 'Night Out', 'route' => 'night-out'],
];
@endphp

<div class="col-xl-4 col-lg-5">
    <div class="service-details__sidebar">
        <div class="service-details__services-box">
            <h3 class="service-details__services-title">Our Services</h3>
            <ul class="service-details__services-list list-unstyled">
                @foreach($services as $service)
                <li class="{{ request()->routeIs($service['route']) ? 'active' : '' }}">
                    <a
                        href="{{ ($service['route'] && Route::has($service['route']) && $service['route'] !== 'book') ? route($service['route']) : '#' }}">
                        {{ $service['name'] }}
                        <span class="icon-next"></span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        <div class="service-details__sidebar-contact">
            <div class="service-details__sidebar-contact-img">
                <div class="inner">
                    <img src="{{ asset('assets/images/services/sidebar.png') }}" alt="">
                </div>
            </div>

            <div class="service-details__sidebar-contact-content">
                <div class="icon">
                    <span class="icon-phone-call"></span>
                </div>
                <h2><a href="tel:{{ env('CALL') }}">{{ env('NUMBER') }}</a></h2>
                <p>If You Need Any Help <br>
                    Contact With Us</p>
            </div>
        </div>
    </div>
</div>