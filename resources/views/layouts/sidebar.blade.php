<!-- main slider start -->
 <style>
    /* Base styles (for large screens) */
.main-slider__item h2 {
    font-size: 18px;
}

.main-slider__item h1 {
    font-size: 55px;
    color: var(--floens-black2, #2b1e16);
    font-weight: 700;
    line-height: 1.09;
    letter-spacing: var(--floens-letter-space-xl, -1.65px);
    margin: 0 0 0;
}

.main-slider__item p {
    font-size: 16px;
}
@media (max-width: 768px) {
    .main-slider__item h2 {
      
        margin-top: 15px;
    }}
/* Responsive styles for mobile devices */
@media (max-width: 575.98px) {
    .main-slider__item h2 {
        font-size: 14px;
        margin-top: 13px;
    }

    .main-slider__item h1 {
        font-size: 30px;
        letter-spacing: -0.5px;
        line-height: 1.2;
    }

    .main-slider__item p {
        font-size: 14px;
    }
}

 </style>

<section class="main-slider hero-slider">

    <!-- Background Image -->
    <div class="main-slider__bg" style="background-image: url(assets/frontened/images/all/bggg.png);"></div>

    <!-- Social Icons -->
    <!-- <div class="hero-slider__social">
        <a href="https://facebook.com/"><i class="icon-facebook"></i><span class="sr-only">Facebook</span></a>
        <a href="https://twitter.com/"><i class="icon-twitter"></i><span class="sr-only">Twitter</span></a>
        <a href="https://instagram.com/"><i class="icon-instagram"></i><span class="sr-only">Instagram</span></a>
        <a href="https://youtube.com/"><i class="icon-youtube"></i><span class="sr-only">Youtube</span></a>
    </div> -->

    <!-- Scroll Button -->
    <a href="#about" class="main-slider__scroll-btn"><span></span></a>

    <!-- Static Main Image (NO Slick) -->
    <div class="main-slider__carousel">
        <div class="main-slider__item">
            <div class="main-slider__wrapper container-fluid">
                <div class="">
                    <div class="">
                        <h2 style="font-size: 18px;">Carpet Washing Solutions</h2>
                        <h1 style=" margin: 0;
    font-size: 55px;
    color: var(--floens-black2, #2b1e16);
    font-weight: 700;
    line-height: 1.09;
    letter-spacing: var(--floens-letter-space-xl, -1.65px);
    margin-bottom: 0;">We Bring Freshness <br>Back to your Carpets</h1>
                        <p class="">
                            Our industrial grade carpet cleaning services are designed for high traffic areas like offices, hotels, and warehouses. Using industrial machines and deep extraction technology we remove dirt, stains, and allergen.
                        </p>
                        <a href="{{ route('price') }}" class="main-slider__btn floens-btn">
                            <span>Prices & Services</span>
                            <i class="icon-right-arrow"></i>
                        </a>
                    </div>
                </div>
                <div class="main-slider__right mt-5">
                    <div class="main-slider__image__inner ">
                        <img src="{{ asset('assets/frontened/images/all/2.png') }}" alt="Main Slide" class="main-slider__image__one">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thumbnails Carousel (Slick Active) -->
    <ul class="main-slider__carousel-thumbs floens-slick__carousel"
        data-slick-options='{
            "slidesToShow": 5,
            "autoplay": true,
            "autoplaySpeed": 2500,
            "infinite": true,
            "vertical": true,
            "focusOnSelect": false,
            "dots": false,
            "arrows": false
        }'>

        <li><img src="{{ asset('assets/frontened/images/all/2.png') }}" alt="thumb 1"></li>
        <li><img src="{{ asset('assets/frontened/images/all/12.png') }}" alt="thumb 2"></li>
        <li><img src="{{ asset('assets/frontened/images/all/10.png') }}" alt="thumb 3"></li>
        <li><img src="{{ asset('assets/frontened/images/all/9.png') }}" alt="thumb 4"></li>
        <li><img src="{{ asset('assets/frontened/images/all/6.png') }}" alt="thumb 5"></li>
        <li><img src="{{ asset('assets/frontened/images/all/11.png') }}" alt="thumb 6"></li>

    </ul>
</section>
<!-- main slider end -->
