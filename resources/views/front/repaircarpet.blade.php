@extends('layouts.app')
@section('title', 'Carpet Repair and Restoration in Dubai | Professional Service')
@section('description','Expert carpet repair and restoration in Dubai for burns, tears, wrinkles, and damaged carpets. Restore appearance and extend carpet life affordably.')
@section('og:title', 'Carpet Repair and Restoration in Dubai | Professional Service')
@section('og:description','Expert carpet repair and restoration in Dubai for burns, tears, wrinkles, and damaged carpets. Restore appearance and extend carpet life affordably.')
@section('og:url', 'https://carpetwashing.ae/services/carpet-repair-and-restoration/')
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
      background: url('/assets/frontened/images/service-hero/rug-repair-restoration.webp') no-repeat center right;
 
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

            <h1>Carpet Repair and Restoration Services in Dubai</h1>
            <p><strong>Carpet repair and restoration in Dubai</strong> helps revive damaged, worn, or aged carpets without requiring full replacement. From burns, tears, and loose edges to color fading and fiber damage, our expert technicians restore carpets using precise repair techniques and material-matched solutions. We handle residential and commercial carpets with care, ensuring durability, appearance, and long-lasting results.</p>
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

<section class="why-us" style="background-color: #36302D;">
    <div class="container">
        <div class="section-head">
            <h4>Why Choose Us</h4>
            <h2>Why Our Carpet Repair and Restoration in Dubai Is Better</h2>
            <p>
                Our carpet repair and restoration services in Dubai focus on fixing visible damage while
                preserving the original structure, texture, and design of your carpet. Using skilled
                craftsmanship, advanced tools, and industry-approved methods, we restore carpets safely
                and effectively for homes, offices, and commercial spaces.
            </p>
        </div>

        <div class="grid-3">
            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3>Quality Craftsmanship</h3>
                <p>Detailed repair techniques restore damaged areas while maintaining carpet integrity.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-brush"></i>
                </div>
                <h3>Material-Matched Repairs</h3>
                <p>We match fibers, colors, and textures for seamless carpet restoration results.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
                <h3>Expert Technicians</h3>
                <p>Experienced specialists handle all carpet types with precision and care.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-stopwatch"></i>
                </div>
                <h3>Time-Efficient Service</h3>
                <p>Fast turnaround minimizes disruption without compromising repair quality.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-gears"></i>
                </div>
                <h3>Reliable Restoration Methods</h3>
                <p>Proven techniques ensure durable and long-lasting carpet repairs.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-leaf"></i>
                </div>
                <h3>Safe & Eco-Friendly Solutions</h3>
                <p>Non-toxic materials protect indoor environments during restoration.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3>Carpet Assessment & Diagnosis</h3>
                <p>Each carpet is carefully evaluated to determine the best repair approach.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-soap"></i>
                </div>
                <h3>Preparation & Surface Treatment</h3>
                <p>Proper preparation ensures strong bonding and consistent repair results.</p>
            </div>

            <div class="feature-box">
                <div class="icon-circle">
                    <i class="fa-solid fa-check-double"></i>
                </div>
                <h3>Final Quality Inspection</h3>
                <p>Every carpet is checked to meet repair quality and appearance standards.</p>
            </div>
        </div>
    </div>
</section>


<section class="benefits">
    <div class="container-fluid">
        <div class="benefits-head">
            <h2>Benefits of Our Carpet Repair and Restoration</h2>
            <p>
                Professional carpet repair restores damaged areas, improves appearance,
                and extends carpet life without the need for full replacement.
            </p>
        </div>

        <div class="row">
            <div class="col-lg-7 d-flex justify-content-end">
                <div class="benefits-layout">
                    <div class="timeline">

                        <div class="t-item">
                            <div class="t-circle">1</div>
                            <div class="t-content">
                                <h4>Damage Restoration</h4>
                                <p>Restores damaged areas without the need for full carpet replacement.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">2</div>
                            <div class="t-content">
                                <h4>Extended Carpet Lifespan</h4>
                                <p>Professional repairs help extend the overall life of your carpets.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">3</div>
                            <div class="t-content">
                                <h4>Improved Appearance</h4>
                                <p>Enhances carpet texture and restores a clean, well-maintained look.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">4</div>
                            <div class="t-content">
                                <h4>Fixes Common Carpet Issues</h4>
                                <p>burns, tears, wrinkles, loose seams, and damaged edges.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">5</div>
                            <div class="t-content">
                                <h4>Cost-Effective Solution</h4>
                                <p>An affordable alternative to purchasing new carpets.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">6</div>
                            <div class="t-content">
                                <h4>Safe for All Spaces</h4>
                                <p>Suitable for residential homes, offices, and commercial environments.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">7</div>
                            <div class="t-content">
                                <h4>Design & Color Preservation</h4>
                                <p>Maintains the original carpet design, color, and pattern consistency.</p>
                            </div>
                        </div>

                        <div class="t-item">
                            <div class="t-circle">8</div>
                            <div class="t-content">
                                <h4>Enhanced Comfort & Usability</h4>
                                <p>Restored carpets feel smoother, safer, and more comfortable.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-flex justify-content-end">
                <div class="timeline1">
                    <div class="laundry-card">
                        <img src="{{asset('assets/frontened/images/all/laundry-service-dubai.webp')}}" alt="Carpet Repair Service">
                        <h3>Need Professional Carpet Repair?</h3>
                        <a href="{{url('https://www.laundryservice.ae/')}}" class="btn-laundry">Book Repair Service</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>



<section class="cta-strip">
    <div class="container">
        <h2>Ready for Cleaner, Healthier Carpets?</h2>
        <p>Restore damaged carpets with professional carpet repair and restoration in Dubai. Our expert team delivers precise repairs, reliable results, and visible improvement for homes and offices.</p>
        <a href="{{ route('booking') }}"><button class="btn-orange">Request a Quote</button></a>
    </div>
</section>

<section class="service-deep-cleaning">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content -->
            <div class="col-lg-6">
                <span class="section-tag">Professional Service</span>
                <h2>What Is Carpet Repair and Restoration in Dubai?</h2>
                <p class="intro-text">
                    Carpet repair and restoration in Dubai involves professional techniques used to fix
                    physical damage, wear, and aging in carpets. Unlike cleaning, restoration focuses on
                    repairing fibers, backing, edges, seams, and surface defects to restore both
                    functionality and appearance.
                </p>

                <h4 class="sub-title">Our Carpet Repair and Restoration Helps With:</h4>
                <ul class="feature-list">
                    <li>
                        <span class="icon">✔</span>
                        <div>
                            <strong>Burn Marks & Holes</strong>
                            <p>
                                Repairing heat damage and restoring the carpet surface seamlessly.
                            </p>
                        </div>
                    </li>

                    <li>
                        <span class="icon">✔</span>
                        <div>
                            <strong>Tears & Rips</strong>
                            <p>
                                Fixes cuts and tears using reinforced bonding and repair techniques.
                            </p>
                        </div>
                    </li>

                    <li>
                        <span class="icon">✔</span>
                        <div>
                            <strong>Wrinkles & Buckling</strong>
                            <p>
                                Re-stretches carpets to remove waves, buckling, and loose areas.
                            </p>
                        </div>
                    </li>

                    <li>
                        <span class="icon">✔</span>
                        <div>
                            <strong>Color Fading & Wear</strong>
                            <p>
                                Improves appearance by correcting worn, faded, or damaged carpet sections.
                            </p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Right Image -->
            <div class="col-lg-6">
                <div class="image-card">
                    <img src="{{asset('assets/frontened/images/service-last-section/carpet-repair-dubai.webp')}}" alt="Carpet Repair and Restoration in Dubai">
                    <div class="image-content">
                        <h5 class="text-center text-white">Carpet Repair & Restoration</h5>
                        <p class="text-center text-white">
                            Professional carpet repair solutions across Dubai.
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
            <span class="section-tag">Our Restoration Process</span>
            <h2>Carpet Repair and Restoration Process We Follow</h2>
            <p>
                We follow a professional carpet repair and restoration process to deliver consistent
                results. Each step is carefully designed to restore damaged areas while preserving
                overall carpet quality and appearance.
            </p>
        </div>

        <div class="process-grid">
            <!-- Step 1 -->
            <div class="process-card">
                <div class="step-badge">1</div>
                <h4>Carpet Inspection & Damage Assessment</h4>
                <p>
                    We examine the type of damage, carpet material, and repair requirements
                    to determine the most effective restoration approach.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="process-card">
                <div class="step-badge">2</div>
                <h4>Fiber & Material Matching</h4>
                <p>
                    Fibers, colors, and textures are carefully matched to ensure seamless
                    and natural-looking restoration results.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="process-card">
                <div class="step-badge">3</div>
                <h4>Surface Preparation</h4>
                <p>
                    Damaged areas are prepared to support strong, clean,
                    and long-lasting repair work.
                </p>
            </div>

            <!-- Step 4 -->
            <div class="process-card">
                <div class="step-badge">4</div>
                <h4>Repair or Replacement Work</h4>
                <p>
                    Burns, tears, worn patches, and damaged sections are
                    carefully repaired or replaced with precision.
                </p>
            </div>

            <!-- Step 5 -->
            <div class="process-card">
                <div class="step-badge">5</div>
                <h4>Bonding & Reinforcement</h4>
                <p>
                    Secure bonding techniques are applied to strengthen repaired
                    areas and ensure long-term durability.
                </p>
            </div>

            <!-- Step 6 -->
            <div class="process-card">
                <div class="step-badge">6</div>
                <h4>Texture & Level Adjustment</h4>
                <p>
                    Carpet height and texture are adjusted to restore a smooth,
                    uniform, and even appearance.
                </p>
            </div>

            <!-- Step 7 -->
            <div class="process-card">
                <div class="step-badge">7</div>
                <h4>Finishing & Detailing</h4>
                <p>
                    Repaired sections and edges are blended carefully
                    to achieve a natural and polished finish.
                </p>
            </div>

            <!-- Step 8 -->
            <div class="process-card">
                <div class="step-badge">8</div>
                <h4>Final Quality Check</h4>
                <p>
                    Each carpet is inspected to ensure it meets quality,
                    durability, and appearance standards.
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
            Common questions about our professional carpet repair and restoration services in Dubai.
        </p>

        <div class="row gutter-y-60">
            <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">
                <div class="faq-page__image">
                    <img src="{{asset('assets/frontened/images/all/carpet-washing-service-01.webp')}}" alt="Carpet Repair FAQ">
                </div>
            </div>

            <div class="col-lg-6 wow fadeInLeft" data-wow-duration="1500ms">

                <!-- FAQ 1 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>What types of carpet damage can be repaired?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            We repair burns, tears, holes, wrinkles, loose seams,
                            frayed edges, and worn carpet areas.
                        </p>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>Is carpet restoration better than replacement?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Yes. Carpet restoration is a cost-effective solution
                            when damage is localized and the carpet structure is intact.
                        </p>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>Can you repair carpets in offices and commercial spaces?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Yes. We provide carpet repair and restoration services
                            for offices, hotels, retail stores, and commercial properties.
                        </p>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>Will the repaired area be visible?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            We use material-matched fibers, colors, and textures
                            to make repaired areas minimally noticeable.
                        </p>
                    </div>
                </div>

                <!-- FAQ 5 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>How long does carpet repair take?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Most carpet repairs are completed within a few hours,
                            depending on the type and extent of the damage.
                        </p>
                    </div>
                </div>

                <!-- FAQ 6 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <p>Is carpet repair suitable for all carpet types?</p>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Yes. Carpet repair and restoration can be performed on
                            wool, synthetic, patterned, and commercial carpets using
                            the appropriate repair techniques.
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