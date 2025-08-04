@extends('layouts.app')
@section('title','Book Carpet Washing Dubai Services Online')
@section('description','Schedule your carpet & rug Washing service online in Dubai & Abu Dhabi. Quick booking, reliable service, and spotless results—reserve your appointment today!')
@section('og:title', 'Professional Carpet Washing Service in Dubai & Abu Dhabi')
@section('og:description','Schedule your carpet & rug Washing service online in Dubai & Abu Dhabi. Quick booking, reliable service, and spotless results—reserve your appointment today!')
@section('og:url', 'https://carpetwashing.ae/book-online')
@section('canonical', 'https://carpetwashing.ae/book-online')
@section('content')
    @if (session('message'))
        <script>
            setTimeout(function() {
                let msg = document.getElementById('msg');
                msg.style.display = 'none';
            }, 9000);
        </script>
    @endif
    <style>
        .form-one input[type=text],
        .form-one input[type=date],
        .form-one textarea {
            display: block;
            width: 100%;
            background-color: transparent;
            color: var(--floens-text, #7A736A);
            font-size: 14px;
            line-height: 1;
            font-weight: 500;
            border: none;
            outline: none;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--floens-border-color, #DED8D3);
            transition: all 300ms ease;
        }

        .page-header__title {
            font-size: 67px;
        }

        .tagify {
            width: 100%;
            padding: 5px 0px;
            outline: none;
            border: 1px solid #eee;
            background: #f4f4f4;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .tagify__input::before {
            content: attr(data-placeholder);
            color: #060606;
        }
        .image-fade-left {
  -webkit-mask-image: linear-gradient(to right, transparent, black);
  mask-image: linear-gradient(to right, transparent, black);
}
           img.aed{
    height:0.7em;
    width:auto;
    vertical-align: 0.01em;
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
                <div class="page-header__bg image-fade-left" style="background-image: url(assets/frontened/images/all/bg-2.jpg);">
                </div>
                <div class="container">
                    <h2 class="text-start text-white mt-4" style="font-size: 16px">Professional Carpet Washing</h2>
                    <h1 class="page-header__title text-start mb-1">Book Online</h1>
                    <p class="text-white text-start mt-2">
                        Our representative will contact you to confirm & schedule CarpetWashing services <br> at your 
                        convenience in Dubai & Abu Dhabi. <br>
                        Minimum Order is <span style="font-size: 20px;">100 <img class="aed1"></span>
                    </p>
                    <ul class="floens-breadcrumb list-unstyled mt-5">
                        <li><i class="icon-home"></i> <a href="{{ url('/') }}">Home</a></li>
                        <li><span>Bookings</span></li>
                    </ul>
                </div>
            </section>
         

            <section class="contact-one section-space">
                <div class="contact-one__bg"
                    style="background-image: url('assets/frontened/images/backgrounds/contact-bg-1.png');"></div>
                <!-- /.contact-one__bg -->
                <div class="container">
                    <div class="row gutter-y-40">
                        <div class="col-lg-4">
                            <div class="contact-one__content">
                                <div class="sec-title sec-title--border">

                                    <h6 class="sec-title__tagline">BOOKING</h6><!-- /.sec-title__tagline -->

                                    <h3 class="sec-title__title">Book Online & <br> Connect with Us</h3>
                                    <!-- /.sec-title__title -->
                                </div><!-- /.sec-title -->


                                <p class="contact-one__text">Welcome to CarpetWashing, the UAE’s premier CarpetWashing
                                    specialists!</p><!-- /.contact-one__text -->
                                <div class="contact-one__info wow fadeInUp" data-wow-duration="1500ms"
                                    data-wow-delay="00ms">
                                    <div class="contact-one__info__bg"
                                        style="background-image: url('assets/frontened/images/shapes/contact-info-bg.png');">
                                    </div><!-- /.contact-one__info__bg -->
                                    <div class="contact-one__info__content">
                                        <div class="contact-one__info__item">
                                            <div class="contact-one__info__item__inner">
                                                <div class="contact-one__info__icon">
                                                    <span class="icon-phone-call"></span>
                                                </div><!-- /.contact-one__info__icon -->
                                                <p class="contact-one__info__text"><a href="tel:+9100305640669">+971 52 541 2617</a></p><!-- /.contact-one__info__text -->
                                            </div><!-- /.contact-one__info__item__inner -->
                                        </div><!-- /.contact-one__info__item -->
                                        <div class="contact-one__info__item">
                                            <div class="contact-one__info__item__inner">
                                                <div class="contact-one__info__icon">
                                                    <span class="icon-paper-plane"></span>
                                                </div><!-- /.contact-one__info__icon -->
                                                <p class="contact-one__info__text"><a
                                                        href="mailto:needhelp@company.com">support@carpetwashing.ae</a></p>
                                                <!-- /.contact-one__info__text -->
                                            </div><!-- /.contact-one__info__item__inner -->
                                        </div><!-- /.contact-one__info__item -->
                                        <div class="contact-one__info__item">
                                            <div class="contact-one__info__item__inner">
                                                <div class="contact-one__info__icon">
                                                    <span class="icon-location"></span>
                                                </div><!-- /.contact-one__info__icon -->
                                                <address class="contact-one__info__text"><a
                                                        href="https://www.google.com/maps/@23.506657,90.3443647,7z?entry=ttu">UAE,
                                                        DUBAI
                                                        United Arab Emirates</a></address>
                                                <!-- /.contact-one__info__text -->
                                            </div><!-- /.contact-one__info__item__inner -->
                                        </div><!-- /.contact-one__info__item -->
                                    </div><!-- /.contact-one__info__content -->
                                    <img src="{{ asset('assets/frontened/images/shapes/contact-shape-1-1.png') }}"
                                        alt="contact image" class="contact-one__info__image">
                                </div><!-- /.contact-one__info -->
                            </div><!-- /.contact-one__content -->
                        </div><!-- /.col-xl-6 -->
                        <div class="col-lg-8">
                            <!-- Remove contact-form-validated for now -->
                            <div id="msg">
                                @if (session('message'))
                                    <div class="alert alert-success">
                                        {{ session('message') }}
                                    </div>
                                @endif

                            </div>
                            <form action="{{ route('booking.store') }}" method="POST"
                                class="contact-one__form form-one wow fadeInUp" data-wow-duration="1500ms"
                                data-wow-delay="200ms">
                                @csrf
                                <div class="contact-one__form__bg"
                                    style="background-image: url('assets/frontened/images/shapes/contact-info-form-bg.png');">
                                </div>
                                <div class="contact-one__form__top">
                                    <h2 class="contact-one__form__title">Licensed Carpet Washing Service is Just a Click
                                        Away!</h2>
                                </div>

                                <div class="form-one__group form-one__group--grid">

                                    <!-- Payment Method -->
                                    <div class="form-one__control form-one__control--full">
                                        <select name="payment_type" class="selectpicker" required>
                                            <option disabled selected>Select Payment Method</option>
                                            <option value="CashonDelivery">Cash On Delivery</option>
                                            <option value="Online">Online</option>
                                        </select>
                                    </div>

                                    <!-- Date & Time Slot -->
                                    <div class="form-one__control">
                                        <input type="date" name="date" placeholder="Select Date" required>
                                    </div>
                                    <div class="form-one__control">
                                        <select class="selectpicker" name="time_slot" id="time" required>
                                            <option value="" disabled selected>Select Time Slot</option>
                                            <option value="8am-11am">8am - 11am</option>
                                            <option value="12pm-3pm">12pm - 3pm</option>
                                            <option value="4pm-7pm">4pm - 7pm</option>
                                            <option value="8pm-11pm">8pm - 11pm</option>
                                        </select>
                                    </div>



                                    <div class="col-md-6  form-one__control" id="service-input-container">
                                        <div class="form-group">
                                            <input class="form-control selectpicker" id="service-selector"
                                                placeholder="Select Services" required>
                                            <input type="hidden" name="service_names" id="service-names">
                                        </div>
                                    </div>


                                    <div class="form-one__control">
                                        <input type="text" name="name" placeholder="Enter your name" required>
                                    </div>

                                    <!-- Email & Phone -->
                                    <div class="form-one__control">
                                        <input type="email" name="email" placeholder="Enter Email" required>
                                    </div>
                                    <div class="form-one__control">
                                        <input type="text" name="phone" placeholder="Enter Phone" required>
                                    </div>

                                    <!-- Address -->
                                    <div class="form-one__control form-one__control--full">
                                        <input type="text" name="address" placeholder="Address" required>
                                    </div>

                                    <!-- Message -->
                                    <div class="form-one__control form-one__control--mesgae form-one__control--full">
                                        <textarea name="message" placeholder="Enter Message"></textarea>
                                    </div>

                                    <!-- Submit -->
                                    <div class="form-one__control form-one__control--full">
                                        <button type="submit" class="floens-btn">
                                            <span>SEND REQUEST</span>
                                            <i class="icon-right-arrow"></i>
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>

                    </div><!-- /.row -->
                </div><!-- /.container -->

            </section><!-- /.contact-one section-space -->


        </div><!-- /.page-wrapper -->




    </body>
@endsection


@section('script')
    <script>
        // Decode HTML entities in service names
        function decodeHtmlEntities(str) {
            var txt = document.createElement("textarea");
            txt.innerHTML = str;
            return txt.value;
        }

        document.addEventListener("DOMContentLoaded", function() {
            // 1) Grab your elements
            var input = document.getElementById("service-selector");
            var container = document.getElementById("service-input-container");
            var hiddenInput = document.getElementById("service-names");

            // 2) Fetch services from the database
            var services = [
                @foreach ($services as $service)
                    {
                        value: decodeHtmlEntities(
                            "{{ $service->name }}"), // Assuming 'name' is the column holding service names
                        name: decodeHtmlEntities("{{ $service->name }}")
                    },
                @endforeach
            ];

            // 3) Initialize Tagify with your whitelist (the services)
            var tagify = new Tagify(input, {
                enforceWhitelist: true,
                whitelist: services,
                dropdown: {
                    enabled: 0, // This disables the dropdown
                    closeOnSelect: false
                }
            });

            // 4) When the selection changes, store JSON in the hidden input
            tagify.on('change', function() {
                var selectedNames = tagify.value.map(item => item.value);
                hiddenInput.value = JSON.stringify(selectedNames); // Store it as a JSON array
            });

            // 5) Toggle container width based on the number of tags
            tagify.on('add', function() {
                if (tagify.value.length >= 2) {
                    container.classList.remove('col-md-6');
                    container.classList.add('col-12');
                } else {
                    container.classList.remove('col-12');
                    container.classList.add('col-md-6');
                }
            });
        });
    </script>

    <!-- Flatpickr initialization remains unchanged -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function formatDateToISOString(date) {
                const localDate = new Date(date.getTime() + date.getTimezoneOffset() * 60000);
                return localDate.toISOString().split('T')[0];
            }

            flatpickr("#datepicker", {
                dateFormat: "Y-m-d",
                minDate: "today", // Disable past dates
                onReady: function(selectedDates, dateStr, instance) {
                    const calendar = instance.calendarContainer;
                    calendar.classList.add('custom-calendar'); // Custom styles for the calendar

                    // Custom styles
                    const style = document.createElement('style');
                    style.innerHTML = `
                        .custom-calendar .flatpickr-day.selected {
                            background-color: #54B963;
                            color: white;
                        }
                        .custom-calendar .flatpickr-day:hover {
                            background-color: lightgreen;
                        }
                    `;
                    document.head.appendChild(style);
                }
            });
        });
    </script>
@endsection
