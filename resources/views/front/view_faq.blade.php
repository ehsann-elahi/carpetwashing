@extends('layouts.app')
@section('title', 'Carpet Washing FAQs - Get Answers to Your Questions')
@section('description',
'Find answers to common carpet & rug Washing questions. Learn about our process, pricing,
eco-friendly products, and service areas in Dubai & Abu Dhabi.')
@section('og:title', 'Carpet Washing FAQs - Get Answers to Your Questions')
@section('og:description',
'Find answers to common carpet & rug Washing questions. Learn about our process, pricing,
eco-friendly products, and service areas in Dubai & Abu Dhabi.')
@section('og:url', 'https://carpetwashing.ae/faq/')
@section('canonical', rtrim(url()->current(), '/') . '/')
@section('content')

<style>
    .image-fade-left {
        -webkit-mask-image: linear-gradient(to right, transparent, black);
        mask-image: linear-gradient(to right, transparent, black);
    }

    img.aed {
        height: 0.8em;
        width: auto;
        vertical-align: 0.7em;
        content: url("data:image/svg+xml; base64,PHN2ZyB2ZXJzaW9uPSIxLjIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgdmlld0JveD0iMCAwIDEwMDAgODcwIiB3aWR0aD0iMTAwMCIgaGVpZ2h0PSI4NzAiPgoJPHRpdGxlPkxheWVyIGNvcHk8L3RpdGxlPgoJPHN0eWxlPgoJCS5zMCB7IGZpbGw6ICMwMDAwMDAgfSAKCTwvc3R5bGU+Cgk8cGF0aCBpZD0iTGF5ZXIgY29weSIgY2xhc3M9InMwIiBkPSJtODguMyAxYzAuNCAwLjYgMi42IDMuMyA0LjcgNS45IDE1LjMgMTguMiAyNi44IDQ3LjggMzMgODUuMSA0LjEgMjQuNSA0LjMgMzIuMiA0LjMgMTI1LjZ2ODdoLTQxLjhjLTM4LjIgMC00Mi42LTAuMi01MC4xLTEuNy0xMS44LTIuNS0yNC05LjItMzIuMi0xNy44LTYuNS02LjktNi4zLTcuMy01LjkgMTMuNiAwLjUgMTcuMyAwLjcgMTkuMiAzLjIgMjguNiA0IDE0LjkgOS41IDI2IDE3LjggMzUuOSAxMS4zIDEzLjYgMjIuOCAyMS4yIDM5LjIgMjYuMyAzLjUgMSAxMC45IDEuNCAzNy4xIDEuNmwzMi43IDAuNXY0My4zIDQzLjRsLTQ2LjEtMC4zLTQ2LjMtMC4zLTgtMy4yYy05LjUtMy44LTEzLjgtNi42LTIzLjEtMTQuOWwtNi44LTYuMSAwLjQgMTkuMWMwLjUgMTcuNyAwLjYgMTkuNyAzLjEgMjguNyA4LjcgMzEuOCAyOS43IDU0LjUgNTcuNCA2MS45IDYuOSAxLjkgOS42IDIgMzguNSAyLjRsMzAuOSAwLjR2ODkuNmMwIDU0LjEtMC4zIDk0LTAuOCAxMDAuOC0wLjUgNi4yLTIuMSAxNy44LTMuNSAyNS45LTYuNSAzNy4zLTE4LjIgNjUuNC0zNSA4My42bC0zLjQgMy43aDE2OS4xYzEwMS4xIDAgMTc2LjctMC40IDE4Ny44LTAuOSAxOS41LTEgNjMtNS4zIDcyLjgtNy40IDMuMS0wLjYgOC45LTEuNSAxMi43LTIuMSA4LjEtMS4yIDIxLjUtNCA0MC44LTguOSAyNy4yLTYuOCA1Mi0xNS4zIDc2LjMtMjYuMSA3LjYtMy40IDI5LjQtMTQuNSAzNS4yLTE4IDMuMS0xLjggNi44LTQgOC4yLTQuNyAzLjktMi4xIDEwLjQtNi4zIDE5LjktMTMuMSA0LjctMy40IDkuNC02LjcgMTAuNC03LjQgNC4yLTIuOCAxOC43LTE0LjkgMjUuMy0yMSAyNS4xLTIzLjEgNDYuMS00OC44IDYyLjQtNzYuMyAyLjMtNCA1LjMtOSA2LjYtMTEuMSAzLjMtNS42IDE2LjktMzMuNiAxOC4yLTM3LjggMC42LTEuOSAxLjQtMy45IDEuOC00LjMgMi42LTMuNCAxNy42LTUwLjYgMTkuNC02MC45IDAuNi0zLjMgMC45LTMuOCAzLjQtNC4zIDEuNi0wLjMgMjQuOS0wLjMgNTEuOC0wLjEgNTMuOCAwLjQgNTMuOCAwLjQgNjUuNyA1LjkgNi43IDMuMSA4LjcgNC41IDE2LjEgMTEuMiA5LjcgOC43IDguOCAxMC4xIDguMi0xMS43LTAuNC0xMi44LTAuOS0yMC43LTEuOC0yMy45LTMuNC0xMi4zLTQuMi0xNC45LTcuMi0yMS4xLTkuOC0yMS40LTI2LjItMzYuNy00Ny4yLTQ0bC04LjItMy0zMy40LTAuNC0zMy4zLTAuNSAwLjQtMTEuN2MwLjQtMTUuNCAwLjQtNDUuOS0wLjEtNjEuNmwtMC40LTEyLjYgNDQuNi0wLjJjMzguMi0wLjIgNDUuMyAwIDQ5LjUgMS4xIDEyLjYgMy41IDIxLjEgOC4zIDMxLjUgMTcuOGw1LjggNS40di0xNC44YzAtMTcuNi0wLjktMjUuNC00LjUtMzctNy4xLTIzLjUtMjEuMS00MS00MS4xLTUxLjgtMTMtNy0xMy44LTcuMi01OC41LTcuNS0yNi4yLTAuMi0zOS45LTAuNi00MC42LTEuMi0wLjYtMC42LTEuMS0xLjYtMS4xLTIuNCAwLTAuOC0xLjUtNy4xLTMuNS0xMy45LTIzLjQtODIuNy02Ny4xLTE0OC40LTEzMS0xOTcuMS04LjctNi43LTMwLTIwLjgtMzguNi0yNS42LTMuMy0xLjktNi45LTMuOS03LjgtNC41LTQuMi0yLjMtMjguMy0xNC4xLTM0LjMtMTYuNi0zLjYtMS42LTguMy0zLjYtMTAuNC00LjQtMzUuMy0xNS4zLTk0LjUtMjkuOC0xMzkuNy0zNC4zLTcuNC0wLjctMTcuMi0xLjgtMjEuNy0yLjItMjAuNC0yLjMtNDguNy0yLjYtMjA5LjQtMi42LTEzNS44IDAtMTY5LjkgMC4zLTE2OS40IDF6bTMzMC43IDQzLjNjMzMuOCAyIDU0LjYgNC42IDc4LjkgMTAuNSA3NC4yIDE3LjYgMTI2LjQgNTQuOCAxNjQuMyAxMTcgMy41IDUuOCAxOC4zIDM2IDIwLjUgNDIuMSAxMC41IDI4LjMgMTUuNiA0NS4xIDIwLjEgNjcuMyAxLjEgNS40IDIuNiAxMi42IDMuMyAxNiAwLjcgMy4zIDEgNi40IDAuNyA2LjctMC41IDAuNC0xMDAuOSAwLjYtMjIzLjMgMC41bC0yMjIuNS0wLjItMC4zLTEyOC41Yy0wLjEtNzAuNiAwLTEyOS4zIDAuMy0xMzAuNGwwLjQtMS45aDcxLjFjMzkgMCA3OCAwLjQgODYuNSAwLjl6bTI5Ny41IDM1MC4zYzAuNyA0LjMgMC43IDc3LjMgMCA4MC45bC0wLjYgMi43LTIyNy41LTAuMi0yMjcuNC0wLjMtMC4yLTQyLjRjLTAuMi0yMy4zIDAtNDIuNyAwLjItNDMuMSAwLjMtMC41IDk3LjItMC44IDIyNy43LTAuOGgyMjcuMnptLTEwLjIgMTcxLjdjMC41IDEuNS0xLjkgMTMuOC02LjggMzMuOC01LjYgMjIuNS0xMy4yIDQ1LjItMjAuOSA2Mi0zLjggOC42LTEzLjMgMjcuMi0xNS42IDMwLjctMS4xIDEuNi00LjMgNi43LTcuMSAxMS4yLTE4IDI4LjItNDMuNyA1My45LTczIDcyLjktMTAuNyA2LjgtMzIuNyAxOC40LTM4LjYgMjAuMi0xLjIgMC4zLTIuNSAwLjktMyAxLjMtMC43IDAuNi05LjggNC0yMC40IDcuOC0xOS41IDYuOS01Ni42IDE0LjQtODYuNCAxNy41LTE5LjMgMS45LTIyLjQgMi05Ni43IDJoLTc2Ljl2LTEyOS43LTEyOS44bDIyMC45LTAuNGMxMjEuNS0wLjIgMjIxLjYtMC41IDIyMi40LTAuNyAwLjktMC4xIDEuOCAwLjUgMi4xIDEuMnoiLz4KPC9zdmc+");
    }

    img.aed1 {
        height: 0.8em;
        width: auto;
        vertical-align: 0.01em;
        filter: invert(1);
        content: url("data:image/svg+xml; base64,PHN2ZyB2ZXJzaW9uPSIxLjIiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgdmlld0JveD0iMCAwIDEwMDAgODcwIiB3aWR0aD0iMTAwMCIgaGVpZ2h0PSI4NzAiPgoJPHRpdGxlPkxheWVyIGNvcHk8L3RpdGxlPgoJPHN0eWxlPgoJCS5zMCB7IGZpbGw6ICMwMDAwMDAgfSAKCTwvc3R5bGU+Cgk8cGF0aCBpZD0iTGF5ZXIgY29weSIgY2xhc3M9InMwIiBkPSJtODguMyAxYzAuNCAwLjYgMi42IDMuMyA0LjcgNS45IDE1LjMgMTguMiAyNi44IDQ3LjggMzMgODUuMSA0LjEgMjQuNSA0LjMgMzIuMiA0LjMgMTI1LjZ2ODdoLTQxLjhjLTM4LjIgMC00Mi42LTAuMi01MC4xLTEuNy0xMS44LTIuNS0yNC05LjItMzIuMi0xNy44LTYuNS02LjktNi4zLTcuMy01LjkgMTMuNiAwLjUgMTcuMyAwLjcgMTkuMiAzLjIgMjguNiA0IDE0LjkgOS41IDI2IDE3LjggMzUuOSAxMS4zIDEzLjYgMjIuOCAyMS4yIDM5LjIgMjYuMyAzLjUgMSAxMC45IDEuNCAzNy4xIDEuNmwzMi43IDAuNXY0My4zIDQzLjRsLTQ2LjEtMC4zLTQ2LjMtMC4zLTgtMy4yYy05LjUtMy44LTEzLjgtNi42LTIzLjEtMTQuOWwtNi44LTYuMSAwLjQgMTkuMWMwLjUgMTcuNyAwLjYgMTkuNyAzLjEgMjguNyA4LjcgMzEuOCAyOS43IDU0LjUgNTcuNCA2MS45IDYuOSAxLjkgOS42IDIgMzguNSAyLjRsMzAuOSAwLjR2ODkuNmMwIDU0LjEtMC4zIDk0LTAuOCAxMDAuOC0wLjUgNi4yLTIuMSAxNy44LTMuNSAyNS45LTYuNSAzNy4zLTE4LjIgNjUuNC0zNSA4My42bC0zLjQgMy43aDE2OS4xYzEwMS4xIDAgMTc2LjctMC40IDE4Ny44LTAuOSAxOS41LTEgNjMtNS4zIDcyLjgtNy40IDMuMS0wLjYgOC45LTEuNSAxMi43LTIuMSA4LjEtMS4yIDIxLjUtNCA0MC44LTguOSAyNy4yLTYuOCA1Mi0xNS4zIDc2LjMtMjYuMSA3LjYtMy40IDI5LjQtMTQuNSAzNS4yLTE4IDMuMS0xLjggNi44LTQgOC4yLTQuNyAzLjktMi4xIDEwLjQtNi4zIDE5LjktMTMuMSA0LjctMy40IDkuNC02LjcgMTAuNC03LjQgNC4yLTIuOCAxOC43LTE0LjkgMjUuMy0yMSAyNS4xLTIzLjEgNDYuMS00OC44IDYyLjQtNzYuMyAyLjMtNCA1LjMtOSA2LjYtMTEuMSAzLjMtNS42IDE2LjktMzMuNiAxOC4yLTM3LjggMC42LTEuOSAxLjQtMy45IDEuOC00LjMgMi42LTMuNCAxNy42LTUwLjYgMTkuNC02MC45IDAuNi0zLjMgMC45LTMuOCAzLjQtNC4zIDEuNi0wLjMgMjQuOS0wLjMgNTEuOC0wLjEgNTMuOCAwLjQgNTMuOCAwLjQgNjUuNyA1LjkgNi43IDMuMSA4LjcgNC41IDE2LjEgMTEuMiA5LjcgOC43IDguOCAxMC4xIDguMi0xMS43LTAuNC0xMi44LTAuOS0yMC43LTEuOC0yMy45LTMuNC0xMi4zLTQuMi0xNC45LTcuMi0yMS4xLTkuOC0yMS40LTI2LjItMzYuNy00Ny4yLTQ0bC04LjItMy0zMy40LTAuNC0zMy4zLTAuNSAwLjQtMTEuN2MwLjQtMTUuNCAwLjQtNDUuOS0wLjEtNjEuNmwtMC40LTEyLjYgNDQuNi0wLjJjMzguMi0wLjIgNDUuMyAwIDQ5LjUgMS4xIDEyLjYgMy41IDIxLjEgOC4zIDMxLjUgMTcuOGw1LjggNS40di0xNC44YzAtMTcuNi0wLjktMjUuNC00LjUtMzctNy4xLTIzLjUtMjEuMS00MS00MS4xLTUxLjgtMTMtNy0xMy44LTcuMi01OC41LTcuNS0yNi4yLTAuMi0zOS45LTAuNi00MC42LTEuMi0wLjYtMC42LTEuMS0xLjYtMS4xLTIuNCAwLTAuOC0xLjUtNy4xLTMuNS0xMy45LTIzLjQtODIuNy02Ny4xLTE0OC40LTEzMS0xOTcuMS04LjctNi43LTMwLTIwLjgtMzguNi0yNS42LTMuMy0xLjktNi45LTMuOS03LjgtNC41LTQuMi0yLjMtMjguMy0xNC4xLTM0LjMtMTYuNi0zLjYtMS42LTguMy0zLjYtMTAuNC00LjQtMzUuMy0xNS4zLTk0LjUtMjkuOC0xMzkuNy0zNC4zLTcuNC0wLjctMTcuMi0xLjgtMjEuNy0yLjItMjAuNC0yLjMtNDguNy0yLjYtMjA5LjQtMi42LTEzNS44IDAtMTY5LjkgMC4zLTE2OS40IDF6bTMzMC43IDQzLjNjMzMuOCAyIDU0LjYgNC42IDc4LjkgMTAuNSA3NC4yIDE3LjYgMTI2LjQgNTQuOCAxNjQuMyAxMTcgMy41IDUuOCAxOC4zIDM2IDIwLjUgNDIuMSAxMC41IDI4LjMgMTUuNiA0NS4xIDIwLjEgNjcuMyAxLjEgNS40IDIuNiAxMi42IDMuMyAxNiAwLjcgMy4zIDEgNi40IDAuNyA2LjctMC41IDAuNC0xMDAuOSAwLjYtMjIzLjMgMC41bC0yMjIuNS0wLjItMC4zLTEyOC41Yy0wLjEtNzAuNiAwLTEyOS4zIDAuMy0xMzAuNGwwLjQtMS45aDcxLjFjMzkgMCA3OCAwLjQgODYuNSAwLjl6bTI5Ny41IDM1MC4zYzAuNyA0LjMgMC43IDc3LjMgMCA4MC45bC0wLjYgMi43LTIyNy41LTAuMi0yMjcuNC0wLjMtMC4yLTQyLjRjLTAuMi0yMy4zIDAtNDIuNyAwLjItNDMuMSAwLjMtMC41IDk3LjItMC44IDIyNy43LTAuOGgyMjcuMnptLTEwLjIgMTcxLjdjMC41IDEuNS0xLjkgMTMuOC02LjggMzMuOC01LjYgMjIuNS0xMy4yIDQ1LjItMjAuOSA2Mi0zLjggOC42LTEzLjMgMjcuMi0xNS42IDMwLjctMS4xIDEuNi00LjMgNi43LTcuMSAxMS4yLTE4IDI4LjItNDMuNyA1My45LTczIDcyLjktMTAuNyA2LjgtMzIuNyAxOC40LTM4LjYgMjAuMi0xLjIgMC4zLTIuNSAwLjktMyAxLjMtMC43IDAuNi05LjggNC0yMC40IDcuOC0xOS41IDYuOS01Ni42IDE0LjQtODYuNCAxNy41LTE5LjMgMS45LTIyLjQgMi05Ni43IDJoLTc2Ljl2LTEyOS43LTEyOS44bDIyMC45LTAuNGMxMjEuNS0wLjIgMjIxLjYtMC41IDIyMi40LTAuNyAwLjktMC4xIDEuOCAwLjUgMi4xIDEuMnoiLz4KPC9zdmc+");
    }
</style>



        <section class="page-header">

            <div class="page-header__bg image-fade-left"
                style="background-image: url('assets/frontened/images/all/carpet-washing-dubai.webp');"></div>
            <!-- /.page-header__bg -->
            <div class="container">
                <h2 class="text-start text-white mt-4" style="font-size: 16px">Professional Carpet Washing</h2>
                <h1 class="page-header__title text-start mb-1">FAQ's</h1>
                <p class="text-white text-start mt-2">
                    Professional CarpetWashing removes deep set dirt allergens and bacteria that home methods often miss. <br> It also helps extend the life and look of your carpet by using the right equipment and techniques.
                </p>

                <ul class="floens-breadcrumb list-unstyled">
                    <li><i class="icon-home"></i> <a href="{{url('/')}}">Home</a></li>
                    <li><span>FAQ's</span></li>
                </ul><!-- /.thm-breadcrumb list-unstyled -->
            </div><!-- /.container -->
        </section><!-- /.page-header -->


        <section class="faq-page-search">
            <div class="container">
                <div class="faq-page-search__inner wow fadeInUp" data-wow-duration="1500ms">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="sec-title sec-title--center">
                                <h3 class="sec-title__title">Search Your Questions Queries Here</h3>
                                <p>Not finding what you're looking for? Try searching for your questions below.</p>
                            </div><!-- /.sec-title -->

                            <form action="#" class="faq-page-search__form">
                                <input type="text" id="faq-search-input" placeholder="Search Here..." />
                                <button type="submit" class="faq-page-search__form__btn" aria-label="search submit">
                                    <span class="icon-search"></span>
                                </button>
                            </form><!-- /.faq-page-search__form -->
                        </div><!-- /.col-lg-12 -->
                    </div><!-- /.row -->
                </div><!-- /.faq-page-search__inner -->
            </div><!-- /.container -->
        </section><!-- /.faq-page-search -->

        <section class="faq-page section-space">
            <div class="container">
                <h2 class="page-header__title text-black text-center">Frequently Asked Questions</h2>
                <p class="text-black text-center mb-5">
                    Free carpet pickup & delivery available across most areas of Dubai & Abu Dhabi.
                </p>

                <div class="row gutter-y-60">

                    <!-- LEFT COLUMN -->
                    <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                        <div class="faq-accordion floens-accordion" data-grp-name="floens-accordion">

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>
                                        What carpet cleaning services do you offer?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            We provide complete professional carpet cleaning services including deep washing,
                                            stain & spot removal, odor elimination, sanitization, carpet protection, rug washing,
                                            and luxury carpet care across Dubai and Abu Dhabi.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>
                                        How can I book carpet cleaning in Dubai?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            Booking is quick and easy. Contact us via WhatsApp or phone, or submit the online form.
                                            Share your location and carpet photos, and we’ll schedule pickup immediately.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion active">
                                <div class="accordion-title">
                                    <h4>
                                        Do you offer free pickup and delivery?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            Yes. We offer free pickup and delivery across most parts of Dubai and Abu Dhabi, so
                                            you don’t have to worry about transporting heavy carpets.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>
                                        How long does the carpet cleaning process take?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            Most carpets are cleaned, dried, and returned within 24–48 hours, depending on carpet
                                            type, thickness, and drying conditions.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>
                                        Can you remove tough stains and bad odors?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            Absolutely. We specialize in removing coffee, food, wine, pet stains, and stubborn
                                            odors using professional stain treatment and deodorizing solutions.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms" data-wow-delay="200ms">
                        <div class="faq-accordion floens-accordion" data-grp-name="floens-accordion">

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>
                                        Are your cleaning products safe for kids and pets?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            Yes. We use eco-friendly, non-toxic cleaning products that are completely safe for
                                            children, pets, and allergy-sensitive households.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>
                                        What types of carpets do you clean?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            We clean all carpet types including Persian rugs, Turkish rugs, wool, silk,
                                            machine-made carpets, office carpets, and delicate luxury rugs.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion active">
                                <div class="accordion-title">
                                    <h4>
                                        How much does carpet cleaning cost in Dubai?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            Pricing depends on carpet size, fabric, and condition. For a fast and accurate quote,
                                            simply send us a carpet photo on WhatsApp.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>
                                        Why choose professional carpet cleaning?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            Professional cleaning removes deep-seated dirt, allergens, and bacteria that DIY
                                            methods miss — improving indoor air quality and extending carpet life.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="accordion">
                                <div class="accordion-title">
                                    <h4>
                                        Do you offer same-day carpet cleaning?
                                        <span class="accordion-title__icon"></span>
                                    </h4>
                                </div>
                                <div class="accordion-content">
                                    <div class="inner">
                                        <p>
                                            Yes. Same-day pickup and cleaning is available in selected areas, subject to team
                                            availability.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>



@endsection