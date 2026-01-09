 @if (session('message'))
 <script>
     setTimeout(function() {
         let msg = document.getElementById('msg');
         msg.style.display = 'none';
     }, 9000);
 </script>
 @endif


 <style>
     .quick-link-section2 {
         display: flex;
         flex-direction: row;
         /* ✅ sab horizontal row me */
         flex-wrap: wrap;
         /* ✅ jagah kam ho to agli line me chale jaye */
         justify-content: center;
         /* ✅ center align */
         align-items: center;
         gap: 23px;
         /* ✅ logos ke beech space */
         margin-top: 15px;
     }

     .partner-logo,
     .partner-logo1,
     .custom-logo {
         display: flex;
         align-items: center;
         justify-content: center;
         text-decoration: none;
         transition: transform 0.3s ease;
     }

     .partner-logo:hover,
     .partner-logo1:hover,
     .custom-logo:hover {
         transform: scale(1.05);
     }

     .partner-logo img {
         max-height: 60px;
         max-width: 100%;
         object-fit: contain;
     }

     .partner-logo1 img {
         max-height: 60px;
         max-width: 150px;
         object-fit: contain;
     }

     /* Curtain Laundry Custom Logo */
     .custom-logo {
         flex-direction: row;
         gap: 10px;
         text-align: left;
     }

     .logo-text {
         line-height: 1.2;
         font-weight: bold;
     }

     .logo-text .green,
     .logo-text .green1 {
         color: #fff;
         font-size: 14px;
         margin-left: 5px;
     }

     .logo-text .black {
         color: #f4f4f4;
         font-size: 14px;
     }

     .logo-icon i.green-icon {
         color: #fff;
         font-size: 28px;
     }

     /* Responsive: Tablets and below */
     @media (max-width: 768px) {
         .quick-link-section2 {
             gap: 15px;
         }

         .partner-logo img,
         .partner-logo1 img {
             max-height: 50px;
         }
     }

     /* Responsive: Mobile screens */
     @media (max-width: 480px) {
         .quick-link-section2 {
             flex-direction: column;
             /* ✅ mobile pe column */
         }

         /* Responsive: Mobile screens */
         .custom-logo {
             flex-direction: column;
             text-align: center;
             align-items: center;
             /* ✅ center horizontally */
             justify-content: center;
         }

         .logo-icon {
             display: flex;
             justify-content: center;
             align-items: center;
             width: 100%;
             /* ✅ full width leke center ho jaye */
             margin: 0 auto;
             text-align: center;
         }

         .logo-icon i.green-icon {
             margin-top: 5px;
             font-size: 32px;
         }

         .logo-text .green,
         .logo-text .black {
             font-size: 16px;
         }
     }
 </style>

 <footer class="main-footer">
     <div class="main-footer__bg" style="background-image: url(/assets/frontened/images/shapes/footer-bg-1-1.png);">
     </div>
     <!-- /.main-footer__bg -->
     <div class="main-footer__top">
         <div class="container">


             <div class="row">
                 <div class="col-xl-4 col-lg-6 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                     <div class="footer-widget footer-widget--about">
                         <a href="{{ url('/') }}" class="footer-widget__logo">
                             <img src="{{ asset('/assets/frontened/images/lgo_white.png') }}" width="123px"
                                 alt="Floens HTML Template">
                         </a>
                         <p class="footer-widget__about-text">Every carpet tells a story of people who walk on it the
                             memories made around it and the comfort it brings to home or space.At CarpetWashing service
                             we have refined every step of our cleaning process through hands on experience customer
                             feedback.</p>
                         <!-- /.footer-widget__about-text -->

                         <div id="msg">
                             @if (session('message'))
                             <div class="alert alert-success">
                                 {{ session('message') }}
                             </div>
                             @endif
                         </div>


                         <div class="mc-form__response"></div><!-- /.mc-form__response -->
                     </div><!-- /.footer-widget -->
                 </div><!-- /.col-xl-4 col-lg-6 -->
                 <div class="col-xl-2 col-lg-3 col-md-3 col-sm-6 wow fadeInUp" data-wow-duration="1500ms"
                     data-wow-delay="200ms">
                     <div class="footer-widget footer-widget--links footer-widget--links-one">
                         <div class="footer-widget__top">
                             <div class="footer-widget__title-box"></div><!-- /.footer-widget__title-box -->
                             <h2 class="footer-widget__title">Explore</h2><!-- /.footer-widget__title -->
                         </div><!-- /.footer-widget__top -->
                         <ul class="list-unstyled footer-widget__links">
                             <li><a href="{{ url('/pricing') }}">Price & Service</a></li>
                             <li><a href="{{ url('/about-us') }}">About-Us</a></li>
                             <li><a href="{{ url('/book-online') }}">Book Online</a></li>
                             <li><a href="{{ url('/contact-us') }}">Contact-Us</a></li>
                             <li><a href="{{ url('/blog') }}">Blogs</a></li>
                             <li><a href="{{ url('/faq') }}">FAQs</a></li>
                         </ul><!-- /.list-unstyled footer-widget__links -->
                     </div><!-- /.footer-widget -->
                 </div><!-- /.col-xl-2 col-lg-3 col-md-3 col-sm-6 -->
                 <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 wow fadeInUp" data-wow-duration="1500ms"
                     data-wow-delay="400ms">
                     <div class="footer-widget footer-widget--links footer-widget--links-two">
                         <div class="footer-widget__top">
                             <div class="footer-widget__title-box"></div><!-- /.footer-widget__title-box -->
                             <h2 class="footer-widget__title">Services</h2><!-- /.footer-widget__title -->
                         </div><!-- /.footer-widget__top -->
                         <ul class="list-unstyled footer-widget__links">
                             <li><a href="{{ route('price') }}">Deep Cleaning</a></li>
                             <li><a href="{{ route('price') }}">Stain & Spot</a></li>
                             <li><a href="{{ route('price') }}">Sanitization</a></li>
                             <li><a href="{{ route('price') }}">Carpet Protection</a></li>
                             <li><a href="{{ route('price') }}">Carpet setup</a></li>
                         </ul><!-- /.list-unstyled footer-widget__links -->
                     </div><!-- /.footer-widget -->
                 </div><!-- /.col-xl-3 col-lg-3 col-md-4 col-sm-6 -->
                 <div class="col-xl-3 col-lg-6 col-md-5 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="600ms">
                     <div class="footer-widget footer-widget--contact">
                         <div class="footer-widget__top">
                             <div class="footer-widget__title-box"></div><!-- /.footer-widget__title-box -->
                             <h2 class="footer-widget__title">Get in Touch</h2><!-- /.footer-widget__title -->
                         </div><!-- /.footer-widget__top -->
                         <ul class="list-unstyled footer-widget__info">
                             <li>
                                 <a href="https://www.google.com/maps/place/Dubai+-+United+Arab+Emirates/@25.0762424,55.0626801,11z/data=!3m1!4b1!4m6!3m5!1s0x3e5f43496ad9c645:0xbde66e5084295162!8m2!3d25.2048493!4d55.2707828!16zL20vMDFmMDhy?entry=ttu&g_ep=EgoyMDI1MDUxMi4wIKXMDSoASAFQAw%3D%3D">10 24A Street - Al Qouz Ind.third - Al Quoz - Dubai</a>
                             </li>
                             <li><span class="icon-paper-plane"></span> <a
                                     href="mailto:needhelp@company.com">support@carpetwashing.ae</a></li>
                             <li><span class="fa-brands fa-whatsapp"></span> <a href="https://wa.me/971581964671?text=Hi!%20I'm%20looking%20for%20carpet%20pickup" target="_blank">+971 58 196
                                     4671</a>
                             </li>
                         </ul><!-- /.list-unstyled -->
                     </div><!-- /.footer-widget -->
                 </div><!-- /.col-xl-3 col-lg-6 col-md-5 -->

             </div><!-- /.row -->
         </div><!-- /.container -->
     </div><!-- /.main-footer__top -->
     <div class="main-footer__bottom">
         <div class="container">
             <div class="main-footer__bottom__inner">
                 <div class="row gutter-y-30 align-items-center">
                     <div class="col-md-5 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="000ms">
                         <div class="main-footer__social floens-social">
                             <a href="https://www.facebook.com/carpetwashingDubai/" target="_blank">
                                 <i class="icon-facebook" aria-hidden="true"></i>
                                 <span class="sr-only">Facebook</span>
                             </a>
                             <a href="https://www.tiktok.com/@carpetwashinguae" target="_blank">
                                 <i class="fa-brands fa-tiktok" aria-hidden="true"></i>
                                 <span class="sr-only">TikTok</span>
                             </a>
                             <a href="https://www.youtube.com/@CarpetWashing-UAE" target="_blank">
                                 <i class="icon-youtube" aria-hidden="true"></i>
                                 <span class="sr-only">Youtube</span>
                             </a>
                             <a href="https://linkedin.com/company/carpetwashing" target="_blank">
                                 <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
                                 <span class="sr-only">LinkedIn</span>
                             </a>

                             <a href="https://www.instagram.com/carpetwashinguae/" target="_blank">
                                 <i class="icon-instagram" aria-hidden="true"></i>
                                 <span class="sr-only">Instagram</span>
                             </a>
                         </div><!-- /.main-footer__social -->
                     </div><!-- /.col-md-5 -->
                     <div class="col-md-7 wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="200ms">
                         <div class="main-footer__bottom__copyright">
                             <p class="main-footer__copyright">
                                 &copy; Copyright <span class="dynamic-year"></span> by <a
                                     href="https://metadigitalmarketing.ae/" target="_blank">Meta Digital.
                             </p>
                         </div><!-- /.main-footer__bottom__copyright -->
                     </div><!-- /.col-md-7 -->
                 </div><!-- /.row -->
             </div><!-- /.main-footer__inner -->
         </div><!-- /.container -->
     </div><!-- /.main-footer__bottom -->
 </footer><!-- /.main-footer -->

 

 </div><!-- /.page-wrapper -->

 <div class="mobile-nav__wrapper">
     <div class="mobile-nav__overlay mobile-nav__toggler"></div>
     <!-- /.mobile-nav__overlay -->
     <div class="mobile-nav__content">
         <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

         <div class="logo-box">
             <a href="{{ url('/') }}" aria-label="logo image"><img
                     src="{{ asset('assets/frontened/images/lgo_white.png') }}" width="155" alt="logo-light" /></a>
         </div>
         <!-- /.logo-box -->
         <div class="mobile-nav__container"></div>
         <!-- /.mobile-nav__container -->

         <ul class="mobile-nav__contact list-unstyled">
             <li>
                 <i class="fa fa-envelope"></i>
                 <a href="mailto:needhelp@floens.com">support@carpetwashing.ae</a>
             </li>
             <li>
                 <i class="fa-brands fa-whatsapp"></i>
                 <a href="https://wa.me/971581964671?text=Hi!%20I'm%20looking%20for%20carpet%20pickup" target="_blank">+971 58 196 4671</a>
             </li>
         </ul><!-- /.mobile-nav__contact -->
         <div class="mobile-nav__social">
             <a href="https://www.facebook.com/carpetwashingDubai/" target="_blank">
                 <i class="icon-facebook" aria-hidden="true"></i>
                 <span class="sr-only">Facebook</span>
             </a>
             <a href="https://www.tiktok.com/@carpetwashinguae" target="_blank">
                 <i class="fa-brands fa-tiktok" aria-hidden="true"></i>
                 <span class="sr-only">TikTok</span>
             </a>
             <a href="https://www.youtube.com/@CarpetWashing-UAE" target="_blank">
                 <i class="icon-youtube" aria-hidden="true"></i>
                 <span class="sr-only">Youtube</span>
             </a>
             <a href="https://linkedin.com/company/carpetwashing" target="_blank">
                 <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
                 <span class="sr-only">LinkedIn</span>
             </a>

             <a href="https://www.instagram.com/carpetwashinguae/" target="_blank">
                 <i class=icon-instagram aria-hidden="true"></i>
                 <span class="sr-only">Instagram</span>
             </a>
         </div><!-- /.mobile-nav__social -->
     </div>
     <!-- /.mobile-nav__content -->
 </div>
 </div>
 <!-- /.mobile-nav__wrapper -->
 <div class="search-popup">
     <div class="search-popup__overlay search-toggler"></div>
     <!-- /.search-popup__overlay -->
     <div class="search-popup__content">
         <form role="search" method="get" class="search-popup__form" action="#">
             <input type="text" id="search" placeholder="Search Here..." />
             <button type="submit" aria-label="search submit" class="floens-btn">
                 <span class="icon-search"></span>
             </button>
         </form>
     </div>
     <!-- /.search-popup__content -->
 </div>
 <!-- /.search-popup -->
 <aside class="sidebar-one">
     <div class="sidebar-one__overlay sidebar-btn__toggler"></div><!-- /.siderbar-ovarlay -->
     <div class="sidebar-one__content">
         <span class="sidebar-one__close sidebar-btn__toggler"><i class="fa fa-times"></i></span>
         <div class="sidebar-one__logo sidebar-one__item">
             <a href="{{ url('/') }}" aria-label="logo image"><img
                     src="{{ asset('assets/frontened/images/lgo_white.png') }}" width="123px" alt="logo-dark" /></a>
         </div><!-- /.sidebar-one__logo -->
         <div class="sidebar-one__about sidebar-one__item">
             <p class="sidebar-one__about__text">Our carpet cleaning company uses advanced machines and modern
                 techniques to deliver deep, effective cleaning. We handle all types of carpets, removing dirt, stains,
                 and allergens to restore freshness and extend their life.</p>
         </div><!-- /.sidebar-one__about -->
         <div class="sidebar-one__info sidebar-one__item">
             <h4 class="sidebar-one__title">Information</h4>
             <ul class="sidebar-one__info__list">
                 <li><span class="icon-location-2"></span>
                     <address>DUBAI | United Arab Emirates</address>
                 </li>
                 <li><span class="icon-paper-plane"></span> <a
                         href="mailto:needhelp@company.com">support@carpetwashing.ae</a></li>
                 <li><span class="fa-brands fa-whatsapp"></span> <a href="https://wa.me/971581964671?text=Hi!%20I'm%20looking%20for%20carpet%20pickup" target="_blank">+971 58 196 4671</a></li>
             </ul><!-- /.sidebar-one__info__list -->
         </div><!-- /.sidebar-one__info -->
         <div class="sidebar-one__social floens-social sidebar-one__item">
             <a href="https://www.facebook.com/carpetwashingDubai/" target="_blank">
                 <i class="icon-facebook" aria-hidden="true"></i>
                 <span class="sr-only">Facebook</span>
             </a>
             <a href="https://www.tiktok.com/@carpetwashinguae" target="_blank">
                 <i class="fa-brands fa-tiktok" aria-hidden="true"></i>
                 <span class="sr-only">TikTok</span>
             </a>
             <a href="https://www.youtube.com/@CarpetWashing-UAE" target="_blank">
                 <i class="icon-youtube" aria-hidden="true"></i>
                 <span class="sr-only">Youtube</span>
             </a>
             <a href="https://www.linkedin.com/company/carpetwashing" target="_blank">
                 <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
                 <span class="sr-only">LinkedIn</span>
             </a>
             <a href="https://www.instagram.com/carpetwashinguae/" target="_blank">
                 <i class=icon-instagram aria-hidden="true"></i>
                 <span class="sr-only">Instagram</span>
             </a>
         </div><!-- /sidebar-one__social -->
         <div class="sidebar-one__newsletter sidebar-one__item">
             <label class="sidebar-one__title" for="sidebar-email">Newsletter Subscribe</label>
             <form action="#" class="sidebar-one__newsletter__inner mc-form" data-url="MAILCHIMP_FORM_URL">
                 <input type="email" name="sidebar-email" id="sidebar-email" class="sidebar-one__newsletter__input"
                     placeholder="Email Address">
                 <button type="submit" class="sidebar-one__newsletter__btn"><span class="icon-email"
                         aria-hidden="true"></span></button>
             </form>
             <div class="mc-form__response"></div><!-- /.mc-form__response -->
         </div><!-- /.sidebar-one__form -->
     </div><!-- /.sidebar__content -->
 </aside><!-- /.sidebar-one -->

 <a  data-target="html" class="scroll-to-target scroll-to-top">
     <span class="scroll-to-top__text">back top</span>
     <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
 </a>
 @php
 $promotion = App\Models\Promotion::first();
 @endphp

 @if ($promotion && $promotion->is_active)
 <div id="promoOverlay"
     style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0, 0, 0, 0.7); display: flex; align-items: center; justify-content: center; z-index: 9999;">
     <div style="position: relative; display: inline-block;">
         <!-- Close Button -->
         <button id="closePromo"
             style="position: absolute; top: -15px; right: -15px; background: red; color: white; border: none; border-radius: 50%; width: 30px; height: 30px; font-size: 20px; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 10px rgba(0,0,0,0.3);">
             ×
         </button>

         <!-- Agar Video hai to Video Show hoga -->
         @if ($promotion->video_path)
         <a href="{{ $promotion->redirect_link ?? '#' }}">
             <video id="promoMedia" width="500px"
                 style="border-radius: 10px; box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);" autoplay muted>
                 <source src="{{ asset('storage/' . $promotion->video_path) }}" type="video/mp4">
                 Your browser does not support the video tag.
             </video>
         </a>
         @elseif ($promotion->image)
         <!-- Agar Image hai to Image Show hogi -->
         <a href="{{ $promotion->redirect_link ?? '#' }}">
             <img id="promoMedia" src="{{ asset('storage/' . $promotion->image) }}" width="400px"
                 style="border-radius: 10px; box-shadow: 0 0 20px rgba(255, 255, 255, 0.5);">
         </a>
         @endif
     </div>
 </div>

 <script>
     document.getElementById("closePromo").addEventListener("click", function() {
         document.getElementById("promoOverlay").style.display = "none"; // Hide the overlay on close
     });
 </script>
 @endif