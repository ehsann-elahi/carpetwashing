@extends('layouts.app')
@section('title', 'About Us - Expert Carpet Washing Services in Dubai & Abu Dhabi')
@section('description',
    'Discover our commitment to quality carpet and rug Washing in Dubai & Abu Dhabi. With expert
    care, eco-friendly solutions, and years of experience, we ensure spotless results.')
@section('og:title', 'Professional Carpet Washing Service in Dubai & Abu Dhabi')
@section('og:description','Discover our commitment to quality carpet and rug Washing in Dubai & Abu Dhabi. With expert care, eco-friendly solutions, and years of experience, we ensure spotless results.')
@section('og:url', 'https://carpetwashing.ae/about-us')
@section('canonical', 'https://carpetwashing.ae/about-us')
@section('content')
    <style>
        .image-fade-left {
            -webkit-mask-image: linear-gradient(to right, transparent, black);
            mask-image: linear-gradient(to right, transparent, black);
        }
          img.aed{
    height:0.8em;
    width:auto;
    vertical-align: 0.7em;
    content: url("data:image/svg+xml; base64,PHN2ZyB2ZXJzaW9uPSIxLjIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgdmlld0JveD0iMCAwIDEwMDAgODcwIiB3aWR0aD0iMTAwMCIgaGVpZ2h0PSI4NzAiPgoJPHRpdGxlPkxheWVyIGNvcHk8L3RpdGxlPgoJPHN0eWxlPgoJCS5zMCB7IGZpbGw6ICMwMDAwMDAgfSAKCTwvc3R5bGU+Cgk8cGF0aCBpZD0iTGF5ZXIgY29weSIgY2xhc3M9InMwIiBkPSJtODguMyAxYzAuNCAwLjYgMi42IDMuMyA0LjcgNS45IDE1LjMgMTguMiAyNi44IDQ3LjggMzMgODUuMSA0LjEgMjQuNSA0LjMgMzIuMiA0LjMgMTI1LjZ2ODdoLTQxLjhjLTM4LjIgMC00Mi42LTAuMi01MC4xLTEuNy0xMS44LTIuNS0yNC05LjItMzIuMi0xNy44LTYuNS02LjktNi4zLTcuMy01LjkgMTMuNiAwLjUgMTcuMyAwLjcgMTkuMiAzLjIgMjguNiA0IDE0LjkgOS41IDI2IDE3LjggMzUuOSAxMS4zIDEzLjYgMjIuOCAyMS4yIDM5LjIgMjYuMyAzLjUgMSAxMC45IDEuNCAzNy4xIDEuNmwzMi43IDAuNXY0My4zIDQzLjRsLTQ2LjEtMC4zLTQ2LjMtMC4zLTgtMy4yYy05LjUtMy44LTEzLjgtNi42LTIzLjEtMTQuOWwtNi44LTYuMSAwLjQgMTkuMWMwLjUgMTcuNyAwLjYgMTkuNyAzLjEgMjguNyA4LjcgMzEuOCAyOS43IDU0LjUgNTcuNCA2MS45IDYuOSAxLjkgOS42IDIgMzguNSAyLjRsMzAuOSAwLjR2ODkuNmMwIDU0LjEtMC4zIDk0LTAuOCAxMDAuOC0wLjUgNi4yLTIuMSAxNy44LTMuNSAyNS45LTYuNSAzNy4zLTE4LjIgNjUuNC0zNSA4My42bC0zLjQgMy43aDE2OS4xYzEwMS4xIDAgMTc2LjctMC40IDE4Ny44LTAuOSAxOS41LTEgNjMtNS4zIDcyLjgtNy40IDMuMS0wLjYgOC45LTEuNSAxMi43LTIuMSA4LjEtMS4yIDIxLjUtNCA0MC44LTguOSAyNy4yLTYuOCA1Mi0xNS4zIDc2LjMtMjYuMSA3LjYtMy40IDI5LjQtMTQuNSAzNS4yLTE4IDMuMS0xLjggNi44LTQgOC4yLTQuNyAzLjktMi4xIDEwLjQtNi4zIDE5LjktMTMuMSA0LjctMy40IDkuNC02LjcgMTAuNC03LjQgNC4yLTIuOCAxOC43LTE0LjkgMjUuMy0yMSAyNS4xLTIzLjEgNDYuMS00OC44IDYyLjQtNzYuMyAyLjMtNCA1LjMtOSA2LjYtMTEuMSAzLjMtNS42IDE2LjktMzMuNiAxOC4yLTM3LjggMC42LTEuOSAxLjQtMy45IDEuOC00LjMgMi42LTMuNCAxNy42LTUwLjYgMTkuNC02MC45IDAuNi0zLjMgMC45LTMuOCAzLjQtNC4zIDEuNi0wLjMgMjQuOS0wLjMgNTEuOC0wLjEgNTMuOCAwLjQgNTMuOCAwLjQgNjUuNyA1LjkgNi43IDMuMSA4LjcgNC41IDE2LjEgMTEuMiA5LjcgOC43IDguOCAxMC4xIDguMi0xMS43LTAuNC0xMi44LTAuOS0yMC43LTEuOC0yMy45LTMuNC0xMi4zLTQuMi0xNC45LTcuMi0yMS4xLTkuOC0yMS40LTI2LjItMzYuNy00Ny4yLTQ0bC04LjItMy0zMy40LTAuNC0zMy4zLTAuNSAwLjQtMTEuN2MwLjQtMTUuNCAwLjQtNDUuOS0wLjEtNjEuNmwtMC40LTEyLjYgNDQuNi0wLjJjMzguMi0wLjIgNDUuMyAwIDQ5LjUgMS4xIDEyLjYgMy41IDIxLjEgOC4zIDMxLjUgMTcuOGw1LjggNS40di0xNC44YzAtMTcuNi0wLjktMjUuNC00LjUtMzctNy4xLTIzLjUtMjEuMS00MS00MS4xLTUxLjgtMTMtNy0xMy44LTcuMi01OC41LTcuNS0yNi4yLTAuMi0zOS45LTAuNi00MC42LTEuMi0wLjYtMC42LTEuMS0xLjYtMS4xLTIuNCAwLTAuOC0xLjUtNy4xLTMuNS0xMy45LTIzLjQtODIuNy02Ny4xLTE0OC40LTEzMS0xOTcuMS04LjctNi43LTMwLTIwLjgtMzguNi0yNS42LTMuMy0xLjktNi45LTMuOS03LjgtNC41LTQuMi0yLjMtMjguMy0xNC4xLTM0LjMtMTYuNi0zLjYtMS42LTguMy0zLjYtMTAuNC00LjQtMzUuMy0xNS4zLTk0LjUtMjkuOC0xMzkuNy0zNC4zLTcuNC0wLjctMTcuMi0xLjgtMjEuNy0yLjItMjAuNC0yLjMtNDguNy0yLjYtMjA5LjQtMi42LTEzNS44IDAtMTY5LjkgMC4zLTE2OS40IDF6bTMzMC43IDQzLjNjMzMuOCAyIDU0LjYgNC42IDc4LjkgMTAuNSA3NC4yIDE3LjYgMTI2LjQgNTQuOCAxNjQuMyAxMTcgMy41IDUuOCAxOC4zIDM2IDIwLjUgNDIuMSAxMC41IDI4LjMgMTUuNiA0NS4xIDIwLjEgNjcuMyAxLjEgNS40IDIuNiAxMi42IDMuMyAxNiAwLjcgMy4zIDEgNi40IDAuNyA2LjctMC41IDAuNC0xMDAuOSAwLjYtMjIzLjMgMC41bC0yMjIuNS0wLjItMC4zLTEyOC41Yy0wLjEtNzAuNiAwLTEyOS4zIDAuMy0xMzAuNGwwLjQtMS45aDcxLjFjMzkgMCA3OCAwLjQgODYuNSAwLjl6bTI5Ny41IDM1MC4zYzAuNyA0LjMgMC43IDc3LjMgMCA4MC45bC0wLjYgMi43LTIyNy41LTAuMi0yMjcuNC0wLjMtMC4yLTQyLjRjLTAuMi0yMy4zIDAtNDIuNyAwLjItNDMuMSAwLjMtMC41IDk3LjItMC44IDIyNy43LTAuOGgyMjcuMnptLTEwLjIgMTcxLjdjMC41IDEuNS0xLjkgMTMuOC02LjggMzMuOC01LjYgMjIuNS0xMy4yIDQ1LjItMjAuOSA2Mi0zLjggOC42LTEzLjMgMjcuMi0xNS42IDMwLjctMS4xIDEuNi00LjMgNi43LTcuMSAxMS4yLTE4IDI4LjItNDMuNyA1My45LTczIDcyLjktMTAuNyA2LjgtMzIuNyAxOC40LTM4LjYgMjAuMi0xLjIgMC4zLTIuNSAwLjktMyAxLjMtMC43IDAuNi05LjggNC0yMC40IDcuOC0xOS41IDYuOS01Ni42IDE0LjQtODYuNCAxNy41LTE5LjMgMS45LTIyLjQgMi05Ni43IDJoLTc2Ljl2LTEyOS43LTEyOS44bDIyMC45LTAuNGMxMjEuNS0wLjIgMjIxLjYtMC41IDIyMi40LTAuNyAwLjktMC4xIDEuOCAwLjUgMi4xIDEuMnoiLz4KPC9zdmc+");
}    
     img.aed1{
    height:0.8em;
    width:auto;
    vertical-align: 0.01em;
     filter: invert(1);
    content: url("data:image/svg+xml; base64,PHN2ZyB2ZXJzaW9uPSIxLjIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgdmlld0JveD0iMCAwIDEwMDAgODcwIiB3aWR0aD0iMTAwMCIgaGVpZ2h0PSI4NzAiPgoJPHRpdGxlPkxheWVyIGNvcHk8L3RpdGxlPgoJPHN0eWxlPgoJCS5zMCB7IGZpbGw6ICMwMDAwMDAgfSAKCTwvc3R5bGU+Cgk8cGF0aCBpZD0iTGF5ZXIgY29weSIgY2xhc3M9InMwIiBkPSJtODguMyAxYzAuNCAwLjYgMi42IDMuMyA0LjcgNS45IDE1LjMgMTguMiAyNi44IDQ3LjggMzMgODUuMSA0LjEgMjQuNSA0LjMgMzIuMiA0LjMgMTI1LjZ2ODdoLTQxLjhjLTM4LjIgMC00Mi42LTAuMi01MC4xLTEuNy0xMS44LTIuNS0yNC05LjItMzIuMi0xNy44LTYuNS02LjktNi4zLTcuMy01LjkgMTMuNiAwLjUgMTcuMyAwLjcgMTkuMiAzLjIgMjguNiA0IDE0LjkgOS41IDI2IDE3LjggMzUuOSAxMS4zIDEzLjYgMjIuOCAyMS4yIDM5LjIgMjYuMyAzLjUgMSAxMC45IDEuNCAzNy4xIDEuNmwzMi43IDAuNXY0My4zIDQzLjRsLTQ2LjEtMC4zLTQ2LjMtMC4zLTgtMy4yYy05LjUtMy44LTEzLjgtNi42LTIzLjEtMTQuOWwtNi44LTYuMSAwLjQgMTkuMWMwLjUgMTcuNyAwLjYgMTkuNyAzLjEgMjguNyA4LjcgMzEuOCAyOS43IDU0LjUgNTcuNCA2MS45IDYuOSAxLjkgOS42IDIgMzguNSAyLjRsMzAuOSAwLjR2ODkuNmMwIDU0LjEtMC4zIDk0LTAuOCAxMDAuOC0wLjUgNi4yLTIuMSAxNy44LTMuNSAyNS45LTYuNSAzNy4zLTE4LjIgNjUuNC0zNSA4My42bC0zLjQgMy43aDE2OS4xYzEwMS4xIDAgMTc2LjctMC40IDE4Ny44LTAuOSAxOS41LTEgNjMtNS4zIDcyLjgtNy40IDMuMS0wLjYgOC45LTEuNSAxMi43LTIuMSA4LjEtMS4yIDIxLjUtNCA0MC44LTguOSAyNy4yLTYuOCA1Mi0xNS4zIDc2LjMtMjYuMSA3LjYtMy40IDI5LjQtMTQuNSAzNS4yLTE4IDMuMS0xLjggNi44LTQgOC4yLTQuNyAzLjktMi4xIDEwLjQtNi4zIDE5LjktMTMuMSA0LjctMy40IDkuNC02LjcgMTAuNC03LjQgNC4yLTIuOCAxOC43LTE0LjkgMjUuMy0yMSAyNS4xLTIzLjEgNDYuMS00OC44IDYyLjQtNzYuMyAyLjMtNCA1LjMtOSA2LjYtMTEuMSAzLjMtNS42IDE2LjktMzMuNiAxOC4yLTM3LjggMC42LTEuOSAxLjQtMy45IDEuOC00LjMgMi42LTMuNCAxNy42LTUwLjYgMTkuNC02MC45IDAuNi0zLjMgMC45LTMuOCAzLjQtNC4zIDEuNi0wLjMgMjQuOS0wLjMgNTEuOC0wLjEgNTMuOCAwLjQgNTMuOCAwLjQgNjUuNyA1LjkgNi43IDMuMSA4LjcgNC41IDE2LjEgMTEuMiA5LjcgOC43IDguOCAxMC4xIDguMi0xMS43LTAuNC0xMi44LTAuOS0yMC43LTEuOC0yMy45LTMuNC0xMi4zLTQuMi0xNC45LTcuMi0yMS4xLTkuOC0yMS40LTI2LjItMzYuNy00Ny4yLTQ0bC04LjItMy0zMy40LTAuNC0zMy4zLTAuNSAwLjQtMTEuN2MwLjQtMTUuNCAwLjQtNDUuOS0wLjEtNjEuNmwtMC40LTEyLjYgNDQuNi0wLjJjMzguMi0wLjIgNDUuMyAwIDQ5LjUgMS4xIDEyLjYgMy41IDIxLjEgOC4zIDMxLjUgMTcuOGw1LjggNS40di0xNC44YzAtMTcuNi0wLjktMjUuNC00LjUtMzctNy4xLTIzLjUtMjEuMS00MS00MS4xLTUxLjgtMTMtNy0xMy44LTcuMi01OC41LTcuNS0yNi4yLTAuMi0zOS45LTAuNi00MC42LTEuMi0wLjYtMC42LTEuMS0xLjYtMS4xLTIuNCAwLTAuOC0xLjUtNy4xLTMuNS0xMy45LTIzLjQtODIuNy02Ny4xLTE0OC40LTEzMS0xOTcuMS04LjctNi43LTMwLTIwLjgtMzguNi0yNS42LTMuMy0xLjktNi45LTMuOS03LjgtNC41LTQuMi0yLjMtMjguMy0xNC4xLTM0LjMtMTYuNi0zLjYtMS42LTguMy0zLjYtMTAuNC00LjQtMzUuMy0xNS4zLTk0LjUtMjkuOC0xMzkuNy0zNC4zLTcuNC0wLjctMTcuMi0xLjgtMjEuNy0yLjItMjAuNC0yLjMtNDguNy0yLjYtMjA5LjQtMi42LTEzNS44IDAtMTY5LjkgMC4zLTE2OS40IDF6bTMzMC43IDQzLjNjMzMuOCAyIDU0LjYgNC42IDc4LjkgMTAuNSA3NC4yIDE3LjYgMTI2LjQgNTQuOCAxNjQuMyAxMTcgMy41IDUuOCAxOC4zIDM2IDIwLjUgNDIuMSAxMC41IDI4LjMgMTUuNiA0NS4xIDIwLjEgNjcuMyAxLjEgNS40IDIuNiAxMi42IDMuMyAxNiAwLjcgMy4zIDEgNi40IDAuNyA2LjctMC41IDAuNC0xMDAuOSAwLjYtMjIzLjMgMC41bC0yMjIuNS0wLjItMC4zLTEyOC41Yy0wLjEtNzAuNiAwLTEyOS4zIDAuMy0xMzAuNGwwLjQtMS45aDcxLjFjMzkgMCA3OCAwLjQgODYuNSAwLjl6bTI5Ny41IDM1MC4zYzAuNyA0LjMgMC43IDc3LjMgMCA4MC45bC0wLjYgMi43LTIyNy41LTAuMi0yMjcuNC0wLjMtMC4yLTQyLjRjLTAuMi0yMy4zIDAtNDIuNyAwLjItNDMuMSAwLjMtMC41IDk3LjItMC44IDIyNy43LTAuOGgyMjcuMnptLTEwLjIgMTcxLjdjMC41IDEuNS0xLjkgMTMuOC02LjggMzMuOC01LjYgMjIuNS0xMy4yIDQ1LjItMjAuOSA2Mi0zLjggOC42LTEzLjMgMjcuMi0xNS42IDMwLjctMS4xIDEuNi00LjMgNi43LTcuMSAxMS4yLTE4IDI4LjItNDMuNyA1My45LTczIDcyLjktMTAuNyA2LjgtMzIuNyAxOC40LTM4LjYgMjAuMi0xLjIgMC4zLTIuNSAwLjktMyAxLjMtMC43IDAuNi05LjggNC0yMC40IDcuOC0xOS41IDYuOS01Ni42IDE0LjQtODYuNCAxNy41LTE5LjMgMS45LTIyLjQgMi05Ni43IDJoLTc2Ljl2LTEyOS43LTEyOS44bDIyMC45LTAuNGMxMjEuNS0wLjIgMjIxLjYtMC41IDIyMi40LTAuNyAwLjktMC4xIDEuOCAwLjUgMi4xIDEuMnoiLz4KPC9zdmc+");
}  
    </style>

    <body class="custom-cursor">

        <div class="custom-cursor__cursor"></div>
        <div class="custom-cursor__cursor-two"></div>

        <div class="preloader">
            <div class="preloader__image" style="background-image: url(assets/frontened/images/loader.png);"></div>
        </div>
        <!-- /.preloader -->
        <div class="page-wrapper">



            <section class="page-header">

                <div class="page-header__bg image-fade-left"
                    style="background-image: url('assets/frontened/images/all/bg-2.jpg');"></div>
                <!-- /.page-header__bg -->
                <div class="container">
                    <h2 class="text-start text-white mt-4" style="font-size: 16px">Professional Carpet Washing</h2>
                    <h1 class="page-header__title text-start mb-1">About Us</h1>
                    <p class="text-white text-start mt-2">
                        Discover our commitment to quality carpet and rug Washing in Dubai & Abu Dhabi. With expert care,<br> eco-friendly solutions, and years of experience, we ensure spotless results. <span style="font-size: 20px;">100 <img class="aed1"></span>
                    </p>

                    <ul class="floens-breadcrumb list-unstyled">
                        <li><i class="icon-home"></i> <a href="{{ url('/') }}">Home</a></li>
                        <li><span>About us</span></li>
                    </ul><!-- /.thm-breadcrumb list-unstyled -->
                </div><!-- /.container -->
            </section><!-- /.page-header -->



            <div class="container my-4">
                <div class="work-process__bg"
                    style="background-image: url('assets/frontened/images/backgrounds/work-process-bg-1.png');"></div>



                <h2 class="page-header__title text-black text-center mb-1 sec-title__title">Our Mission</h2>
                <p class="text-black text-center mt-2 mb-5">

                    At CarpetWashing, we believe that a clean carpet is more than just an aesthetic
                    luxury—it’s an essential part of a healthy and hygienic environment. Our mission is to
                    deliver exceptional CarpetWashing services, combining cutting-edge technology with
                    eco-friendly solutions to ensure deep, effective, and safe Washing for every client.

                </p>
                <h3 class="page-header__title text-black text-center mb-1 sec-title__title">Why Choose Carpet Cleaner?</h3>
                <ul class="text-left text-black mt-3">
                    <li><strong>Powerful Washing Technology –</strong> We use modern equipment for deep
                        Washing, making spotless carpets every time.</li>
                    <li><strong>Trained & Experienced Team – </strong>Our experts handle all carpet
                        types, from delicate Persian rugs to heavy duty office carpets.
                    </li>
                    <li><strong>Safe & Eco-Friendly Solutions – </strong>We use non toxic, pet and child
                        friendly products for a healthy living space.
                    </li>
                    <li><strong>Convenient Service –</strong> Choose on-site Washing or enjoy free
                        pickup and delivery for deep Washing at our facility.
                    </li>
                    <li><strong>Affordable & Transparent Pricing – </strong>No extra charges, just great
                        service at fair prices.
                    </li>
                    <li><strong>Satisfaction Guaranteed – </strong>We promise excellent results, or we
                        will make it right.
                    </li>
                </ul>
            </div>


            </section>
            <section class="work-process work-process--two section-space-two">
                <div class="work-process__bg"
                    style="background-image: url('assets/frontened/images/backgrounds/work-process-bg-1.png');"></div>
                <!-- /.work-process__bg -->
                <div class="work-process__container-top container">
                    <div class="sec-title sec-title--center">

                        <h6 class="sec-title__tagline">work process</h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title">Steps of Carpet Washing <br> </h3><!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->


                </div><!-- /.container -->
                <div class="work-process__container container">
                    <div class="row gutter-y-40">
                        <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                            <div class="work-process__item work-process__item--one">
                                <div class="work-process__image">
                                    <div class="work-process__image__inner">
                                        <img src="{{ asset('assets/frontened/images/all/user.png') }}" alt="Color Board">
                                    </div><!-- /.work-process__image__inner -->
                                </div><!-- /.work-process__image -->
                                <div class="work-process__content">
                                    <h4 class="work-process__title"> Booking & On-Site Inspection</h4>
                                    <!-- /.work-process__title -->
                                    <span class="work-process__step">step 01</span><!-- /.work-process__step -->
                                </div><!-- /.work-process__content -->
                            </div><!-- /.work-process__item -->
                        </div><!-- /.col-lg-3 col-sm-6 -->
                        <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                            <div class="work-process__item work-process__item--two">
                                <div class="work-process__image">
                                    <div class="work-process__image__inner">
                                        <img src="{{ asset('assets/frontened/images/all/serv1.png') }}" alt="Dimension">
                                    </div><!-- /.work-process__image__inner -->
                                </div><!-- /.work-process__image -->
                                <div class="work-process__content">
                                    <h4 class="work-process__title">Pre-Clean Preparation</h4><!-- /.work-process__title -->
                                    <span class="work-process__step">step 02</span><!-- /.work-process__step -->
                                </div><!-- /.work-process__content -->
                            </div><!-- /.work-process__item -->
                        </div><!-- /.col-lg-3 col-sm-6 -->
                        <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="400ms">
                            <div class="work-process__item work-process__item--three">
                                <div class="work-process__image">
                                    <div class="work-process__image__inner">
                                        <img src="{{ asset('assets/frontened/images/all/proc1.jpg') }}"
                                            alt="Installation">
                                    </div><!-- /.work-process__image__inner -->
                                </div><!-- /.work-process__image -->
                                <div class="work-process__content">
                                    <h4 class="work-process__title">Deep Washing / Extraction</h4>
                                    <!-- /.work-process__title -->
                                    <span class="work-process__step">step 03</span><!-- /.work-process__step -->
                                </div><!-- /.work-process__content -->
                            </div><!-- /.work-process__item -->
                        </div><!-- /.col-lg-3 col-sm-6 -->
                        <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="600ms">
                            <div class="work-process__item work-process__item--four">
                                <div class="work-process__image">
                                    <div class="work-process__image__inner">
                                        <img src="{{ asset('assets/frontened/images/all/sli-1 (3).jpeg') }}"
                                            alt="Finishing">
                                    </div><!-- /.work-process__image__inner -->
                                </div><!-- /.work-process__image -->
                                <div class="work-process__content">
                                    <h4 class="work-process__title">Digital Report & Feedback</h4>
                                    <!-- /.work-process__title -->
                                    <span class="work-process__step">step 04</span><!-- /.work-process__step -->
                                </div><!-- /.work-process__content -->
                            </div><!-- /.work-process__item -->
                        </div><!-- /.col-lg-3 col-sm-6 -->
                    </div><!-- /.row frontened/-->
                    <img src="{{ asset('assets/frontened/images/shapes/work-process-shape-1-3.png') }}"
                        alt="work-process-shape" class="work-process__shape-three">
                </div><!-- /.container -->
                <div class="work-process__shapes">
                    <img src="{{ asset('assets/frontened/images/shapes/work-process-shape-1-1.png') }}"
                        alt="work-process-shape" class="work-process__shape-one">
                    <img src="{{ asset('assets/frontened/images/shapes/work-process-shape-1-2.png') }}"
                        alt="work-process-shape" class="work-process__shape-two">
                </div><!-- /.work-process__shapes -->
            </section><!-- /.work-process section-space-two -->

            <section class="reliable-one @@extraClassName section-space-bottom">
                <div class="container">
                    <div class="row gutter-y-60">
                        <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                            <div class="reliable-one__images">
                                <div class="reliable-one__image">
                                    <img src="{{ asset('assets/frontened/images/all/sli-1 (1).jpeg') }}" alt="reliable"
                                        class="reliable-one__image__one">
                                    <div class="reliable-one__image__inner">
                                        <img src="{{ asset('assets/frontened/images/all/sli-1 (5).jpeg') }}" alt="reliable"
                                            class="reliable-one__image__two">
                                        <img src="{{ asset('assets/frontened/images/all/about1.jpg') }}" height="150px"
                                            alt="reliable" class="reliable-one__image__three">
                                    </div><!-- /.reliable-one__image__inner -->
                                    <div class="experience reliable-one__experience">
                                        <div class="experience__inner">
                                            <h3 class="experience__year"
                                                style="background-image: url('assets/frontened/images/shapes/reliable-shape-1-1.png');">
                                                9
                                            </h3>
                                            <!-- /.experience__year -->
                                            <p class="experience__text">years of <br> experience</p>
                                            <!-- /.experience__text -->
                                        </div><!-- /.experience__inner -->
                                    </div><!-- /.experience -->
                                </div><!-- /.reliable-one__image -->
                            </div><!-- /.reliable-one__images -->
                        </div><!-- /.col-lg-6 -->
                        <div class="col-lg-6">
                            <div class="reliable-one__content">
                                <div class="sec-title sec-title--border">

                                    <h3 class="sec-title__tagline">reliable</h3><!-- /.sec-title__tagline -->

                                    <h2 class="sec-title__title">We Provide Reliable Carpet Cleaning Services</h2>
                                    <!-- /.sec-title__title -->
                                </div><!-- /.sec-title -->


                                <p class="reliable-one__text">Our commitment goes beyond just washing carpets. We offer reliable cleaning support designed to meet the unique demands of your space, with results you can see and feel.</p><!-- /.reliable-one__text -->
                                <div class="row align-items-center gutter-y-30">
                                    <div class="col-lg-6 col-md-4 col-sm-6">
                                        <div class="reliable-one__info">
                                            <div class="reliable-one__info__icon">
                                                <span class="icon-smiley"></span>
                                            </div><!-- /.reliable-one__info__icon -->
                                            <div class="reliable-one__info__text">
                                                <h4 class="reliable-one__info__title">Happy customers</h4>
                                                <!-- /.reliable-one__info__title -->
                                                <h5 class="reliable-one__info__total">1M+</h5>
                                                <!-- /.reliable-one__info__total -->
                                            </div><!-- /.reliable-one__info__text -->
                                        </div><!-- /.reliable-one__info -->
                                    </div><!-- /.col-lg-6 col-md-4 col-sm-6 -->
                                    <div class="col-lg-6 col-md-4 col-sm-6">
                                        <div class="reliable-one__ratings">
                                            <h4 class="reliable-one__ratings__title">customers rating:</h4>
                                            <!-- /.reliable-one__ratings__title -->
                                            <div class="floens-ratings @@extraClassName">
                                                <span class="icon-star"></span>
                                                <span class="icon-star"></span>
                                                <span class="icon-star"></span>
                                                <span class="icon-star"></span>
                                                <span class="icon-star"></span>
                                            </div><!-- /.product-ratings -->
                                        </div><!-- /.eliable-one__ratings -->
                                    </div><!-- /.col-lg-6 col-md-4 col-sm-6 -->
                                </div><!-- /.row -->
                            </div><!-- /.reliable-one__content -->
                        </div><!-- /.col-lg-6 -->
                    </div><!-- /.row -->
                </div><!-- /.container -->
            </section><!-- /.reliable-one section-space-bottom -->

            <section class="team-one team-one--about section-space-two" id="team">
                <div class="team-one__bg" style="background-image: url('assets/images/backgrounds/team-bg-1-1.png');">
                </div><!-- /.team-one__bg -->
                <div class="container">
                    <div class="team-one__top">
                        <div class="row gutter-y-50 align-items-center">
                            <div class="col-lg-6">
                                <div class="sec-title @@extraClassName">

                                    <h6 class="sec-title__tagline">our team</h6><!-- /.sec-title__tagline -->

                                    <h3 class="sec-title__title">Meet our Best Team <br> Members</h3>
                                    <!-- /.sec-title__title -->
                                </div><!-- /.sec-title -->


                            </div><!-- /.col-lg-6 -->
                            <div class="col-lg-6">
                                <div class="team-one__top__right">
                                    <p class="team-one__top__text">Our team is made up of skilled, certified professionals
                                        who take pride in delivering exceptional CarpetWashing results. With a strong
                                        focus on quality, reliability, and customer satisfaction, we treat every space with
                                        the same care and attention as if it were our own. Friendly, experienced, and
                                        equipped with the latest technology — we’re here to make your carpets look their
                                        best.</p><!-- /.team-one__top__text -->
                                </div><!-- /.team-one__top__right -->
                            </div><!-- /.col-lg-6 -->


                        </div><!-- /.row -->
                    </div><!-- /.team-one__top -->


                </div><!-- /.team-one__carousel -->
        </div><!-- /.container -->
        </section><!-- /.team-one section-space-two -->




        </div><!-- /.page-wrapper -->



    </body>
@endsection
