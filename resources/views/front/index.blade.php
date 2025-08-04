@extends('layouts.app')
@section('title', 'Best Carpet Washing Service in Dubai & Abu Dhabi')
@section('description',
'We are a professional carpetWashing company that offers both residential and commercial
Washing at affordable rates. Free pickup &amp; delivery in Dubai & Abu Dhabi.')
@section('og:title', 'Professional Carpet Washing Service in Dubai & Abu Dhabi')
@section('og:description',
'We are a professional carpet Washing company that offers both residential and commercial
Washing at affordable rates. Free pickup &amp; delivery in Dubai & Abu Dhabi.')
@section('og:url', 'https://carpetwashing.ae')
@section('canonical', 'https://carpetwashing.ae/')
@section('content')
@include('layouts.sidebar')
<style>
    .product__item {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        background-color: #fff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        /* ensures equal height */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product__item:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.1);
    }

    .product__item__image img {
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        width: 100%;
        height: 220px;
        object-fit: cover;
    }

    .product__item__content {
        padding: 25px;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }


    .service-card {
        height: 610px;
        /* Set your desired fixed height */
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        box-sizing: border-box;
    }


    .service-card__image img {
        height: 150px;
        object-fit: cover;
        width: 100%;
    }

    .service-card__content {
        flex-grow: 1;
        padding: 15px;
        overflow: hidden;
    }

    .logooo .sec-title__tagline::before,
    .logooo .sec-title__tagline::after {
        display: none !important;
    }

    .partners-static-wrapper {
        background-color: #F9F9F9;
        padding: 20px 0;
        text-align: center;
        border-top: 1px solid #E5E5E5;
        border-bottom: 1px solid #E5E5E5;
    }

    .partners-static-track {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 30px;
        max-width: 1200px;
        margin: auto;
    }

    .partner-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        height: 100px;
        width: 180px;
        transition: transform 0.3s ease;
    }

    .partner-logo:hover {
        transform: scale(1.05);
    }

    .partner-logo img {
        max-height: 80px;
        max-width: 100%;
        object-fit: contain;
    }

    /* Curtain Laundry Custom Logo */
    .custom-logo {
        text-decoration: none;
        flex-direction: row;
        gap: 10px;
        text-align: left;
    }

    .custom-logo:hover {
        text-decoration: none;
    }

    .custom-logo:hover {
        text-decoration: none;
    }

    .logo-text {
        line-height: 1.2;
        font-weight: bold;
    }

    .logo-text .green {
        color: #54B963;
        font-size: 20px;
    }

    .logo-text .black {
        color: #000;
        font-size: 20px;
    }

    .logo-icon i.green-icon {
        color: #54B963;
        font-size: 40px;
    }

    /* Responsive: Tablets and below */
    @media (max-width: 768px) {
        .partner-logo {
            width: 150px;
            height: 90px;
        }

        .logo-text .green,
        .logo-text .black {
            font-size: 18px;
        }

        .logo-icon i.green-icon {
            font-size: 36px;
        }
    }

    /* Responsive: Mobile screens */
    @media (max-width: 480px) {
        .partner-logo {
            width: 120px;
            height: 80px;
            flex-direction: column;
        }

        .custom-logo {
            flex-direction: column;
            text-align: center;
        }

        .logo-icon i.green-icon {
            margin-top: 5px;
        }

        .logo-text .green,
        .logo-text .black {
            font-size: 16px;
        }

        .logo-icon i.green-icon {
            font-size: 32px;
        }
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
<div class="custom-cursor__cursor"></div>
<div class="custom-cursor__cursor-two"></div>

<div class="preloader">
    <div class="preloader__image" style="background-image: url(assets/frontened/images/loader.png);"></div>
</div>
<!-- /.preloader -->
<div class="page-wrapper">
    <!-- about Start -->
    <section class="about-one section-space" id="about">
        <div class="container">
            <div class="row gutter-y-60">
                <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <div class="about-one__image-grid">
                        <div class="about-one__image">
                            <img src="{{ asset('assets/frontened/images/all/sli-1 (2).jpeg') }}" alt="about"
                                class="about-one__image__one">
                            <img src="{{ asset('assets/frontened/images/all/sli-1 (1).jpeg') }}" alt="about"
                                class="about-one__image__two">
                        </div><!-- /.about-one__image -->
                        <div class="about-one__image mt-5">
                            <img src="{{ asset('assets/frontened/images/all/about1.jpg') }}" alt="about"
                                class="about-one__image__three">
                        </div><!-- /.about-one__image -->
                        <div class="about-one__circle-text">
                            <div class="about-one__circle-text__bg"
                                style="background-image: url('assets/frontened/images/resources/about-award-bg.jpg');">
                            </div>
                            <img src="{{ asset('assets/frontened/images/resources/about-award-symbol.png') }}"
                                alt="award-symbole" class="about-one__circle-text__image">
                            <div class="about-one__curved-circle curved-circle">
                                <!-- curved-circle start-->
                                <div class="about-one__curved-circle__item curved-circle__item"
                                    data-circle-text-options='{
                         "radius": 84,
                         "forceWidth": true,
                         "forceHeight": true}'>
                                    carpet Washing company
                                </div>
                            </div><!-- curved-circle end-->
                        </div><!-- /.about-one__circle-text -->
                    </div><!-- /.about-one__image-grid -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6">
                    <div class="about-one__content">
                        <div class="sec-title sec-title--border">

                            <h2 class="sec-title__tagline">about us</h2><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">UAE's First Industrial Carpet Solutions Provider</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                        <div class="about-one__content__text wow fadeInUp" data-wow-duration="1500ms"
                            data-wow-delay="00ms">
                            <h3 class="about-one__text-title">We’re providing the best quality Services in Dubai & Abu Dhabi.</h3>
                            <!-- /.about-one__text-title -->
                            <p class="main-slider__text">At our CarpetWashing we use advanvce machines and
                                modern
                                techniques to deliver deep, thorough results. Our professional team handles all types of rugs, including Persian and handwoven carpets.
                                Our cleaning methods are gentle yet effective, leaving your carpets fresh, clean.</p>
                            <!-- /.about-one__text -->
                        </div><!-- /.about-one__content__text -->
                        <div class="row about-one__inner-row gutter-y-40">
                            <div class="col-xl-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                                <div class="about-one__service about-one__service--one">
                                    <div class="about-one__service__icon">
                                        <i class="fas fa-broom"></i>
                                    </div><!-- /.about-one__service__icon -->
                                    <div class="about-one__service__content">
                                        <h3 class="about-one__service__title">Deep Carpet Washing</h3>
                                        <!-- /.about-one__service__title -->
                                        <p class="about-one__service__text">Dust, germs, and problems with allergies are
                                            no more!</p>
                                        <!-- /.about-one__service__text -->
                                    </div><!-- /.about-one__service__content -->
                                </div><!-- /.about-one__service -->
                            </div><!-- /.col-xl-6 -->
                            <div class="col-xl-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                                <div class="about-one__service about-one__service--two">
                                    <div class="about-one__service__icon">
                                        <i class="fas fa-soap"></i>
                                    </div><!-- /.about-one__service__icon -->
                                    <div class="about-one__service__content">
                                        <h3 class="about-one__service__title">Carpet Cleaner
                                            Stain & Spot Removal</h3>
                                        <!-- /.about-one__service__title -->
                                        <p class="about-one__service__text">Have a stubborn stain? No issue! </p>
                                        <!-- /.about-one__service__text -->
                                    </div><!-- /.about-one__service__content -->
                                </div><!-- /.about-one__service -->
                            </div><!-- /.col-xl-6 -->
                        </div><!-- /.row -->

                    </div><!-- /.about-one__content -->
                </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
        </div><!-- /.container -->

    </section><!-- /.about-one section-space -->
    <!-- about End -->

    <!-- services start -->
    <section class="services-one">
        <div class="services-one__bg"
            style="background-image: url(assets/frontened/images/backgrounds/services-bg-1.png);"></div>
        <!-- /.services-one__bg -->
        <div class="container">
            <div class="services-one__top">
                <div class="row gutter-y-50 align-items-center">
                    <div class="col-lg-7 col-md-10">
                        <div class="sec-title @@extraClassName">

                            <h6 class="sec-title__tagline">services</h6><!-- /.sec-title__tagline -->

                            <h3 class="sec-title__title">We Provides Best Carpet Washing Services in Dubai</h3>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                    </div><!-- /.col-lg-7 -->
                    <div class="col-lg-5">
                        <div class="services-one__top__button">
                            <a href="{{ route('price') }}" class="floens-btn services-one__top__btn">
                                <span>view all</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.floens-btn services-one__top__btn -->
                        </div><!-- /.services-one__top__button -->
                    </div><!-- /.col-lg-5 -->
                </div><!-- /.row -->
            </div><!-- /.services-one__top -->
        </div><!-- /.container -->
        <div class="container-fluid services-one__container">
            <div class="services-one__carousel floens-owl__carousel floens-owl__carousel--basic-nav owl-carousel owl-theme"
                data-owl-options='{
			"items": 1,
			"margin": 0,
			"loop": true,
			"smartSpeed": 700,
			"stagePadding": 100,
			"nav": false,
			"navText": ["<span class=\"icon-slide-left-arrow\"></span>","<span class=\"icon-slide-right-arrow\"></span>"],
			"dots": false,
			"autoplay": 600,
			"responsive":{
                "0":{
                    "items": 1,
                    "stagePadding": 0,
                    "margin": 15
                },
                "530":{
                    "items": 1,
                    "stagePadding": 70,
                    "margin": 30
                },
				"576":{
                    "items": 1,
                    "stagePadding": 110,
                    "margin": 30
                },
                "768":{
                    "items": 2,
                    "stagePadding": 50,
                    "margin": 30
                },
                "992":{
                    "items": 2,
                    "stagePadding": 110,
                    "margin": 30
                },
                "1200":{
                    "items": 2,
                    "stagePadding": 200,
                    "margin": 30
                },
                "1400":{
                    "items": 3,
                    "stagePadding": 130,
                    "margin": 30
                },
                "1600":{
                    "items": 3,
                    "stagePadding": 260,
                    "margin": 30
                },
                "1830":{
                    "items": 3,
                    "stagePadding": 375,
                    "margin": 30
                }
			}
		}'>
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{ asset('assets/frontened/images/all/serv1.png') }}"
                                    alt="Tiling & concrete">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-tile"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Deep Carpet
                                    Washing</a></h3><!-- /.service-card__title -->
                            <p class="service-card__text">Dust, germs, and problems with allergies are no more!
                                Our deep Washing service makes your carpets feeling soft, clean, and new
                                again by entering deeply into the fibers with hot water extraction.
                                And also we do it with strong steam Washing.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{ asset('assets/frontened/images/all/serv2.png') }}" alt="Oak Flooring">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-stones"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Stain & Spot
                                    Removal</a>
                            </h3><!-- /.service-card__title -->
                            <p class="service-card__text">Have a stubborn stain? No issue! Coffee spills, wine stains,
                                pet disasters,
                                ink marks, and more are among the things we specialize in Washing. Our stain remover
                                solutions
                                pass through the carpet deeply without causing any harm.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{ asset('assets/frontened/images/all/serv3.png') }}" alt="Vinyl Plank">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-tiles"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Carpet Sanitization &
                                    Protection</a></h3>
                            <!-- /.service-card__title -->
                            <p class="service-card__text">We remove odors, sanitize carpets, and provide long-term
                                protection to keep them fresh and durable.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="{{ asset('assets/frontened/images/all/serv4.png') }}"
                                    alt="Industrial Flooring">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-parquet"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Odor
                                    Elimination & Sanitization</a></h3><!-- /.service-card__title -->
                            <p class="service-card__text">Make your surroundings more energizing! We eliminate
                                offensive smells brought on by spills, pets,
                                and daily use. By removing microorganisms, our sanitation procedure guarantees a
                                healthier living and
                                working environment.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="service-card">
                        <div class="service-card__bg"></div><!-- /.service-card__bg -->
                        <div class="service-card__top">
                            <div class="service-card__image">
                                <img src="assets/frontened/images/all/service5.webp" alt="Carpets & Rugs">
                            </div><!-- /.service-card__image -->
                            <div class="service-card__icon">
                                <span class="icon-carpet"></span>
                            </div><!-- /.service-card__icon -->
                        </div><!-- /.service-card__top -->
                        <div class="service-card__content">
                            <h3 class="service-card__title"><a href="{{ route('price') }}">Carpet Protection &
                                    Maintenance</a>
                            </h3><!-- /.service-card__title -->
                            <p class="service-card__text">Maintain clean carpets for longer! We use protective
                                solutions to help keep your carpets
                                looking great and fresh for many years to come by avoiding damage and stains.</p>
                            <!-- /.service-card__text -->
                            <a href="{{ route('price') }}" class="service-card__btn floens-btn floens-btn--border">
                                <span>services</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.service-card__btn -->
                        </div><!-- /.service-card__content -->
                    </div><!-- /.service-card -->
                </div><!-- /.item -->
            </div><!-- /.services-one__carousel -->
            <div class="services-one__cursor">
                <i class="icon-arrow-left"></i>
                <span class="services-one__cursor__text">DRAG</span>
                <i class="icon-arrow-right"></i>
            </div><!-- /.services-one__cursor -->
        </div><!-- /.container-fluid -->
    </section><!-- /.services-one section-space-top -->
    <!-- services end -->

    <!-- services info start -->
    <section class="services-one__info">
        <div class="container">
            <div class="services-one__info__inner">
                <div class="services-one__info__bg"
                    style="background-image: url(assets/frontened/images/all/p1.jpg);"></div>
                <!-- /.services-one__info__bg -->
                <div class="row gutter-y-40 align-items-center">
                    <div class="col-lg-6">
                        <div class="services-one__info__left">
                            <h3 class="services-one__info__title">Get a Professional Carpet Cleaning Service</h3>
                            <!-- /.services-one__info__title -->
                            <p class="services-one__info__text">When I started my CarpetWashing Company I tried to handle everything myself marketing, legal paperwork and even website design. The right professional services transform your business from a constant struggle into a well-oiled machine.</p>
                            <!-- /.services-one__info__text -->
                        </div><!-- /.services-one__info__left -->
                    </div><!-- /.col-lg-6 -->
                    <div class="col-lg-6">
                        <div class="services-one__info__right">
                            <div class="services-one__info__right__inner">
                                <div class="services-one__info__icon">
                                    <span class="icon-telephone"></span>
                                </div><!-- /.services-one__info__icon -->
                                <a href="https://wa.me/971581964671?text=Hi! Can I ask to schedule a carpet Washing service"
                                    class="services-one__info__number">+971 52 541 2617</a>
                                <!-- /.services-one__info__number -->
                            </div><!-- /.services-one__info__right__inner -->
                        </div><!-- /.services-one__info__right -->
                    </div><!-- /.col-lg-6 -->
                </div><!-- /.row -->
                <div class="services-one__info__shape-one"></div><!-- /.services-one__info__shape-one -->
                <div class="services-one__info__shape-two"></div><!-- /.services-one__info__shape-two -->
            </div><!-- /.services-one__info__inner -->
        </div><!-- /.container -->
    </section><!-- /.services-one__info -->
    <!-- services info end -->

    <!-- offer start -->
    <section class="offer-one section-space-two" id="offer">
        <div class="container">
            <div class="offer-one__top">
                <div class="row gutter-y-40 align-items-center">
                    <div class="col-lg-8">
                        <div class="sec-title @@extraClassName">

                            <h6 class="sec-title__tagline">Pricing</h6><!-- /.sec-title__tagline -->

                            <h3 class="sec-title__title">Best Prices for Persian Carpet Cleaning</h3>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                    </div><!-- /.col-lg-8 -->
                    <div class="col-lg-4">
                        <div class="offer-one__top__text">
                            <p class="offer-one__text">Finding a CarpetWashing service that combines real expertise with affordable pricing is not easy until now. At CarpetWashing we believe your carpets deserve the same level of care as any luxury item in your home.</p>
                            <!-- /.offer-one__text -->
                        </div><!-- /.offer-one__top__text -->
                    </div><!-- /.col-lg-4 -->
                </div><!-- /.row -->
            </div><!-- /.offer-one__top -->

            <div class="offer-one__main-tab-box tabs-box">
                <div class="offer-one__main-tab-box__bg"
                    style="background-image: url(assets/frontened/images/all/bg3.jpg);"></div>
                <!-- /.offer-one__main-tab-box__bg -->
                <div class="tab-box-buttons wow fadeInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
                    <ul class="tab-buttons">
                        <li data-tab="#ModernTiels" class="tab-btn active-btn">
                            <button type="button" style="font-size: 23px" class="tab-btn__inner">Deep Carpet
                                Washing <span class="tab-btn__icon icon-right-arrow"></span></button>
                        </li>
                        <li data-tab="#FloorRemoval" class="tab-btn">
                            <button type="button" style="font-size: 23px" class="tab-btn__inner">Persian Carpet
                                Washing <span class="tab-btn__icon icon-right-arrow"></span></button>
                        </li>
                        <li data-tab="#WoodFloorRepair" class="tab-btn">
                            <button type="button" style="font-size: 23px" class="tab-btn__inner">Repair &
                                Restoration<span class="tab-btn__icon icon-right-arrow"></span></button>
                        </li>
                        <li data-tab="#KitchenStripOuts" class="tab-btn">
                            <button type="button" style="font-size: 23px" class="tab-btn__inner">Rug Washing
                                Services<span class="tab-btn__icon icon-right-arrow"></span></button>
                        </li>
                    </ul><!-- /.tab-buttons -->
                </div><!-- /.tab-box-buttons -->
                <div class="tabs-content wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <div class="tab active-tab fadeInUp animated" data-wow-delay="200ms" id="ModernTiels"
                        style="display: block;">
                        <div class="offer-one__service">
                            <div class="offer-one__service__image">
                                <img src="{{ asset('assets/frontened/images/all/serv1.png') }}"
                                    alt="offer-service">
                                <div class="offer-one__service__shape offer-one__service__shape--one"></div>
                                <!-- /.offer-one__service__shape -->
                                <div class="offer-one__service__shape offer-one__service__shape--two"></div>
                                <!-- /.offer-one__service__shape -->
                            </div><!-- /.offer-one__service__image -->
                            <div class="offer-one__service__content">
                                <h3 class="offer-one__service__title">Deep Carpet Washing</h3>
                                <!-- /.offer-one__service__title -->
                                <p class="offer-one__service__text">Delivering thorough, deep Washing for carpets with
                                    advanced technology,
                                    leaving them spotless and refreshed.</p>
                                <!-- /.offer-one__service__text -->
                                <ul class="offer-one__service__list">
                                    <li>
                                        <span class="fas fa-money-bill"></span><img class="aed">20 /sq.Meter

                                    </li>
                                    <li>
                                        <a href="{{ route('booking') }}" class="floens-btn reliable-one__btn">
                                            <span>Book Now</span>
                                            <i class="icon-right-arrow"></i>
                                        </a>


                                    </li>
                                </ul><!-- /.offer-one__service__list -->
                            </div><!-- /.offer-one__service__content -->
                        </div><!-- /.offer-one__service -->
                    </div><!-- /.modern-tiels-tab -->
                    <div class="tab fadeInUp animated" data-wow-delay="200ms" id="FloorRemoval">
                        <div class="offer-one__service">
                            <div class="offer-one__service__image">
                                <img src="{{ asset('assets/frontened/images/all/service5.webp') }}"
                                    alt="offer-service">
                                <div class="offer-one__service__shape offer-one__service__shape--one"></div>
                                <!-- /.offer-one__service__shape -->
                                <div class="offer-one__service__shape offer-one__service__shape--two"></div>
                                <!-- /.offer-one__service__shape -->
                            </div><!-- /.offer-one__service__image -->
                            <div class="offer-one__service__content">
                                <h3 class="offer-one__service__title">PERSIAN CARPET Washing</h3>
                                <!-- /.offer-one__service__title -->
                                <p class="offer-one__service__text">Specialized in removing tough stains and spots,
                                    restoring your carpets
                                    to their original beauty.</p>
                                <!-- /.offer-one__service__text -->
                                <ul class="offer-one__service__list">
                                    <li>
                                        <span class="fas fa-money-bill"></span><img class="aed">150 /sq.Meter

                                    </li>
                                    <li>
                                        <a href="{{ route('booking') }}" class="floens-btn reliable-one__btn">
                                            <span>Book Now</span>
                                            <i class="icon-right-arrow"></i>
                                        </a>


                                    </li>
                                </ul><!-- /.offer-one__service__list -->
                            </div><!-- /.offer-one__service__content -->
                        </div><!-- /.offer-one__service -->
                    </div><!-- /.floor-removal-tab -->
                    <div class="tab fadeInUp animated" data-wow-delay="200ms" id="KitchenStripOuts">
                        <div class="offer-one__service">
                            <div class="offer-one__service__image">
                                <img src="{{ asset('assets/frontened/images/all/serv2.png') }}"
                                    alt="offer-service">
                                <div class="offer-one__service__shape offer-one__service__shape--one"></div>
                                <!-- /.offer-one__service__shape -->
                                <div class="offer-one__service__shape offer-one__service__shape--two"></div>
                                <!-- /.offer-one__service__shape -->
                            </div><!-- /.offer-one__service__image -->
                            <div class="offer-one__service__content">
                                <h3 class="offer-one__service__title">RUG Washing SERVICES</h3>
                                <!-- /.offer-one__service__title -->
                                <p class="offer-one__service__text">Eliminating odors and sanitizing carpets for a
                                    cleaner, healthier environment.</p>
                                <!-- /.offer-one__service__text -->
                                <ul class="offer-one__service__list">
                                    <li>
                                        <span class="fas fa-money-bill"></span><img class="aed">20 /sq.Meter

                                    </li>
                                    <li>
                                        <a href="{{ route('booking') }}" class="floens-btn reliable-one__btn">
                                            <span>Book Now</span>
                                            <i class="icon-right-arrow"></i>
                                        </a>


                                    </li>
                                </ul><!-- /.offer-one__service__list -->
                            </div><!-- /.offer-one__service__content -->
                        </div><!-- /.offer-one__service -->
                    </div><!-- /.kitchen-strip-outs-tab -->
                    <div class="tab fadeInUp animated" data-wow-delay="200ms" id="WoodFloorRepair">
                        <div class="offer-one__service">
                            <div class="offer-one__service__image">
                                <img src="{{ asset('assets/frontened/images/all/service4.jpg') }}"
                                    alt="offer-service">
                                <div class="offer-one__service__shape offer-one__service__shape--one"></div>
                                <!-- /.offer-one__service__shape -->
                                <div class="offer-one__service__shape offer-one__service__shape--two"></div>
                                <!-- /.offer-one__service__shape -->
                            </div><!-- /.offer-one__service__image -->
                            <div class="offer-one__service__content">
                                <h3 class="offer-one__service_title">Carpet repair & restoration</h3>
                                <!-- /.offer-one__service__title -->
                                <p class="offer-one__service__text">Protecting your carpets and extending their life
                                    with expert care and maintenance.</p>
                                <!-- /.offer-one__service__text -->
                                <ul class="offer-one__service__list">
                                    <li>
                                        <span class="fas fa-money-bill"></span><img class="aed">149 /sq.Meter

                                    </li>
                                    <li>
                                        <a href="{{ route('booking') }}" class="floens-btn reliable-one__btn">
                                            <span>Book Now</span>
                                            <i class="icon-right-arrow"></i>
                                        </a>


                                    </li>
                                </ul><!-- /.offer-one__service__list -->
                            </div><!-- /.offer-one__service__content -->
                        </div><!-- /.offer-one__service -->
                    </div><!-- /.wood-floor-repair-tab -->
                </div><!-- /.tab-content -->
            </div><!-- /.pricing-page__main-tab-box -->
        </div><!-- /.container -->
    </section><!-- /.offer-one section-space-two -->

    <section class="projects-one">
        <div class="projects-one__bg"
            style="background-image: url(assets/frontened/images/backgrounds/projects-bg-1.png);">
        </div>
        <!-- /.projects-one__bg -->
        <div class="projects-one__container container-fluid">
            <div class=" mt-5
                projects-one__carousel floens-owl__carousel floens-owl__carousel--basic-nav owl-carousel owl-theme"
                data-owl-options='{
		"items": 1,
		"margin": 0,
		"loop": true,
		"smartSpeed": 700,
		"nav": false,
		"navText": ["<span class=\"icon-slide-left-arrow\"></span>","<span class=\"icon-slide-right-arrow\"></span>"],
		"dots": false,
		"autoplay": 600,
		"rtl": true,
		"responsive":{
			"0":{
				"items": 1,
				"margin": 15
			},
			"530":{
				"items": 1.4,
				"margin": 30
			},
			"576":{
				"items": 1.5,
				"margin": 30
			},
			"768":{
				"items": 1.6,
				"margin": 30
			},
			"992":{
				"items": 1.7,
				"margin": 30
			},
			"1200":{
				"items": 1.7,
				"margin": 30
			},
			"1300":{
				"items": 1.2,
				"margin": 30
			},
			"1400":{
				"items": 1.2,
				"margin": 30
			},
			"1500":{
				"items": 1.29,
				"margin": 30
			},
			"1600":{
				"items": 1.37,
				"margin": 30
			},
			"1700":{
				"items": 1.46,
				"margin": 30
			},
			"1800":{
				"items": 1.64,
				"margin": 30
			}
		}
	}'>
                <div class="item">
                    <div class="project-card @@extraClassName">
                        <a href="{{ route('booking') }}" class="project-card__image">
                            <img src="{{ asset('assets/frontened/images/all/sli3.jpg') }}" alt="Modern Tiles">
                        </a><!-- /.project-card__image -->
                        <div class="project-card__content">
                            <h3 class="project-card__tagline">Carpet Washing</h3><!-- /.project-card__tagline -->
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title"><a href="{{ route('booking') }}">Booking</a></h3>
                                    <!-- /.project-card__title -->
                                    <a href="{{ route('booking') }}" class="project-card__link floens-btn"><span
                                            class="icon-right-arrow"></span></a><!-- /.project-card__link -->
                                </div><!-- /.project-card__links__inner -->
                            </div><!-- /.project-card__links -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="project-card @@extraClassName">
                        <a href="{{ route('booking') }}" class="project-card__image">
                            <img src="{{ asset('assets/frontened/images/all/proc1.jpg') }}" alt="Modern Tiles">
                        </a><!-- /.project-card__image -->
                        <div class="project-card__content">
                            <h3 class="project-card__tagline">Carpet Washing</h3><!-- /.project-card__tagline -->
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title"><a href="{{ route('booking') }}">booking</a></h3>
                                    <!-- /.project-card__title -->
                                    <a href="{{ route('booking') }}" class="project-card__link floens-btn"><span
                                            class="icon-right-arrow"></span></a><!-- /.project-card__link -->
                                </div><!-- /.project-card__links__inner -->
                            </div><!-- /.project-card__links -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="project-card @@extraClassName">
                        <a href="{{ route('booking') }}" class="project-card__image">
                            <img src="{{ asset('assets/frontened/images/all/proc2.jpg') }}" alt="Modern Tiles">
                        </a><!-- /.project-card__image -->
                        <div class="project-card__content">
                            <h3 class="project-card__tagline">Carpet Washing</h3><!-- /.project-card__tagline -->
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title"><a href="{{ route('booking') }}">Booking</a></h3>
                                    <!-- /.project-card__title -->
                                    <a href="{{ route('booking') }}" class="project-card__link floens-btn"><span
                                            class="icon-right-arrow"></span></a><!-- /.project-card__link -->
                                </div><!-- /.project-card__links__inner -->
                            </div><!-- /.project-card__links -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
                <div class="item">
                    <div class="project-card @@extraClassName">
                        <a href="{{ route('booking') }}" class="project-card__image">
                            <img src="{{ asset('assets/frontened/images/all/sli1.webp') }}" alt="Modern Tiles">
                        </a><!-- /.project-card__image -->
                        <div class="project-card__content">
                            <h3 class="project-card__tagline">Carpet Washing</h3><!-- /.project-card__tagline -->
                            <div class="project-card__links">
                                <div class="project-card__links__inner">
                                    <h3 class="project-card__title"><a href="{{ route('booking') }}">Booking</a></h3>
                                    <!-- /.project-card__title -->
                                    <a href="{{ route('booking') }}" class="project-card__link floens-btn"><span
                                            class="icon-right-arrow"></span></a><!-- /.project-card__link -->
                                </div><!-- /.project-card__links__inner -->
                            </div><!-- /.project-card__links -->
                        </div><!-- /.project-card__content -->
                    </div><!-- /.project-card -->
                </div><!-- /.item -->
            </div><!-- /.projects-one__carousel -->
        </div><!-- /.container-fluid -->
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-7 projects-one__content-col">
                    <div class="projects-one__content">
                        <div class="sec-title sec-title--border">

                            <h6 class="sec-title__tagline">projects</h6><!-- /.sec-title__tagline -->

                            <h3 class="sec-title__title">The Process Behind Our Spotless Result</h3>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                        <p class="projects-one__text mb-3">At CarpetWashing Service we have refined every step of our cleaning process through hands on experience customer feedback and a real understanding of how different carpets react to different treatments.</p>
                        <!-- /.projects-one__text -->
                        <div class="projects-one__button">
                            <a href="{{ route('price') }}" class="projects-one__btn floens-btn floens-btn--border">
                                <span>view all</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.projects-one__btn floens-btn -->
                        </div><!-- /.projects-one__button -->
                    </div><!-- /.projects-one__content -->
                </div><!-- /.col-xl-6 col-lg-7 -->
            </div><!-- /.row -->
        </div><!-- /.container -->

    </section><!-- /.projects-one section-space -->
    <section class="reliable-one reliable-one--home section-space-bottom">
        <div class="container">
            <div class="row gutter-y-60">
                <div class="col-lg-6">
                    <div class="reliable-one__content">
                        <div class="sec-title sec-title--border">

                            <h6 class="sec-title__tagline">Achievements</h6><!-- /.sec-title__tagline -->

                            <h3 class="sec-title__title">Our Journey of Excellence</h3>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                        <p class="reliable-one__text">When we started CarpetWashing Service our mission was clear providing dependable high quality cleaning that does not compromise on care or cost. Back then we did not offer the lowest carpet wash price but we delivered results people noticed and trusted. Over time as our experience grew today we are proud to be part of the trusted names in CarpetWashing Dubai depends on.<br> and
                            ready to use.</p><!-- /.reliable-one__text -->
                        <div class="row align-items-center gutter-y-30">
                            <div class="col-xl-6 col-lg-12 col-md-5 col-sm-6">
                                <div class="reliable-one__info reliable-one__info--one">
                                    <div class="reliable-one__info__icon">
                                        <span class="icon-smiley"></span>
                                    </div><!-- /.reliable-one__info__icon -->
                                    <div class="reliable-one__info__text">
                                        <h4 class="reliable-one__info__title">Happy clients Every Month</h4>
                                        <!-- /.reliable-one__info__title -->
                                        <h5 class="reliable-one__info__total">300+</h5>
                                        <!-- /.reliable-one__info__total -->
                                    </div><!-- /.reliable-one__info__text -->
                                </div><!-- /.reliable-one__info -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-5 col-sm-6 -->
                            <div class="col-xl-6 col-lg-12 col-md-5 col-sm-6">
                                <div class="reliable-one__info reliable-one__info--two">
                                    <div class="reliable-one__info__icon">
                                        <span class="icon-cooperation"></span>
                                    </div><!-- /.reliable-one__info__icon -->
                                    <div class="reliable-one__info__text">
                                        <h4 class="reliable-one__info__title">Customer Satisfaction</h4>
                                        <!-- /.reliable-one__info__title -->
                                        <h5 class="reliable-one__info__total">100%</h5>
                                        <!-- /.reliable-one__info__total -->
                                    </div><!-- /.reliable-one__info__text -->
                                </div><!-- /.reliable-one__info -->
                            </div><!-- /.col-xl-6 col-lg-12 col-md-5 col-sm-6 -->
                        </div><!-- /.row -->
                        <a href="{{ route('contact') }}" class="floens-btn reliable-one__btn">
                            <span>get in touch</span>
                            <i class="icon-right-arrow"></i>
                        </a><!-- /.floens-btn reliable-one__btn -->
                    </div><!-- /.reliable-one__content -->
                </div><!-- /.col-lg-6 -->
                <div class="col-lg-6 wow fadeInRight" data-wow-duration="1500ms">
                    <div class="reliable-one__images">
                        <div class="reliable-one__image">
                            <img src="{{ asset('assets/frontened/images/all/sli-1 (5).jpeg') }}" alt="reliable"
                                class="reliable-one__image__one">
                            <div class="reliable-one__image__inner">
                                <img src="{{ asset('assets/frontened/images/all/sli-1 (6).jpeg') }}" alt="reliable"
                                    class="reliable-one__image__two">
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
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.reliable-one section-space-bottom -->
    <!-- reliable end -->



    <!-- shop start -->
    <section class="product-home">

        <!-- /.product-home__bg -->
        <div class="container">
            <div class=" logooo sec-title--center">

                <h2 class="sec-title__title " style="color: #fff; font-size: 45px">How it Works</h2>
                <!-- /.sec-title__tagline --> <br>
                <h3 class="sec-title__title mb-5" style="color: #fff; font-size: 28px">Get Back Your Clean Carpet in Four Simple Steps</h3>

            </div><!-- /.sec-title -->


            <div class="row gutter-y-30">
                <div class="col-xl-3 col-lg-4 col-md-6 ">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="product__item__image">
                            <img src="{{ asset('assets/frontened/images/all/user.png') }}" alt="Natural Stone Tiles">
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <div>
                                <h4>Step 1</h4>
                            </div>
                            <h3 class="product__item__title" style="font-size: 18px"><a
                                    href="{{ route('price') }}">Book Your Service</a>
                            </h3>
                            <div class="floens-ratings product__item__ratings">
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                            </div><!-- /.product-ratings -->
                            <!-- /.product-title -->

                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
                <div class="col-xl-3 col-lg-4 col-md-6 ">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='100ms'>
                        <div class="product__item__image">
                            <img src="{{ asset('assets/frontened/images/all/proc2.jpg') }}" alt="Mosaic Tiles">
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <div>
                                <h4>Step 2</h4>
                            </div>

                            <h3 class="product__item__title" style="font-size: 18px"><a
                                    href="{{ route('price') }}">Customized Washing
                                    Plan</a>
                            </h3>
                            <div class="floens-ratings product__item__ratings">
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                            </div><!-- /.product-ratings -->
                            <!-- /.product-title -->
                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
                <div class="col-xl-3 col-lg-4 col-md-6 ">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='200ms'>
                        <div class="product__item__image">
                            <img src="{{ asset('assets/frontened/images/all/proc1.jpg') }}"
                                alt="Terracotta Tiles">
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <div>
                                <h4>Step 3</h4>
                            </div>
                            <h3 class="product__item__title" style="font-size: 18px"><a
                                    href="{{ route('price') }}">Deep Washing
                                    Treatment</a>
                            </h3>
                            <div class="floens-ratings product__item__ratings">
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                            </div><!-- /.product-ratings -->
                            <!-- /.product-title -->

                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
                <div class="col-xl-3 col-lg-4 col-md-6 ">
                    <div class="product__item wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                        <div class="product__item__image">
                            <img src="{{ asset('assets/frontened/images/all/return.webp') }}" alt="Encaustic Tiless">
                        </div><!-- /.product-image -->
                        <div class="product__item__content">
                            <div>
                                <h4>Step 4</h4>
                            </div>
                            <h3 class="product__item__title" style="font-size: 18px"><a
                                    href="{{ route('price') }}">Quick Dry & Return</a>
                            </h3>
                            <div class="floens-ratings product__item__ratings">
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                                <span class="icon-star"></span>
                            </div><!-- /.product-ratings -->
                            <!-- /.product-title -->

                        </div><!-- /.product-content -->
                    </div><!-- /.product-item -->
                </div><!-- /.col-md-6 col-lg-4 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.product-home -->
    <!-- shop end -->

    <!-- testimonials start -->
    <section class="testimonials-one section-space">
        <div class="container">
            <div class="row">
                <div class="testimonials-one__image-col col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                    <div class="testimonials-one__image">
                        <img src="{{ asset('assets/frontened/images/testimonials/testimonials-image-1-1.jpg') }}"
                            alt="testimonials">
                    </div><!-- /.testimonials-one__image -->
                </div><!-- /.testimonials-one__image-col col-lg-6 -->
                <div class="col-lg-6">
                    <div class="sec-title @@extraClassName">

                        <h6 class="sec-title__tagline">testimoial</h6><!-- /.sec-title__tagline -->

                        <h3 class="sec-title__title">Know us from Our Customers</h3>
                        <!-- /.sec-title__title -->
                    </div><!-- /.sec-title -->


                </div><!-- /.col-lg-6 -->
                <div class="testimonials-one__testimonials-col col-xl-9">
                    <div class="testimonials-one__carousel floens-owl__carousel floens-owl__carousel--basic-nav owl-carousel owl-theme"
                        data-owl-options='{
						"items": 1,
						"margin": 0,
						"loop": true,
						"smartSpeed": 700,
						"nav": false,
						"navText": ["<span class=\"icon-slide-left-arrow\"></span>","<span class=\"icon-slide-right-arrow\"></span>"],
						"dots": true,
						"autoplay": 600,
						"responsive":{
							"0":{
								"items": 1,
								"margin": 15
							},
							"576":{
								"items": 1,
								"margin": 30
							},
							"768":{
								"items": 1,
								"margin": 30
							},
							"992":{
								"items": 1,
								"margin": 30
							},
							"1200":{
								"items": 1,
								"margin": 30
							}
						}
					}'>
                        <div class="item">
                            <div class="testimonials-card testimonials-card--two">
                                <div class="testimonials-card__bg"
                                    style="background-image: url(assets/frontened/images/testimonials/testimonials-card-bg.png);">
                                </div><!-- /.testimonials-card__bg -->
                                <div class="testimonials-card__top">
                                    <svg class="testimonials-card__quotes__icon" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 87 64" fill="none">
                                        <path
                                            d="M0 40.1428H17.5714L5.85705 63.5713H23.4285L35.1428 40.1428V5H0V40.1428Z"
                                            fill="white" />
                                        <path
                                            d="M46.8572 5V40.1428H64.4286L52.7142 63.5713H70.2856L82 40.1428V5H46.8572Z"
                                            fill="white" />
                                        <path
                                            d="M22.5714 34.6428H5.5V0.5H39.6428V35.0248L28.1194 58.0713H11.6661L23.0186 35.3664L23.3804 34.6428H22.5714Z"
                                            stroke="#C7844F" />
                                        <path
                                            d="M69.4286 34.6428H52.3572V0.5H86.5V35.0248L74.9766 58.0713H58.5232L69.8758 35.3664L70.2376 34.6428H69.4286Z"
                                            stroke="#C7844F" />
                                    </svg>
                                    <div class="floens-ratings @@extraClassName">
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                    </div><!-- /.product-ratings -->
                                </div><!-- /.testimonials-card__top -->
                                <div class="testimonials-card__content">
                                    <div class="testimonials-card__content__inner">
                                        <p class="testimonials-card__text">"I’m so happy with the service! My carpets
                                            look brand new, and the team was very friendly and professional. They picked
                                            everything up and returned it clean, fresh, and perfectly dry. Highly
                                            recommended!"</p><!-- /.testimonials-card__text -->
                                    </div>
                                    <div class="testimonials-card__person">
                                        <div class="testimonials-card__person__inner">

                                            <div class="testimonials-card__person__info">
                                                <h3 class="testimonials-card__person__name">Jay G. Rothstein</h3>
                                                <!-- /.testimonials-card__person__name -->
                                                <span class="testimonials-card__person__designation">Loyal
                                                    Customer</span><!-- /.testimonials-card__person__designation -->
                                            </div><!-- /.testimonials-card__person__info -->
                                        </div><!-- /.testimonials-card__person__inner -->

                                    </div><!-- /.testimonials-card__person -->
                                </div><!-- /.testimonials-card__content -->
                            </div><!-- /.testimonials-card -->
                        </div><!-- /.item -->
                        <div class="item">
                            <div class="testimonials-card testimonials-card--two">
                                <div class="testimonials-card__bg"
                                    style="background-image: url(assets/frontened/images/testimonials/testimonials-card-bg.png);">
                                </div><!-- /.testimonials-card__bg -->
                                <div class="testimonials-card__top">
                                    <svg class="testimonials-card__quotes__icon" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 87 64" fill="none">
                                        <path
                                            d="M0 40.1428H17.5714L5.85705 63.5713H23.4285L35.1428 40.1428V5H0V40.1428Z"
                                            fill="white" />
                                        <path
                                            d="M46.8572 5V40.1428H64.4286L52.7142 63.5713H70.2856L82 40.1428V5H46.8572Z"
                                            fill="white" />
                                        <path
                                            d="M22.5714 34.6428H5.5V0.5H39.6428V35.0248L28.1194 58.0713H11.6661L23.0186 35.3664L23.3804 34.6428H22.5714Z"
                                            stroke="#C7844F" />
                                        <path
                                            d="M69.4286 34.6428H52.3572V0.5H86.5V35.0248L74.9766 58.0713H58.5232L69.8758 35.3664L70.2376 34.6428H69.4286Z"
                                            stroke="#C7844F" />
                                    </svg>
                                    <div class="floens-ratings @@extraClassName">
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                    </div><!-- /.product-ratings -->
                                </div><!-- /.testimonials-card__top -->
                                <div class="testimonials-card__content">
                                    <div class="testimonials-card__content__inner">
                                        <p class="testimonials-card__text">"Great experience from start to finish. The
                                            process was easy, and the results were amazing. All the stains and odors are
                                            gone, and my home smells fresh again. I’ll definitely use their service
                                            again."</p><!-- /.testimonials-card__text -->
                                    </div>
                                    <div class="testimonials-card__person">
                                        <div class="testimonials-card__person__inner">

                                            <div class="testimonials-card__person__info">
                                                <h3 class="testimonials-card__person__name">Michael G. Ware</h3>
                                                <!-- /.testimonials-card__person__name -->
                                                <span class="testimonials-card__person__designation">Happy
                                                    Customer</span><!-- /.testimonials-card__person__designation -->
                                            </div><!-- /.testimonials-card__person__info -->
                                        </div><!-- /.testimonials-card__person__inner -->

                                    </div><!-- /.testimonials-card__person -->
                                </div><!-- /.testimonials-card__content -->
                            </div><!-- /.testimonials-card -->
                        </div><!-- /.item -->
                        <div class="item">
                            <div class="testimonials-card testimonials-card--two">
                                <div class="testimonials-card__bg"
                                    style="background-image: url(assets/frontened/images/testimonials/testimonials-card-bg.png);">
                                </div><!-- /.testimonials-card__bg -->
                                <div class="testimonials-card__top">
                                    <svg class="testimonials-card__quotes__icon" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 87 64" fill="none">
                                        <path
                                            d="M0 40.1428H17.5714L5.85705 63.5713H23.4285L35.1428 40.1428V5H0V40.1428Z"
                                            fill="white" />
                                        <path
                                            d="M46.8572 5V40.1428H64.4286L52.7142 63.5713H70.2856L82 40.1428V5H46.8572Z"
                                            fill="white" />
                                        <path
                                            d="M22.5714 34.6428H5.5V0.5H39.6428V35.0248L28.1194 58.0713H11.6661L23.0186 35.3664L23.3804 34.6428H22.5714Z"
                                            stroke="#C7844F" />
                                        <path
                                            d="M69.4286 34.6428H52.3572V0.5H86.5V35.0248L74.9766 58.0713H58.5232L69.8758 35.3664L70.2376 34.6428H69.4286Z"
                                            stroke="#C7844F" />
                                    </svg>
                                    <div class="floens-ratings @@extraClassName">
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                        <span class="icon-star"></span>
                                    </div><!-- /.product-ratings -->
                                </div><!-- /.testimonials-card__top -->
                                <div class="testimonials-card__content">
                                    <div class="testimonials-card__content__inner">
                                        <p class="testimonials-card__text">"The best CarpetWashing company I’ve
                                            tried. They handled everything at their facility and delivered spotless,
                                            soft carpets. No mess, no stress—just clean carpets done right."</p>
                                        <!-- /.testimonials-card__text -->
                                    </div>
                                    <div class="testimonials-card__person">
                                        <div class="testimonials-card__person__inner">

                                            <div class="testimonials-card__person__info">
                                                <h3 class="testimonials-card__person__name">Kevin J. Poling</h3>
                                                <!-- /.testimonials-card__person__name -->
                                                <span class="testimonials-card__person__designation">Customer
                                                    Reveiews</span><!-- /.testimonials-card__person__designation -->
                                            </div><!-- /.testimonials-card__person__info -->
                                        </div><!-- /.testimonials-card__person__inner -->

                                    </div><!-- /.testimonials-card__person -->
                                </div><!-- /.testimonials-card__content -->
                            </div><!-- /.testimonials-card -->
                        </div><!-- /.item -->
                    </div><!-- /.testimonials-one__carousel -->
                </div><!-- /.testimonials-one__testimonials-col col-xl-9 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.testimonal-one section-space -->
    <!-- testimonials end -->





    <h3 class="sec-title__title mb-5 text-center">Our Channel Partners</h3>
    <p class="sec-title__title"> </p>


    <section class="partners-static-wrapper">
        <div class="partners-static-track">
            <a href="https://alkhyalcurtain.ae//" target="_blank" class="partner-logo">
                <img src="https://alkhyalcurtain.ae/assets/front/image/catalog/logo.png" alt="Partner 1">
            </a>
            <a href="https://curtaincleaning.ae" target="_blank" class="partner-logo">
                <img loading="lazy" src="{{asset('assets/images/icon.png')}}" alt="curtaincleaning">
            </a>
            <a href="https://www.laundryservice.ae" target="_blank" class="partner-logo">
                <img src="https://www.laundryservice.ae/assets/images/logo.png" alt="Partner 3">
            </a>
            <a href="https://curtainlaundry.com" class="partner-logo custom-logo">
                <div class="logo-text">
                    <div><span class="green">C</span><span class="black">urtain</span></div>
                    <div><span class="green">L</span><span class="black">aundry</span></div>
                </div>
                <div class="logo-icon">
                    <i class="fas fa-hands-wash green-icon"></i>
                </div>
            </a>
        </div>
    </section>


    <!-- blog start -->
    <section class="blog-one section-space-two">
        <div class="blog-one__bg" style="background-image: url(assets/frontened/images/all/bggg.png);"></div>
        <!-- /.blog-one__bg -->
        <div class="container">
            <div class="blog-one__top">
                <div class="row gutter-y-50 align-items-center">
                    <div class="col-lg-8">
                        <div class="sec-title @@extraClassName">

                            <h6 class="sec-title__tagline">Blogs</h6><!-- /.sec-title__tagline -->

                            <h2 class="sec-title__title">Don't Miss Our <br> Latest Thoughts</h2>
                            <!-- /.sec-title__title -->
                        </div><!-- /.sec-title -->


                    </div><!-- /.col-lg-8 -->
                    <div class="col-lg-4">
                        <div class="blog-one__top__button">
                            <a href="{{ url('/blogs') }}" class="floens-btn floens-btn--border">
                                <span>view all</span>
                                <i class="icon-right-arrow"></i>
                            </a><!-- /.floens-btn floens-btn--border -->
                        </div><!-- /.blog-one__top__button -->
                    </div><!-- /.col-lg-4 -->
                </div><!-- /.row -->
            </div><!-- /.blog-one__top -->
            <div class="row gutter-y-30">
                @foreach ($blogs as $blog)
                <div class="col-md-6 col-lg-4">
                    <div class="blog-card wow fadeInUp" style="height: 540px;" data-wow-duration='1500ms' data-wow-delay='000ms'>
                        <div class="blog-card__image">
                            <a href="{{ route('blogDetail', ['slug' => Str::slug($blog->title, '-')]) }}"><img
                                    src="{{ asset('assets/upload/prod/' . $blog->image) }}"
                                    alt="{{ $blog->title }}" width="100%"></a>
                            <!-- /.sr-only --></a>
                        </div><!-- /.blog-card__image -->
                        <div class="blog-card__date">
                            <span class="blog-card__date__day">{{ $blog->created_at->format('d') }}</span>
                            <span class="blog-card__date__month">{{ $blog->created_at->format('M') }}</span>
                        </div><!-- /.blog-card__date -->
                        <div class="blog-card__content">
                            <h2 class="blog-card__title"><a
                                    href="{{ route('blogDetail', ['slug' => Str::slug($blog->title, '-')]) }}">{{ $blog->title }}</a>
                            </h2>
                            <!-- /.blog-card__title -->
                            <p class="blog-card__text">{!! Str::limit($blog->description, 95, '...') !!}</p>

                        </div><!-- /.blog-card__content -->
                        <ul class="list-unstyled blog-card__meta">
                            <li><a href="#"><i class="icon-user"></i> by Admin</a></li>
                        </ul><!-- /.list-unstyled blog-card__meta -->
                    </div><!-- /.blog-card -->
                </div><!-- /.col-md-6 col-lg-4 -->
                @endforeach
            </div><!-- /.row -->
        </div><!-- /.container -->
    </section><!-- /.blog-one section-space-two -->
    <!-- blog end -->

    <!-- client carousel start -->
    @endsection