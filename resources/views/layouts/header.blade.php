<style>
    .header-bg-image {
    background-color :#FAF9F6; 
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    }
    .logo-img {
    width: 100%; /* Default for larger screens */
    max-width: 400px; /* Optional: limit max width on large screens */
}

@media (max-width: 768px) {
    .logo-img {
        width: 123px;
    }
}



</style>
<header class="main-header main-header--one sticky-header sticky-header--normal header-bg-image">

    <div class="container-fluid">
        <div class="main-header__inner">
            <div class="main-header__logo">
                <a href="{{url('/')}}">
                    <img class="p-2" src="{{asset('assets/frontened/images/lgo.png')}}" alt="Floens HTML" width="123">
                </a>
            </div><!-- /.main-header__logo -->

            <nav class="main-header__nav main-menu">
                <ul class="main-menu__list">

                    <li class="{{ Request::routeIs('/index') ? 'current' : '' }}">
                        <a href="{{url('/')}}">Home</a>
                    </li>
                    <li class="{{ Request::routeIs('view_price') ? 'current' : '' }}"> 
                        <a href="{{route('price')}}">Prices & Services</a>
                    </li>
                   
                    <li class="{{ Request::routeIs('booking') ? 'current' : '' }}"><a href="{{route('booking')}}">Book Online</a>
                    </li> 
                   
                    {{-- <li  class="{{ Request::routeIs('about') ? 'current' : '' }}"> <a href="{{route('about')}}">About us</a>
                     </li>
                      --}}
                     <li class="{{ Request::routeIs('blogList') ? 'current' : '' }}">
                         <a href="{{ route('blogList') }}">Blog</a>
                         
                     </li>
                    {{-- <li class="{{ Request::routeIs('contact') ? 'current' : '' }}"><a href="{{route('contact')}}">Contact Us</a>
                    </li> --}}
                    
                    {{-- <li class="{{ Request::routeIs('faq') ? 'current' : '' }}">
                        <a href="{{ url('faq') }}">FAQ's</a>
                        
                    </li> --}}
                  
                </ul>
            </nav><!-- /.main-header__nav -->
            <div class="main-header__right">
                <div class="mobile-nav__btn mobile-nav__toggler">
                    <span></span>
                    <span></span>
                    <span></span>
                </div><!-- /.mobile-nav__toggler -->
                
                <button class="main-header__sidebar-btn sidebar-btn__toggler">
                    <span class="icon-grid"></span>
                </button><!-- /.main-header__sidebar-btn sidebar-btn__toggler -->
                <a href="tel:(502)203-7840" class="main-header__phone">+971 52 541 2617</a><!-- /.main-header__phone -->
                <a href="{{route('booking')}}" class="floens-btn main-header__btn">
                    <span>Book Now</span>
                </a><!-- /.thm-btn main-header__btn -->
            </div><!-- /.main-header__right -->
        </div><!-- /.main-header__inner -->
    </div><!-- /.container-fluid -->
</header><!-- /.main-header -->