@extends('layouts.app')
@section('title', 'Rug Cleaning Services Dubai | Professional Rug Washing')
@section('description','Expert rug cleaning services Dubai. We clean Persian, wool, silk, shaggy, and handmade rugs with safe detergents. Free pickup & delivery. Book now!')
@section('og:title', 'Rug Cleaning Services Dubai | Professional Rug Washing')
@section('og:description','Expert rug cleaning services Dubai. We clean Persian, wool, silk, shaggy, and handmade rugs with safe detergents. Free pickup & delivery. Book now!')
@section('og:url', 'https://carpetwashing.ae/services/rug-cleaning-services-dubai/')
@section('canonical', rtrim(url()->current(), '/') . '/')

@section('styles')
<style>
    /* --- 1. GLOBAL RESET & VARIABLES --- */
    :root {
        --primary-teal: #C78B5D;
        /* The exact Teal/Cyan */
        --primary-dark: #18100b;
        /* The Dark Brown/Charcoal Section BG */
        --accent-orange: #C78B5D;
        /* The Rust/Orange color */
        --light-bg: #F9F7F2;
        /* The Light Cream/Beige Section BG */
        --white: #FFFFFF;
    }


    a {
        text-decoration: none;
        transition: 0.3s;
    }

    .hero-section {
        position: relative;
      background: url('/assets/frontened/images/service-hero/rug-cleaning-dubai.webp') no-repeat center right;
 
        background-size: cover;
        height: 550px;
        display: flex;
        align-items: center;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 65%;
        height: 100%;
        background: linear-gradient(90deg, #fff 50%, rgba(255, 255, 255, 0.88) 70%, rgba(255, 255, 255, 0) 100%);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 600px;
        padding-left: 15px;
        /* Adjusting vertical center slightly */
        margin-top: 30px;
    }

    .deco-dots {
        color: var(--accent-orange);
        font-size: 28px;
        line-height: 10px;
        margin-bottom: 20px;
        letter-spacing: 4px;
    }

    .hero-content h1 {
        font-size: 46px;
        margin-top: 80px;
        line-height: 1.2;
        font-weight: 800;
        color: #222;
        margin-top: 80px;
        margin-bottom: 20px;
    }

    .hero-content p {
        color: #666;

        font-size: 15px;
        line-height: 1.6;
        max-width: 90%;
        font-weight: 400;
    }

    .btn-quote {
        background-color: var(--primary-teal);
        color: #fff;
        padding: 15px 35px;
        border-radius: 50px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 20px rgba(160, 136, 80, 0.2);
    }

    /* --- 4. TRUST STRIP --- */
    .trust-strip {
        background-color: #FBFAF8;
        padding: 25px 0;
        border-bottom: 1px solid #eaeaea;
    }

    /* Desktop */
    .trust-flex {
        display: flex;
        justify-content: center;
        gap: 80px;
    }

    /* Trust item */
    .trust-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 15px;
        font-weight: 700;
        color: #c78b5d;
    }

    .trust-item i {
        font-size: 20px;
        color: #c78b5d;
    }

    /* 🔽 Mobile & Tablet */
    @media (max-width: 768px) {
        .trust-flex {
            flex-wrap: wrap;
            gap: 20px;
            padding: 0 15px;
        }

        .trust-item {
            width: 100%;
            justify-content: center;
            font-size: 14px;
            text-align: center;
        }

        .trust-item i {
            font-size: 18px;
        }
    }

    /* 🔽 Small Mobile */
    @media (max-width: 480px) {
        .trust-strip {
            padding: 18px 0;
        }

        .trust-item {
            font-size: 13px;
            gap: 8px;
        }

        .trust-item i {
            font-size: 16px;
        }
    }


    /* --- 5. DARK BROWN SECTION (Why Choose Us) --- */
    .why-us {
        background-color: var(--primary-dark);
        color: #fff;
        padding: 60px 0;
        text-align: center;
    }

    .section-head h4 {
        font-size: 27px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #C78B5D;
    }

    .section-head h2 {
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 10px;
        color: white;
    }

    .section-head p {
        color: #ffffffff;
        font-size: 14px;
        margin-bottom: 70px;
        font-style: italic;
        font-weight: 300;
    }

    .grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
        row-gap: 50px;
    }

    .feature-box {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .icon-circle {
        width: 65px;
        height: 65px;
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 20px;
    }

    /* Icon adjustment for thinner look */


    .feature-box h3 {
        font-size: 23px;
        margin-bottom: 8px;
        font-weight: 700;
        color: white;
    }

    .feature-box p {
        font-size: 13px;
        color: #edececff;
        line-height: 1.5;
        max-width: 220px;
        font-weight: 300;
    }

    /* --- 6. BENEFITS (Beige Background) --- */
    .benefits {
        background-color: var(--light-bg);
        padding: 40px 0;
    }

    .benefits-head {
        text-align: center;
        margin-bottom: 60px;
    }

    .benefits-head h2 {
        font-size: 38px;
        font-weight: 800;
        color: #222;
    }

    .benefits-head p {
        color: #888;
        font-size: 18px;
        margin-top: 10px;
        font-weight: 300;
    }

    .benefits-layout {
        display: flex;
        gap: 50px;
    }

    .timeline {
        flex: 2;
        position: relative;
        padding-left: 20px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        top: 25px;
        bottom: 50px;
        left: 45px;
        width: 2px;
        background: repeating-linear-gradient(to bottom,
                #bbb,
                #bbb 6px,
                transparent 6px,
                transparent 14px);

    }

    .timeline1 {

        position: relative;
        padding-left: 20px;
    }

    .timeline1::before {
        content: '';
        position: absolute;
        top: 25px;
        bottom: 290px;
        width: 2px;
        background: repeating-linear-gradient(to bottom,
                #bbb,
                #bbb 6px,
                transparent 6px,
                transparent 14px);

    }


    .t-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 16px;
        position: relative;
        z-index: 1;
    }

    .t-circle {
        width: 55px;
        height: 55px;
        background-color: var(--primary-teal);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 800;
        flex-shrink: 0;
        margin-right: 30px;
        border: 6px solid var(--light-bg);
    }

    .t-content h4 {
        font-size: 21px;
        font-weight: 700;
        color: #333;
        margin-bottom: 2px;
    }

    .t-content p {
        font-size: 16px;
        color: #777;
        font-weight: 300;
        line-height: 1.4;
    }

    .t-icon-right {
        margin-left: auto;
        color: #ccc;
        font-size: 28px;
        padding-right: 30px;
        align-self: center;
        /* Adjusting icon alignment to match timeline dots visually */
        margin-top: -10px;
    }

    /* The Dark Card */
    .laundry-card {
        flex: 1;
        max-width: 450px;
        width: 440px;
        background-color: #2D2826;
        color: #fff;
        border-radius: 10px 0px 0px 10px;
        padding: 40px 60px;
        text-align: center;
        height: fit-content;
        margin-top: 358px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .laundry-card img {
        width: 140px;
        height: auto;
        margin-bottom: 25px;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .laundry-card h3 {
        font-size: 28px;
        color: white;
        font-weight: 700;
        margin-bottom: 30px;
    }

    .btn-laundry {
        background-color: var(--primary-teal);
        color: #fff;
        padding: 12px 25px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: 700;
        display: inline-block;
    }

    /* --- 7. TEAL CTA --- */
    .cta-strip {
        background-color: var(--primary-dark);
        padding: 70px 0;
        text-align: center;
        color: #fff;

    }

    .cta-strip h2 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 30px;
        color: #fff;
    }

    .btn-orange {
        background-color: var(--accent-orange);
        color: #fff;
        border: none;
        padding: 16px 45px;
        font-size: 16px;
        font-weight: 700;
        border-radius: 4px;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .cta-strip p {
        color: #fff;
        margin-top: 20px;
        font-weight: 600;
        font-size: 18px;
    }

    /* --- 8. TESTIMONIALS & GALLERY --- */


    /* Responsive Fixes */
    @media (max-width: 900px) {
        .hero-content {
            margin: 0 auto;
            text-align: center;
            padding: 0px;
        }

        .hero-section::before {
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
        }

        .trust-flex {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .grid-3 {
            grid-template-columns: 1fr;
        }

        .benefits-layout {
            flex-direction: column;
        }

        .laundry-card {
            margin: 40px auto;
            width: 100%;
            max-width: none;
        }

        .reviews-flex {
            flex-direction: column;
        }

        .header-inner {
            flex-direction: column;
            gap: 15px;
        }

        .nav-links {
            display: none;
        }

        .timeline::before {
            left: 24px;
        }
    }

    .faq-page1 {
        background-color: white !important;


    }

    .faq-section {
        max-width: 900px;
        margin: 50px auto;
        padding: 0 20px;
    }


    .faq-title {
        text-align: center;
        font-size: 38px;
        font-weight: 700;
        margin-bottom: 40px;
    }


    .faq-item {
        border-top: 1px solid #e0e0e0;
        padding: 20px 0;
    }


    .faq-question {
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-size: 20px;
        font-weight: 600;
        color: #555;
    }


    .faq-question span {
        transition: transform 0.3s ease;
        font-size: 24px;
        font-weight: bold;
    }


    .faq-answer {
        max-height: 0;
        overflow: hidden;
        font-size: 16px;
        line-height: 1.6;
        color: #555;
        transition: max-height 0.4s ease;
    }


    .faq-item.active .faq-answer {
        max-height: 300px;
        margin-top: 10px;
    }


    .faq-item.active .faq-question span {
        transform: rotate(180deg);
    }


    @media (max-width: 600px) {
        .faq-title {
            font-size: 30px;
        }

        .faq-question {
            font-size: 18px;
        }

        .faq-answer {
            font-size: 15px;
        }
    }

    .service-deep-cleaning {
        padding: 80px 0;
        background-color: var(--light-bg);
    }

    .service-deep-cleaning .section-tag {
        display: inline-block;
        background: var(--primary-teal);
        color: #fff;
        padding: 6px 14px;
        font-size: 13px;
        border-radius: 30px;
        margin-bottom: 15px;
    }

    .service-deep-cleaning h2 {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 15px;
        color: #222;
    }

    .service-deep-cleaning .intro-text {
        font-size: 16px;
        color: #4b5563;
        margin-bottom: 25px;
    }

    .service-deep-cleaning .sub-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .section-tag {
        display: inline-block;
        background: var(--primary-teal);
        color: #fff;
        padding: 6px 14px;
        font-size: 13px;
        border-radius: 30px;
        margin-bottom: 15px;
    }

    .feature-list li {
        display: flex;
        gap: 15px;
        margin-bottom: 18px;
    }

    .feature-list .icon {
        width: 28px;
        height: 28px;
        background: var(--primary-teal);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .feature-list strong {
        font-size: 16px;
        color: #111827;
    }

    .feature-list p {
        font-size: 14px;
        color: #6b7280;
        margin: 4px 0 0;
    }

    .image-card {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
    }

    .image-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .image-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
        color: #fff;
    }

    .image-content h5 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .image-content p {
        font-size: 14px;
        opacity: 0.9;
    }

    @media (max-width: 991px) {
        .service-deep-cleaning h2 {
            font-size: 28px;
        }

        .image-card {
            margin-top: 40px;
        }
    }

    .testimonials-three.section-space {
        background-color: #18100b;
    }

    .cleaning-process {
        padding: 75px 0;
        background: var(--light-bg);
    }

    .process-header {
        max-width: 850px;
        margin: 0 auto 50px;
    }

    .process-header h2 {
        font-size: 42px;
        font-weight: 700;
        margin: 15px 0 12px;
        color: #222;
    }

    .process-header p {
        font-size: 17px;
        color: #6b7280;
    }

    .process-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 26px;
    }

    .process-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 28px 24px 26px;
        position: relative;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        /* IMPORTANT */
        cursor: pointer;
    }

    .process-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border-color: var(--primary-teal);
        /* hover border */
    }


    .process-card.highlight {
        border: 2px solid var(--primary-teal);
    }

    .step-badge {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: var(--primary-teal);
        color: #ffffff;
        font-weight: 700;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    .process-card h4 {
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #111827;
    }

    .process-card p {
        font-size: 14.5px;
        color: #6b7280;
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .process-header h2 {
            font-size: 28px;
        }

        .cleaning-process {
            padding: 55px 0;
        }
    }

    /* ===============================
   MOBILE RESPONSIVE FIXES (≤768px)
   =============================== */

    @media (max-width: 768px) {

        /* ===== GLOBAL ===== */
        body {
            overflow-x: hidden;
        }

        section {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        .container,
        .container-fluid {
            padding-left: 15px;
            padding-right: 15px;
        }

        h1,
        h2,
        h3 {
            line-height: 1.3;
        }

        p {
            font-size: 14px;
            line-height: 1.7;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            padding: 70px 0 60px;
            text-align: center;
        }

        .hero-content h1 {
            font-size: 28px;
        }

        @media (max-width: 768px) {
            .hero-content p {
                font-size: 14px;

            }
        }

        .parahide {

            display: none;
        }

        .btn-quote {
            display: inline-flex;
            justify-content: center;
            width: 100%;
            max-width: 200px;
            font-size: 13px;
            margin: 20px 0px;
        }

        /* ===== TRUST STRIP ===== */
        .trust-flex {
            flex-direction: column;
            gap: 12px;
            text-align: center;
        }

        .trust-item {
            justify-content: center;
            font-size: 14px;
        }

        /* ===== WHY CHOOSE US ===== */
        .grid-3 {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .feature-box {
            padding: 0px;
            text-align: center;
        }

        .feature-box h3 {
            font-size: 18px;
        }

        .feature-box p {
            font-size: 14px;
        }

        /* ===== BENEFITS TIMELINE ===== */
        .benefits .row {
            flex-direction: column;
        }

        .benefits-layout {
            width: 100%;
            padding: 0 15px;
        }

        .timeline {
            padding-left: 0;
        }

        .t-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .t-circle {
            min-width: 32px;
            height: 32px;
            font-size: 14px;
        }

        .t-content h4 {
            font-size: 16px;
        }

        .t-content p {
            font-size: 14px;
            margin-bottom: 12px;
        }

        .timeline1 {
            margin-top: 30px;
            width: 100%;
        }

        .laundry-card {
            margin: auto;
            max-width: 320px;
        }

        /* ===== CTA STRIP ===== */
        .cta-strip h2 {
            font-size: 22px;
        }

        .cta-strip .btn-orange {
            width: 100%;
            max-width: 260px;
            margin: 15px auto;
            display: block;
        }

        /* ===== DEEP CLEANING SECTION ===== */
        .service-deep-cleaning .row {
            flex-direction: column-reverse;
        }

        .service-deep-cleaning h2 {
            font-size: 24px;
        }

        .feature-list li {
            gap: 10px;
        }

        .image-card img {
            border-radius: 14px;
        }

        .image-content {
            padding: 10px;
            font-size: 14px;
        }

        /* ===== TESTIMONIALS ===== */
        .testimonials-card-three {
            flex-direction: column;
            text-align: center;
        }

        .testimonials-card-three__left,
        .testimonials-card-three__right {
            width: 100%;
        }

        .testimonials-card-three__text {
            font-size: 14px;
            line-height: 1.6;
        }

        /* ===== PROCESS STEPS ===== */
        .process-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .process-card {
            padding: 20px;
        }

        /* ===== FAQ ===== */
        .faq-question {
            padding: 14px;
            font-size: 15px;
        }

        .faq-answer p {
            font-size: 14px;
            line-height: 1.6;
        }

        .section-head h4 {
            font-size: 18px;
        }

        .section-head h2 {
            font-size: 30px;
        }

        .section-tag {
            margin-top: 20px;
        }

        .hero-content h1 {
            margin-top: 50px;
        }
    }
</style>
@endsection
@section('content')

<section class="hero-section">
    <div class="container">
        <div class="hero-content">

            <h1>Rug Cleaning Services in Dubai</h1>
            <p><strong>Professional rug cleaning services in Dubai</strong> are essential to maintain cleanliness, hygiene, and the lifespan of your rugs. Rugs collect dust, sand, allergens, and stains deep within their fibers, which regular vacuuming cannot remove. Our rug cleaning services in Dubai are designed to deep clean all types of rugs safely while preserving their texture, colors, and structure.</p>
            <p class="parahide">Using industry-approved equipment and trained technicians, we provide effective rug cleaning for homes and commercial spaces. Whether your rug is decorative, handmade, or heavily used, our process ensures deep hygiene, fast drying, and residue-free results.</p>
            <a href="{{route('booking')}}" class="btn-quote">Get Free Quote</a>
        </div>
    </div>
</section>

<div class="trust-strip">
    <div class="container trust-flex">
        <div class="trust-item"><i class="fa-regular fa-clock"></i> Eco-Friendly</div>
        <div class="trust-item"><i class="fa-solid fa-star"></i> 5-Star Rated</div>
        <div class="trust-item"><i class="fa-solid fa-user-shield"></i> Expert Service</div>
        <div class="trust-item"><i class="fa-solid fa-truck"></i> Free PickUp & Delivery</div>

    </div>
</div>

<section class="why-us" style="background-color: 36302D;">
    <div class="container">
        <div class="section-head">
            <h4>Why Choose Us</h4>
            <h2>Why Choose Our Rug Cleaning Services in Dubai</h2>
            <p>
                Our rug cleaning services in Dubai focus on safe cleaning, fiber protection, and long-lasting
                freshness. We use controlled moisture, eco-friendly solutions, and professional techniques
                to remove embedded dirt, stains, and odors without damaging delicate rug materials.
                With experienced technicians and careful handling, we deliver reliable results for all rug types.
            </p>
        </div>

        <div class="grid-3">
            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3>Health & Safety</h3>
                <p>Removes allergens, bacteria, and dust mites to create a healthier indoor environment.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-stopwatch"></i>
                </div>
                <h3>Fast Drying</h3>
                <p>Quick drying process prevents moisture issues, bad odors, and mold formation.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-spray-can"></i>
                </div>
                <h3>Quality You Can Trust</h3>
                <p>Professional equipment ensures consistent, reliable, and high-quality rug cleaning results.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-user-nurse"></i>
                </div>
                <h3>Expert Team</h3>
                <p>Skilled technicians carefully clean all rug types, including delicate and handmade rugs.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-wind"></i>
                </div>
                <h3>Superior Convenience</h3>
                <p>Smooth, hassle-free service with efficient processes from pickup to delivery.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-tree"></i>
                </div>
                <h3>Eco-Friendly Cleaning</h3>
                <p>Non-toxic, eco-safe products that are safe for rugs, kids, and pets.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3>Rug Inspection & Planning</h3>
                <p>Each rug is carefully assessed to select the safest and most effective cleaning method.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-brush"></i>
                </div>
                <h3>Careful Pre-Cleaning Prep</h3>
                <p>Proper preparation protects fibers and improves overall rug cleaning performance.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-wind"></i>
                </div>
                <h3>Controlled Fast Drying</h3>
                <p>Even airflow prevents moisture damage, odor buildup, and rug shrinkage.</p>
            </div>
        </div>
    </div>
</section>

<section class="benefits">
    <div class="container-fluid">
        <div class="benefits-head">
            <h2>Benefits of Our Rug Cleaning Services in Dubai</h2>
            <p>
                Professional rug cleaning removes deep dirt, protects fibers, and helps maintain the beauty
                and durability of your rugs.
            </p>
        </div>

        <div class="row">
            <div class="col-lg-7 d-flex justify-content-end">
                <div class="benefits-layout">
                    <div class="timeline">

                        <div class="t-item">
                            <div class="t-circle">1</div>
                            <div class="t-content">
                                <h4>Deep Dirt Removal</h4>
                                <p>Extracts dust, sand, and debris trapped deep within rug fibers.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">2</div>
                            <div class="t-content">
                                <h4>Safe for All Rug Types</h4>
                                <p>Suitable for wool, synthetic, handmade, and decorative rugs.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">3</div>
                            <div class="t-content">
                                <h4>Allergen Reduction</h4>
                                <p>Improves indoor air quality by removing allergens and dust mites.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">4</div>
                            <div class="t-content">
                                <h4>Color & Texture Protection</h4>
                                <p>Preserves original colors, softness, and rug texture.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">5</div>
                            <div class="t-content">
                                <h4>No Chemical Residue</h4>
                                <p>Leaves rugs clean without sticky or harmful chemical residues.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">6</div>
                            <div class="t-content">
                                <h4>Fast & Reliable Service</h4>
                                <p>Ideal for homes and commercial spaces with minimal downtime.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">7</div>
                            <div class="t-content">
                                <h4>Odor & Stain Treatment</h4>
                                <p>Effectively removes spills, pet odors, and unpleasant smells.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">8</div>
                            <div class="t-content">
                                <h4>Extended Rug Life</h4>
                                <p>Proper cleaning helps preserve rug quality and long-term durability.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-flex justify-content-end">
                <div class="timeline1">
                    <div class="laundry-card">
                        <img src="{{asset('assets/frontened/images/all/laundry-service-dubai.webp')}}" alt="Laundry Service">
                        <h3>Need Laundry Too?</h3>
                        <a href="{{url('https://www.laundryservice.ae/')}}" class="btn-laundry">Explore Laundry Team</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="cta-strip">
    <div class="container">
        <h2>Ready for Cleaner, Healthier Carpets?</h2>
        <p>Get professional rug cleaning using safe methods, fast drying, and careful handling designed for all rug types.</p>
        <a href="{{ route('booking') }}"><button class="btn-orange">Request a Quote</button></a>
    </div>
</section>

<!-- Carpet Deep Cleaning Section - Designed for carpetwashing.ae theme -->
<section class="service-deep-cleaning">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content -->
            <div class="col-lg-6">
                <span class="section-tag">Professional Service</span>
                <h2>What Are Rug Cleaning Services in Dubai?</h2>
                <p class="intro-text">
                    Rug cleaning services in Dubai involve specialized cleaning methods designed to clean rugs
                    thoroughly while protecting delicate fibers and dyes. Unlike standard carpet cleaning,
                    rugs often require customized treatment based on material, construction, and usage to
                    ensure safe, effective, and long-lasting results.
                </p>

                <h4 class="sub-title">Our Rug Cleaning Services Help With:</h4>
                <ul class="feature-list">
                    <li>
                        <span class="icon">✔</span>
                        <div>
                            <strong>Odor Removal</strong>
                            <p>
                                Eliminates unpleasant smells caused by spills, pets, and moisture buildup,
                                leaving rugs fresh and clean.
                            </p>
                        </div>
                    </li>

                    <li>
                        <span class="icon">✔</span>
                        <div>
                            <strong>Allergy Prevention</strong>
                            <p>
                                Removes dust mites, allergens, and bacteria trapped deep inside rug fibers,
                                supporting a healthier indoor environment.
                            </p>
                        </div>
                    </li>

                    <li>
                        <span class="icon">✔</span>
                        <div>
                            <strong>Fiber Protection</strong>
                            <p>
                                Maintains rug softness, structure, and original appearance while preventing
                                fiber damage and color fading.
                            </p>
                        </div>
                    </li>

                    <li>
                        <span class="icon">✔</span>
                        <div>
                            <strong>Healthier Indoor Air</strong>
                            <p>
                                Improves air quality by extracting deeply embedded dust, pollutants,
                                and allergens from rugs.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Right Image -->
            <div class="col-lg-6">
                <div class="image-card">
                    <img src="{{asset('assets/frontened/images/service-last-section/rug-carpet-clean-dubai.webp')}}" alt="Rug Cleaning Services in Dubai">
                    <div class="image-content">
                        <h5 class="text-center text-white">Rug Cleaning Services</h5>
                        <p class="text-center text-white">
                            Safe, eco-friendly rug cleaning solutions across Dubai.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- testimonials start -->
<section class="testimonials-three section-space">
    <div class="container">
        <div class="testimonials-three__wrapper">
            <div class="sec-title sec-title--center">
                <h3 class="sec-title__title text-white">Know us from Our Customers</h3><!-- /.sec-title__title -->
            </div><!-- /.sec-title -->


            <div class="testimonials-three__carousel floens-owl__carousel floens-owl__carousel--basic-nav owl-carousel owl-theme" data-owl-options='{
					"items": 1,
					"margin": 0,
					"loop": true,
					"smartSpeed": 700,
					"nav": true,
					"navText": ["<span class=\"icon-slide-left-arrow\"></span>","<span class=\"icon-slide-right-arrow\"></span>"],
					"dots": false,
					"autoplay": 600,
					"responsive": {
						"0": {
							"items": 1,
							"margin": 10
						},
						"576": {
							"items": 1,
							"margin": 10
						},
						"768": {
							"items": 1,
							"margin": 10
						},
						"992": {
							"items": 1,
							"margin": 10
						},
						"1200": {
							"items": 1,
							"margin": 10
						}
					}
				}'>


                @foreach($testimonials as $t)
                <div class="item">
                    <div class="testimonials-card-three">
                        <div class="testimonials-card-three__left">
                            <div class="testimonials-card-three__quotes">
                                <svg class="testimonials-card-three__quotes__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 145 106" fill="none">
                                    <path d="M0 66.712H29.2013L9.73361 105.647H38.9349L58.4026 66.712V8.30945H0V66.712Z" fill="#8A5133" />
                                    <path d="M77.8696 8.30945V66.712H107.071L87.6032 105.647H116.805L136.272 66.712V8.30945H77.8696Z" fill="#8A5133" />
                                    <path d="M37.5109 57.9026H8.80957V0.5H66.2121V58.2845L46.9354 96.8374H18.8522L37.9581 58.6262L38.3199 57.9026H37.5109Z" stroke="#C7844F" />
                                    <path d="M115.381 57.9026H86.6797V0.5H144.082V58.2845L124.806 96.8374H96.7223L115.828 58.6262L116.19 57.9026H115.381Z" stroke="#C7844F" />
                                </svg>
                            </div><!-- /.testimonials-card-three__quotes -->
                        </div><!-- /.testimonials-card-three__left -->
                        <div class="testimonials-card-three__right">
                            <div class="floens-ratings @@extraClassName">
                                @for ($i = 0; $i < $t->stars; $i++)
                                    <span class="icon-star"></span>
                                    @endfor

                            </div><!-- /.product-ratings -->
                            <p class="testimonials-card-three__text text-white">{{ $t->comment }}</p><!-- /.testimonials-card-three__text -->
                            <div class="testimonials-card-three__info">
                                <h4 class="testimonials-card-three__name text-white">{{ $t->name }}</h4><!-- /.testimonials-card-three__name -->

                            </div><!-- /.testimonials-card-three__info -->
                        </div><!-- /.testimonials-card-three__right -->
                    </div><!-- /.testimonials-card-three -->
                </div><!-- /.item -->
                @endforeach
            </div><!-- /.testimonials-three__carousel -->
        </div><!-- /.testimonials-three__wrapper -->
    </div><!-- /.container -->
</section><!-- /.testimonials-three section-space -->
<!-- testimonials end -->

<!-- Deep Cleaning Process Steps Section (Final – No Content Missing) -->
<section class="cleaning-process">
    <div class="container">
        <div class="process-header text-center">
            <span class="section-tag">Our Rug Cleaning Steps</span>
            <h2>Professional Rug Cleaning Process We Follow</h2>
            <p>
                We follow a professional rug cleaning process to deliver consistent and safe results.
                Each step is carefully designed to remove dirt from every layer of your rug while
                protecting fibers and colors.
            </p>
        </div>

        <div class="process-grid">
            <!-- Step 1 -->
            <div class="process-card">
                <div class="step-badge">1</div>
                <h4>Pre-Inspection & Rug Evaluation</h4>
                <p>
                    We inspect rug fabric, construction, condition, stains, and cleaning requirements
                    to select the safest and most effective method.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="process-card">
                <div class="step-badge">2</div>
                <h4>Dust & Dry Vacuuming</h4>
                <p>
                    Loose dust, sand, and debris trapped deep inside rug fibers are removed
                    using professional dry vacuuming techniques.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="process-card">
                <div class="step-badge">3</div>
                <h4>Pre-Treatment Application</h4>
                <p>
                    Rug-safe cleaning solutions are applied to loosen embedded dirt
                    without damaging fibers or dyes.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="process-card">
                <div class="step-badge">4</div>
                <h4>Targeted Stain Treatment</h4>
                <p>
                    Food spills, pet stains, and visible marks are carefully treated using methods suitable for delicate rugs.
                </p>
            </div>

            <!-- Step 5 -->
            <div class="process-card">
                <div class="step-badge">5</div>
                <h4>Deep Cleaning & Extraction</h4>
                <p>
                    Rug fibers are deeply cleaned to remove bacteria, residues,
                    and embedded soil from the base of the rug.
                </p>
            </div>

            <!-- Step 6 -->
            <div class="process-card">
                <div class="step-badge">6</div>
                <h4>Sanitization & Deodorizing</h4>
                <p>
                    Rugs are sanitized to eliminate germs and odors,
                    leaving them fresh, clean, and hygienic.
                </p>
            </div>

            <!-- Step 7 -->
            <div class="process-card">
                <div class="step-badge">7</div>
                <h4>Controlled Moisture Rinsing</h4>
                <p>
                    Careful rinsing ensures no residue buildup while
                    protecting rug fibers from moisture damage.
                </p>
            </div>

            <!-- Step 8 -->
            <div class="process-card">
                <div class="step-badge">8</div>
                <h4>Fast & Even Drying</h4>
                <p>
                    Rugs are dried evenly to prevent shrinkage,
                    unpleasant odors, or mold growth.
                </p>
            </div>
        </div>
    </div>
</section>


<section class="faq-page1 section-space">
    <div class="container">
        <h2 class="page-header__title text-black text-center">
            Frequently Asked Questions
        </h2>
        <p class="text-black text-center mb-5">
            Common questions about our professional rug cleaning services in Dubai.
        </p>

        <div class="row gutter-y-60">
            <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                <div class="faq-page__image">
                    <img src="{{asset('assets/frontened/images/all/carpet-washing-service-01.webp')}}" alt="Rug Cleaning FAQ">
                </div>
            </div>

            <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">

                <!-- FAQ 1 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>What types of rugs do you clean?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            We clean decorative rugs, handmade rugs, wool rugs, synthetic rugs,
                            and area rugs using material-specific cleaning methods.
                        </p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>How often should rugs be cleaned?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Rugs should be professionally cleaned every 6–12 months,
                            depending on usage, foot traffic, and environmental conditions.
                        </p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>Is rug cleaning safe for delicate and handmade rugs?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Yes. We use gentle, material-specific cleaning techniques that
                            protect fibers, colors, and the overall structure of delicate and handmade rugs.
                        </p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>Do you offer rug pickup and delivery in Dubai?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Yes, we provide convenient rug pickup and delivery services
                            across Dubai for a hassle-free experience.
                        </p>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>How long does rug cleaning take in Dubai?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Most rugs are cleaned and fully dried within 24–48 hours,
                            depending on rug size, material, and level of soiling.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>




@endsection
@section('script')
<script>
    const faqs = document.querySelectorAll('.faq-item');

    faqs.forEach(faq => {
        faq.addEventListener('click', () => {

            // Close all other FAQs
            faqs.forEach(item => {
                if (item !== faq) {
                    item.classList.remove('active');
                }
            });

            // Toggle current FAQ
            faq.classList.toggle('active');
        });
    });
</script>
@endsection