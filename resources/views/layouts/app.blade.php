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
   
</body>
</html>