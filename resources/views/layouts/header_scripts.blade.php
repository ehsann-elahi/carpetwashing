<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>@yield('title')</title>

<!-- Favicons -->
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/frontened/images/favicons/apple-touch-icon.png') }}?v={{ time() }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/frontened/images/favicons/favicon-32x32.png') }}?v={{ time() }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/frontened/images/favicons/favicon-16x16.png') }}?v={{ time() }}">
<link rel="manifest" href="{{ asset('assets/frontened/images/favicons/site.webmanifest') }}?v={{ time() }}">
<link rel="shortcut icon" href="{{ asset('assets/frontened/images/favicons/favicon-32x32.png') }}?v={{ time() }}">

<!-- Meta -->
<meta name="description" content="@yield('og:description')" />
<meta name="keywords" content="Carpet Washing Dubai, Carpet Washing Abu Dhabi, Carpet dry Washing Dubai price, Carpet shampooing price, cheapest Carpet Washing, Carpet steaming service, Carpet laundry, persian carpet Washing, Handmade Carpet Washing, Carpet washing price, Carpet washing Dubai, Carpet Washing near me, Professional carpet Washing UAE, Best carpet Washing service Dubai, Deep carpet Washing Abu Dhabi, Rug Washing Dubai, Sofa and carpet Washing UAE, Affordable carpet Washing services in Dubai, Eco-friendly carpet Washing in Abu Dhabi, Home carpet Washing services UAE, Best rug Washing company in Dubai, Office carpet Washing Abu Dhabi, Carpet shampooing services Dubai, Deep steam carpet Washing UAE, Carpet Washing near me Dubai, Rug Washing service in Abu Dhabi, Best carpet cleaners in Sharjah, Expert carpet washing in UAE" />
<meta name="google-site-verification" content="Ss4W3xoWleeZluZNp7t6eV0Onyt8GtT6AE_gBBmfqCk" />
<meta name="geo.region" content="AE-AZ" />
<meta name="geo.placename" content="Dubai" />
<meta name="geo.position" content="25.0763815,54.9472933" />
<meta name="ICBM" content="25.0763815,54.9472933" />
<meta name="fb_admins_meta_tag" content="CarpetWashingDubai" />
<meta name="verify-v1" content="" />

<!-- Open Graph -->
<meta property="og:title" content="@yield('og:title')" />
<meta property="og:description" content="@yield('og:description')" />
<meta property="og:image" content="https://carpetwashing.ae/assets/frontened/images/all/proc2.jpg" />
<meta property="og:image:width" content="2500" />
<meta property="og:image:height" content="1330" />
<meta property="og:url" content="@yield('og:url')" />
<meta property="og:site_name" content="Professional Carpet Washing" />
<meta property="og:type" content="website" />
<meta property="og:locale" content="en_US" />
<meta property="fb:admins" content="CarpetWashingDubai" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:site" content="@CleanerCarpet" />
<meta name="twitter:creator" content="@CleanerCarpet" />
<meta name="twitter:title" content="Professional Carpet Washing Service in Dubai & Abu Dhabi" />
<meta name="twitter:description" content="We are a professional Carpet Washing company that offers both residential and commercial Washing at affordable rates. Free pickup & delivery in Dubai & Abu Dhabi." />
<meta name="twitter:image" content="https://carpetwashing.ae/assets/frontened/images/all/proc2.jpg" />

<link rel="canonical" href="@yield('canonical')" />

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,900;9..40,1000&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500&display=swap" rel="stylesheet">

<!-- CSS Files -->
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/bootstrap/css/bootstrap.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/bootstrap-select/bootstrap-select.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/animate/animate.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/fontawesome/css/all.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/jquery-ui/jquery-ui.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/jarallax/jarallax.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/jquery-magnific-popup/jquery.magnific-popup.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/nouislider/nouislider.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/nouislider/nouislider.pips.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/tiny-slider/tiny-slider.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/floens-icons/style.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/swiper/css/swiper-bundle.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/owl-carousel/css/owl.carousel.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/owl-carousel/css/owl.theme.default.min.css') }}" />
<link rel="stylesheet" href="{{ asset('assets/frontened/vendors/slick/slick.css') }}" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
<link rel="stylesheet" href="{{ asset('assets/frontened/css/floens.css?v=' . time()) }}" />

<!-- Google Ads / GTM -->
<script>
  window.dataLayer = window.dataLayer || [];

  function gtag() {
    dataLayer.push(arguments);
  }
  gtag('js', new Date());
  gtag('config', 'AW-16964090740');
</script>

@yield('styles')
@stack('header')