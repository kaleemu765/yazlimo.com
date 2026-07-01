@extends('main')
@section('meta_title', 'Book Online | Reserve Your Nashville Limo Today')
@section('meta_description', 'Easy online booking for luxury transportation in Nashville. Reserve your chauffeur-driven
limo, SUV, or black car service in minutes with Yaz Limousine.')
@section('content')

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/book-online.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h3>Book Online</h3>
            <div class="thm-breadcrumb__inner">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="/">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Book Online</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<section>
    <!-- Responsive iframe container -->
    <iframe src="https://book.mylimobiz.com/v4/(S(em2hlfgmtlqaf3eb3fc2ozx5))/yazluxury" class="booking-iframe"
        scrolling="yes">
    </iframe>

</section>

@endsection