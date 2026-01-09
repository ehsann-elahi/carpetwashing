@extends('layouts.app')
@section('title', 'Thank You for Choosing CarpetCleaner.AE – Carpet Washing Experts')
@section('description',
    'Your request has been received! Thank you for trusting CarpetCleaner.AE for professional carpet
    and rug Washing in Dubai & Abu Dhabi. We’ll be in touch soon!')
@section('og:title', 'Thank You for Choosing CarpetCleaner.AE – Carpet Washing Experts')
@section('og:description',
    'Your request has been received! Thank you for trusting CarpetCleaner.AE for professional
    carpet and rug Washing in Dubai & Abu Dhabi. We’ll be in touch soon!')
@section('og:url', 'https://carpetcleaner.ae/thank-you/')
@section('canonical', rtrim(url()->current(), '/') . '/')

@section('styles')

    <style>
        /* Thank You Section (Matches Blog Detail Theme) */
.offer-services {
    padding-top: 80px;
    padding-bottom: 80px;
    background-color: #f9f9f9;
}

.offer-services .single-offers {
    background: #fff;
    padding: 40px 30px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.offer-services .offers-caption .cat-icon img {
    width: 90px;
    height: auto;
    margin-bottom: 20px;
}

.offer-services .offers-caption h2 {
    font-size: 32px;
    color: #2d2d2d;
    font-weight: 700;
    margin-bottom: 20px;
}

.offer-services .offers-caption p {
    font-size: 16px;
    color: #555;
    line-height: 1.7;
}

.offer-services .offers-caption strong {
    color: #000;
    font-weight: 600;
}

@media (max-width: 768px) {
    .offer-services {
        padding: 50px 15px;
    }

    .offer-services .offers-caption h2 {
        font-size: 24px;
    }

    .offer-services .offers-caption p {
        font-size: 15px;
    }
}

    </style>
@endsection
@section('content')
    <main>
        <!--? Want To work -->
        <section class="offer-services py-5 d-flex justify-content-center align-items-center text-center mt-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-md-8">
                        <div class="single-offers">
                            <div class="offers-caption">
                                <div class="cat-icon" data-aos="fade-up" data-aos-delay="100">
                                    <img src="{{ asset('/assets/frontened/images/icon/order-confirm-tick.png') }}" alt=""
                                        id="iconImg" class="animate-image">
                                </div>
                                <div class="cat-cap" data-aos="fade-up" data-aos-delay="100">
                                    <h2>Thank You, {{ session('booking')->name }} for Choosing Us!</h2>
                                    <p>Your Booking ID is <strong>#{{ session('booking')->id }}</strong>.<br>We admire your
                                        trust
                                        in our services. Our team will contact you soon. We are committed to delivering
                                        the best experience. Your satisfaction is our priority. If you have any
                                        questions, feel free to contact us. Looking forward to serving you!
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Want To work End -->
    </main>
@endsection()
@section('script')
    <script>
        AOS.init({
            duration: 600, // Animation duration in ms
            once: true // Ensures animation runs only once
        });
    </script>
@endsection
