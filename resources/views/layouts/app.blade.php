<!DOCTYPE html>
<html lang="en">

<head>
   @include('layouts.header_scripts')
</head>

<body class="common-home custom-cursor">

    <!-- Preloader start -->
    <!-- <div id="preloader"></div> -->

    <!-- Header Start -->
   @include('layouts.header')


 

    @yield('content')

    <!-- Footer Start -->
   @include('layouts.footer')

   @include('layouts.footer_scripts')
   
  <a href="https://api.whatsapp.com/send/?phone=971581964671"
   class="floating-whatsapp"
   target="_blank"
   aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>


</body>
</html>