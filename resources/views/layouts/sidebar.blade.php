<style>
    /* Hero Section Wrapper */
    .hero-section {
        position: relative;
        width: 100%;
        height: 90vh;
        min-height: 550px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 0 7%;
        overflow: hidden;
    }

    /* Background Image */
    .hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("assets/frontened/images/all/carpet-washing-projects-02.webp");
        background-size: cover;
        background-position: center;
        filter: brightness(0.78);
        z-index: -1;
    }

    /* Content */
    .hero-content {
        max-width: 550px;
        color: #fff;
    }

    .hero-content h1 {
        font-size: 52px;
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 15px;
    }

    .hero-content p {
        font-size: 18px;
        margin-bottom: 30px;
        opacity: 0.9;
    }

    /* CTA Button */
    .hero-btn {
        display: inline-block;
        background: #d7a463;
        padding: 14px 34px;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.3s ease;
    }

    .hero-btn:hover {
        background: #bf8b4d;
    }

    /* Responsive */
    @media (max-width: 767px) {
        .hero-section {
            height: 80vh;
            padding: 0 5%;
        }

        .hero-content h1 {
            font-size: 32px;
        }

        .hero-content p {
            font-size: 14px;
        }
    }
</style>

<!-- Hero Section Start -->
<section class="hero-section">
    <div class="hero-bg"></div>

    <div class="container hero-content">
        <h1 class="text-white">Premium <span style="color:#2b1e16"> Carpet Cleaning</span> Services in Dubai</h1>
        <p class="text-white">Experience expert Carpet Cleaning Dubai services with certified technicians who make your carpets fresh, clean, and hassle-free every time.</p>

        <a href="{{ route('price') }}" class="hero-btn">Get Free Quote</a>
    </div>
</section>
<!-- Hero Section End -->


