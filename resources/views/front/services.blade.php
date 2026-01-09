@extends('layouts.app')
@section('title', 'About Us - Expert Carpet Washing Services in Dubai & Abu Dhabi')
@section('description',
'Discover our commitment to quality carpet and rug Washing in Dubai & Abu Dhabi. With expert
care, eco-friendly solutions, and years of experience, we ensure spotless results.')
@section('og:title', 'Professional Carpet Washing Service in Dubai & Abu Dhabi')
@section('og:description','Discover our commitment to quality carpet and rug Washing in Dubai & Abu Dhabi. With expert care, eco-friendly solutions, and years of experience, we ensure spotless results.')
@section('og:url', 'https://carpetwashing.ae/services/')
@section('canonical', rtrim(url()->current(), '/') . '/')
@section('styles')
<style>
    .image-fade-left {
        -webkit-mask-image: linear-gradient(to right, transparent, black);
        mask-image: linear-gradient(to right, transparent, black);
    }
     .btn-quote {
        background-color: #C78B5D;
        color: #fff;
        padding: 15px 35px;
        border-radius: 50px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 20px rgba(160, 136, 80, 0.2);
    }
     h2 {
        font-size: 38px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #2b1e16;
    }
</style>
@endsection
@section('content')
<section class="page-header">
    <div class="page-header__bg image-fade-left" style="background-image: url(/assets/frontened/images/all/carpet-washing-dubai.webp);">
    </div>
    <div class="container">
        <h2 class="text-start text-white mt-4" style="font-size:16px">Professional Carpet Cleaning</h2>
        <h1 class="page-header__title text-start mb-1">Professional Carpet Cleaning Services in Dubai</h1>
        <p class="text-white text-start mt-2">Keep your carpets and rugs fresh, hygienic, and spotless with our expert cleaning solutions for homes and offices.</p>
        <a href="{{route('booking')}}" class="btn-quote">Get Free Quote</a>
        <ul class="floens-breadcrumb list-unstyled">
            <li><i class="icon-home"></i> <a href="{{ url('/') }}">Home</a></li>
            <li><span>Contact us</span></li>
        </ul>
    </div>
</section>
<section class="services-page section-space">
    <div class="container">
        <div class="row gutter-y-30">
            <h2 class="text-center">Our Services</h2>
             <p class="text-black text-center mb-5">
                We will provide free pick-up and delivery in most of the central parts of Dubai.
            </p>
            <div class="col-xl-4 col-md-6">
                <div class="service-card-two">
                    <div class="service-card-two__bg" style="background-image: url('assets/frontened/images/services/service-bg-2-1.png');"></div><!-- /.service-card-two__bg -->
                    <div class="service-card-two__image">
                        <img src="{{asset('assets/frontened/images/services/Deep-Cleaning.webp')}}" alt="Tiling & concrete">
                    </div><!-- /.service-card-two__image -->
                    <div class="service-card-two__content">
                        <h3 class="service-card-two__title"><a href="{{url('https://carpetwashing.ae/services/carpet-deep-cleaning-dubai')}}">Deep Cleaning</a></h3><!-- /.service-card-two__title -->
                        <div class="service-card-two__bottom">
                            <a href="{{url('https://carpetwashing.ae/services/carpet-deep-cleaning-dubai')}}" class="service-card-two__link floens-btn">
                                <span>service details</span>
                                <i class="icon-right-arrow"></i>
                            </a>
                            <span class="service-card-two__icon icon-tile"></span>
                        </div><!-- /.service-card-two__bottom -->
                    </div><!-- /.service-card-two__content -->
                </div><!-- /.service-card-two -->
            </div><!-- /.col-xl-4 col-md-6 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-card-two">
                    <div class="service-card-two__bg" style="background-image: url('assets/frontened/images/services/service-bg-2-1.png');"></div><!-- /.service-card-two__bg -->
                    <div class="service-card-two__image">
                        <img src="{{asset('assets/frontened/images/services/Persian-Carpet-cleaning.webp')}}" alt="Industrial Flooring">
                    </div><!-- /.service-card-two__image -->
                    <div class="service-card-two__content">
                        <h3 class="service-card-two__title"><a href="{{url('https://carpetwashing.ae/services/persian-carpet-cleaning-dubai')}}">Persian Carpet</a></h3><!-- /.service-card-two__title -->
                        <div class="service-card-two__bottom">
                            <a href="{{url('https://carpetwashing.ae/services/persian-carpet-cleaning-dubai')}}" class="service-card-two__link floens-btn">
                                <span>service details</span>
                                <i class="icon-right-arrow"></i>
                            </a>
                            <span class="service-card-two__icon icon-parquet"></span>
                        </div><!-- /.service-card-two__bottom -->
                    </div><!-- /.service-card-two__content -->
                </div><!-- /.service-card-two -->
            </div><!-- /.col-xl-4 col-md-6 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-card-two">
                    <div class="service-card-two__bg" style="background-image: url('assets/frontened/images/services/service-bg-2-1.png');"></div><!-- /.service-card-two__bg -->
                    <div class="service-card-two__image">
                        <img src="{{asset('assets/frontened/images/services/Rug-Cleaning.webp')}}" alt="Vinyl Plank">
                    </div><!-- /.service-card-two__image -->
                    <div class="service-card-two__content">
                        <h3 class="service-card-two__title"><a href="{{url('https://carpetwashing.ae/services/rug-cleaning-services-dubai')}}">Rug Cleaning</a></h3><!-- /.service-card-two__title -->
                        <div class="service-card-two__bottom">
                            <a href="{{url('https://carpetwashing.ae/services/rug-cleaning-services-dubai')}}" class="service-card-two__link floens-btn">
                                <span>service details</span>
                                <i class="icon-right-arrow"></i>
                            </a>
                            <span class="service-card-two__icon icon-tiles"></span>
                        </div><!-- /.service-card-two__bottom -->
                    </div><!-- /.service-card-two__content -->
                </div><!-- /.service-card-two -->
            </div><!-- /.col-xl-4 col-md-6 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-card-two">
                    <div class="service-card-two__bg" style="background-image: url('assets/frontened/images/services/service-bg-2-1.png');"></div><!-- /.service-card-two__bg -->
                    <div class="service-card-two__image">
                        <img src="{{asset('assets/frontened/images/services/office-carpet-cleaning.webp')}}" alt="Carpets & rugs">
                    </div><!-- /.service-card-two__image -->
                    <div class="service-card-two__content">
                        <h3 class="service-card-two__title"><a href="{{url('https://carpetwashing.ae/services/office-carpet-cleaning-dubai')}}">Office Carpet Cleaning</a></h3><!-- /.service-card-two__title -->
                        <div class="service-card-two__bottom">
                            <a href="{{url('https://carpetwashing.ae/services/office-carpet-cleaning-dubai')}}" class="service-card-two__link floens-btn">
                                <span>service details</span>
                                <i class="icon-right-arrow"></i>
                            </a>
                            <span class="service-card-two__icon icon-carpet"></span>
                        </div><!-- /.service-card-two__bottom -->
                    </div><!-- /.service-card-two__content -->
                </div><!-- /.service-card-two -->
            </div><!-- /.col-xl-4 col-md-6 -->
            <div class="col-xl-4 col-md-6">
                <div class="service-card-two">
                    <div class="service-card-two__bg" style="background-image: url('assets/frontened/images/services/service-bg-2-1.png');"></div><!-- /.service-card-two__bg -->
                    <div class="service-card-two__image">
                        <img src="{{asset('assets/frontened/images/services/Carpet-Repair-Restoration.webp')}}" alt="Oak Flooring">
                    </div><!-- /.service-card-two__image -->
                    <div class="service-card-two__content">
                        <h3 class="service-card-two__title"><a href="{{url('https://carpetwashing.ae/services/carpet-repair-and-restoration')}}">Carpet Repair & Restoration</a></h3><!-- /.service-card-two__title -->
                        <div class="service-card-two__bottom">
                            <a href="{{url('https://carpetwashing.ae/services/carpet-repair-and-restoration')}}" class="service-card-two__link floens-btn">
                                <span>service details</span>
                                <i class="icon-right-arrow"></i>
                            </a>
                            <span class="service-card-two__icon icon-wood-board"></span>
                        </div><!-- /.service-card-two__bottom -->
                    </div><!-- /.service-card-two__content -->
                </div><!-- /.service-card-two -->
            </div><!-- /.col-xl-4 col-md-6 -->

        </div><!-- /.row -->
    </div><!-- /.container -->
</section><!-- /.services-page section-space -->

<section class="evaluation-schedule floens-jarallax" data-jarallax data-speed="0.3" style="background-image: url('assets/frontened/images/backgrounds/evaluation-schedule-bg-1.jpg');">
    <div class="container-fluid">
        <div class="evaluation-schedule__content">
            <h5 class="evaluation-schedule__tagline">Let us change your home look</h5><!-- /.evaluation-schedule__tagline -->
            <h2 class="evaluation-schedule__title">Carpet Cleaning Services</h2><!-- /.evaluation-schedule__title -->
            <a href="about.html" class="evaluation-schedule__btn floens-btn">
                <span>Schedule a Pickup</span>
                <i class="icon-right-arrow"></i>
            </a><!-- /.evaluation-schedule__btn floens-btn -->
            <p class="text-white text-start mt-2">
                We provide professional Carpet Washing services to all types of rugs, including Persian and handwoven carpets. Our cleaning methods are gentle yet effective, leaving your carpets fresh, clean <span style="font-size: 22px;">100 <img class="aed1"></span></p>
        </div><!-- /.evaluation-schedule__content -->
    </div><!-- /.container -->
</section><!-- /.evaluation-schedule -->


@endsection