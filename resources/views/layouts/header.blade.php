<style>
    /* Full width header */


    .main-header {
        width: 100%;
        background: #FAF9F6;
        position: fixed;
        top: 0;
        z-index: 999;
        left: 0;
        right: 0;
        border-bottom: 1px solid #e8e6e3;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }

    /* Inner wrapper full width */
    .main-header__inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        padding: 6px 30px;
    }

    /* Logo */
    .main-header__logo img {
        height: 67px;
        width: auto;
    }

    /* Navigation */
    .main-menu__list {
        display: flex;
        gap: 35px;
    }


    .main-menu__list li a {
        font-size: 17px;
        font-weight: 500;
        color: #463f3f;
        transition: 0.3s;
    }

    .main-menu__list li a:hover {
        color: #c57a3f;
    }

    .main-menu__list .current a {
        color: #c57a3f !important;
        font-weight: 600;
    }

    /* ------------------------------------------- */
    /* UNIVERSAL BUTTON CLASS FOR ALL HEADER BTNS  */
    /* ------------------------------------------- */
    .header-action-btn {
        height: 42px;
        min-width: 42px;
        padding: 0 16px;
        background: #c57a3f;
        color: white;
        border: none;
        outline: none;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all .25s ease;
        font-size: 16px;
    }

    .header-action-btn:hover {
        background: #a86733;
        transform: translateY(-1px);
    }

    .header-icon-btn {
        background: #f1ebe6;
        color: #c57a3f;
        width: 42px;
        height: 42px;
        border-radius: 50%;
    }

    .header-icon-btn:hover {
        background: #e8dfd6;
    }

    /* Right side layout */
    .main-header__right {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    /* WhatsApp phone link */
    .main-header__phone {
        color: #4a4343;
        font-size: 16px;
        font-weight: 500;
    }

    .main-header__phone:hover {
        color: #c57a3f;
    }

    /* Mobile menu toggle */


    /* Hide desktop nav on mobile */
    @media (max-width: 992px) {
        .main-menu__list {
            display: none;
        }

        .main-header__inner {
            padding: 12px 18px;
        }

        .main-header__logo img {
            height: 48px;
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
                    <li class="{{ Request::routeIs('view_price') ? 'current' : '' }} dropdown">
                        <a href="{{route('service')}}">Our Services</a>
                        <ul>
                            <li><a href="{{ route('service.detail', 'carpet-deep-cleaning-dubai') }}">Deep Carpet Cleaning</a></li>
                            <li><a href="{{ route('service.detail', 'persian-carpet-cleaning-dubai') }}">Persian Carpet Cleaning</a></li>
                            <li><a href="{{ route('service.detail', 'office-carpet-cleaning-dubai') }}">Office Carpet Cleaning</a></li>
                            <li><a href="{{ route('service.detail', 'rug-cleaning-services-dubai') }}">Rug Cleaning</a></li>
                            <li><a href="{{ route('service.detail', 'carpet-repair-and-restoration') }}">Carpet Repair & Restoration</a></li>
                        </ul>
                    </li>
                    <li class="{{ Request::routeIs('price') ? 'current' : '' }}">
                        <a href="{{route('price')}}">Our Prices</a>
                    </li>


                    <li class="{{ Request::routeIs('booking') ? 'current' : '' }}"><a href="{{route('booking')}}">Book Online</a>
                    </li>

                    <li class="{{ Request::routeIs('about') ? 'current' : '' }}"> <a href="{{route('about')}}">About us</a>
                    </li>

                    <!-- <li class="{{ Request::routeIs('blogList') ? 'current' : '' }}">
                        <a href="{{ route('blogList') }}">Blog</a>

                    </li>
                     <li class="{{ Request::routeIs('contact') ? 'current' : '' }}"><a href="{{route('contact')}}">Contact Us</a>
                    </li> 

                    <li class="{{ Request::routeIs('faq') ? 'current' : '' }}">
                    <a href="{{ url('faq') }}">FAQ's</a>

                    </li> -->

                </ul>
            </nav><!-- /.main-header__nav -->

            <div class="main-header__right">


                <button class="main-header__sidebar-btn sidebar-btn__toggler">
                    <span class="icon-grid"></span>
                </button><!-- /.main-header__sidebar-btn sidebar-btn__toggler -->
                
                <div class="mobile-nav__btn mobile-nav__toggler">
                    <span></span>
                    <span></span>
                    <span></span>
                </div><!-- /.mobile-nav__toggler -->
                <!-- /.main-header__phone -->
                <a href="{{route('booking')}}" class="floens-btn main-header__btn">
                    <span>Book Now</span>
                </a><!-- /.thm-btn main-header__btn -->
                
            </div><!-- /.main-header__right -->
        </div><!-- /.main-header__inner -->
    </div><!-- /.container-fluid -->
</header><!-- /.main-header -->