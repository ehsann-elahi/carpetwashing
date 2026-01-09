@php
use Illuminate\Support\Str;

$cleanDescription = strip_tags($blog->description);
$cleanDescription = preg_replace('/\s+/', ' ', $cleanDescription);
$cleanDescription = trim($cleanDescription);
$limitedDescription = Str::limit($cleanDescription, 150);
@endphp

@extends('layouts.app')

@section('title', $blog->title)
@section('description', $limitedDescription)
@section('og:title', $blog->title)
@section('og:description', $limitedDescription)
@section('og:url', 'https://carpetwashing.ae/blog/')
@section('canonical', rtrim(url()->current(), '/') . '/')

@section('styles')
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

    img {
        max-width: 100%;
        height: auto;
    }

    p,
    li {
        color: #000;
        line-height: 1.7;
    }

    .hero-cap2 h2 {
        color: #fff !important;
        font-size: 40px !important;
        line-height: 1.2 !important;
    }

    .blog-layout {
        display: grid;
        grid-template-columns: 260px 1fr 320px;
        gap: 30px;
        align-items: start;
    }

    .sticky-box {
        position: sticky;
        top: 110px;
    }

    /* ===============================
   TOC
================================ */
    .toc-box {
        background: #fff;
        border: 1px solid #eee;
        padding: 20px;
        border-radius: 8px;
    }

    .toc-box h4 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .toc-box ul {
        list-style: none;
        padding-left: 0
    }

    .toc-box ul li {
        margin-bottom: 10px
    }

    .toc-box ul li a {
        font-size: 14px;
        color: #333;
        text-decoration: none;
    }

    .toc-box ul li a:hover {
        color: #c7844f
    }

    /* ===============================
   CONTENT
================================ */
    .blog-content {
        background: #fff;
        padding: 35px;
        border-radius: 10px;
        box-shadow: 0 0 30px rgba(0, 0, 0, .03);
    }

    /* ===============================
   SIDEBAR
================================ */
    .cta-box {
        background: linear-gradient(135deg, #c7844f, #906544);
        color: #fff;
        padding: 30px;
        border-radius: 10px;
        margin-bottom: 30px;
    }

    .cta-box h3 {
        font-size: 22px;
        font-weight: 700;
        color: #fff;
    }

    .cta-box a {
        display: inline-block;
        background: #fff;
        color: #66452c;
        padding: 12px 18px;
        border-radius: 6px;
        font-weight: 600;
        margin-top: 15px;
        text-decoration: none;
    }

    .newsletter-box {
        background: #111;
        color: #fff;
        padding: 30px;
        border-radius: 10px;
    }

    /* ===============================
   RESPONSIVE FIXES
================================ */

    /* Hide second hero on mobile */
    @media(max-width:768px) {
        .slider-area2 {
            display: none !important;
        }

        .page-header {
            padding-bottom: 25px !important;
            margin-bottom: 0 !important;
        }

        .section-padding {
            padding-top: 30px !important;
            padding-bottom: 30px !important;
        }

        .newsletter-box {
            margin-bottom: 35px !important;
        }
    }

    /* Tablet & Mobile layout */
    @media(max-width:992px) {
        .blog-layout {
            grid-template-columns: 1fr !important;
            gap: 20px;
        }

        .sticky-box {
            position: static !important;
        }

        .toc-box {
            display: none
        }
    }

    /* Small mobile text scaling */
    @media(max-width:575px) {
        .blog-content {
            padding: 20px !important;
        }

        .blog-content h1 {
            font-size: 22px !important;
            line-height: 1.3;
        }

        #blog-body h2 {
            font-size: 18px !important;
        }

        p,
        li {
            font-size: 15px
        }
    }

    /* =========================
   MOBILE OVERFLOW FIX
========================= */
    @media (max-width: 768px) {

        /* Stop horizontal scroll globally */
        html,
        body {
            max-width: 100%;
            overflow-x: hidden !important;
        }

        /* Kill container-fluid overflow */
        .container-fluid {
            padding-left: 15px !important;
            padding-right: 15px !important;
            max-width: 100% !important;
        }

        /* Blog grid hard reset */
        .blog-layout {
            width: 100% !important;
            grid-template-columns: 1fr !important;
            margin: 0 !important;
        }

        /* All columns stay inside screen */
        .blog-content,
        .sticky-box,
        .cta-box,
        .newsletter-box {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        /* Hero text overflow fix */
        .hero-cap2 {
            max-width: 100% !important;
        }

        .hero-cap2 h2 {
            font-size: 24px !important;
            line-height: 1.3;
            word-break: break-word;
        }

        /* Images never overflow */
        img {
            max-width: 100% !important;
            height: auto !important;
        }

        /* Tables safe scroll */
        table {
            display: block;
            width: 100% !important;
            overflow-x: auto;
        }
    }
</style>
@endsection

@section('content')

<!-- ===== HERO (MAIN) ===== -->
<section class="page-header">
    <div class="page-header__bg image-fade-left"
        style="background-image:url(/assets/frontened/images/all/carpet-washing-dubai.webp);">
    </div>
    <div class="container">
        <h2 class="text-white mt-5" style="font-size:16px">Professional Carpet Cleaning</h2>

        <h1 class="page-header__title text-white mb-1">
            {{ $blog->title }}
        </h1>

        <p class="text-white mt-2">
            Our representative will contact you to confirm & schedule services <br>
            Minimum Order is <span style="font-size:20px;">100 <img class="aed1"></span>
        </p>

        <ul class="floens-breadcrumb list-unstyled mt-4">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li>Blog Detail</li>
        </ul>
    </div>
</section>

<!-- ===== SECOND HERO (DESKTOP ONLY) ===== -->
<div class="slider-area2 section-bg2 hero-overly"
    data-background="{{ asset('assets/front/img/hero/banner.jpg') }}">
    <div class="slider-height2 d-flex align-items-center">
        <div class="container">
            <div class="hero-cap hero-cap2 col-md-6">
                <h2>{{ $blog->title }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- ===== BLOG ===== -->
<section class="section-padding">
    <div class="container-fluid px-4">
        <div class="blog-layout">

            <!-- LEFT TOC -->
            <div class="sticky-box">
                <div class="toc-box">
                    <h4>Contents</h4>
                    <ul id="toc"></ul>
                </div>
            </div>

            <!-- CENTER CONTENT -->
            <div class="blog-content">

                <img class="img-fluid mb-4 rounded"
                    src="{{ asset('assets/upload/prod/'.$blog->image) }}"
                    alt="{{ $blog->title }}">

                <h1>{{ $blog->title }}</h1>

                <p class="text-muted mb-4">
                    <i class="fa fa-user"></i> Admin |
                    <i class="fa fa-calendar"></i>
                    {{ $blog->created_at->format('d M Y') }}
                </p>

                <div id="blog-body">
                    {!! $blog->description !!}
                </div>
            </div>

            <!-- RIGHT SIDEBAR -->
            <div class="sticky-box">

                <div class="cta-box">
                    <h3>Book a Free Strategy Call</h3>
                    <p>Let our experts guide you.</p>
                    <a href="/contact">Schedule Now</a>
                </div>

                <div class="newsletter-box">
                    <h4 class="text-white">Subscribe Newsletter</h4>
                    <p class="text-white">Get offers & tips directly in your inbox.</p>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection

@section('script')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toc = document.getElementById("toc");
        const headings = document.querySelectorAll("#blog-body h2");

        headings.forEach((heading, index) => {
            const id = "section-" + index;
            heading.id = id;

            const li = document.createElement("li");
            const a = document.createElement("a");
            a.href = "#" + id;
            a.textContent = heading.textContent;

            li.appendChild(a);
            toc.appendChild(li);
        });
    });
</script>
@endsection