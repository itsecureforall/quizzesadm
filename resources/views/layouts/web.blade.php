<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="lno-js">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>{{ $title ?? 'ADMSECUR' }}</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Favicon -->
        <link rel="apple-touch-icon" sizes="180x180" href="{{asset('favicon.pngn')}}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{asset('favicon.pngn')}}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{asset('favicon.pngn')}}">
        <link rel="icon" type="image/png" href="{{asset('favicon.pngn')}}">

        @yield('meta')

        <!-- CSS here -->
        <link rel="stylesheet" href="{{asset('assets/css/bootstrap.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/animate.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/swiper-bundle.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/magnific-popup.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/font-awesome-pro.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/flaticon.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/spacing.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
        <link rel="stylesheet" href="{{asset('assets/css/add.css')}}">

        @livewireStyles

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-H8KC72HEBH"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());

            gtag('config', 'G-H8KC72HEBH');
        </script>

        @stack('styles')

    </head>
    <body>
        <!-- preloader -->
        <div id="preloader" class="tp-preloader">
            <div id="loader-img" class="tp-preloader-img">
                <div class="tp-preloader-main" id="loader"></div>
            </div>
            <div id="tp-preloader-panel_left" class='tp-preloader-section tp-preloader-section-left'></div>
            <div id="tp-preloader-panel_right" class='tp-preloader-section tp-preloader-section-right'></div>
        </div>
        <!-- preloader end  -->
        <div class="back-to-top-wrapper">
            <button id="back_to_top" type="button" class="back-to-top-btn">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
        <header class="tp-header-height">
            <!-- header-top-area-start -->
            <div class="tp-header-top-area tp-header-top-space tp-black-bg d-none d-lg-block">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-12">
                            <div class="tp-header-info-left">
                                <span><i class="fa-regular fa-location-dot"></i><a style="color: #ffffff" href="https://www.google.com/maps/@41.6758525,-86.2531698,18.17z" target="_blank">Cotonou, BJ</a></span>
                                <span><i class="fa-light fa-envelope"></i><a style="color: #ffffff" href="mailto:contact@admsecur.com">contact@admsecur.com</a></span>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-12">
                            <div class="tp-header-info-right">
                                <div class="tp-header-top-menu">
                                    <ul>
                                        <li><a style="color: #ffffff" href="{{route('web.blogs')}}">Blog </a></li>
                                        <li><a style="color: #ffffff" href="{{route('web.events')}}">/ Évènement </a></li>
                                        <li><a class="d-none" style="color: #ffffff" href="{{route('web.career')}}">/ Carrière</a></li>
                                        <li><a class="d-none show-min992-max1199" style="color: #ffffff" href="{{route('web.contact')}}">/ Contact</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- header-top-area-end -->

            <!-- main-header-area-start -->
            <div class="tp-header-area tp-white-bg" id="tp-header-sticky">
                <div class="container">
                    <div class="row  align-items-center">
                        <div class="col-lg-9 col-6">
                            <div class="tp-header-left d-flex tp-main-menu-default-2 align-items-center">
                                <div class="tp-logo">
                                    <a href="{{route('web.home')}}">
                                        <img style="width: 200px;" src="{{asset('assets/images/logo/logo.png')}}" alt="{{env('APP_NAME')}}">
                                    </a>
                                </div>
                                <div class="tp-main-menu tp-main-menu-agen d-none d-lg-block">
                                    <nav class="tp-main-menu-content tp-main-menu-content-agen">
                                        <ul>
                                            <li><a href="{{route('web.home')}}">Accueil</a></li>
                                            <li><a href="{{route('web.about')}}">Notre identité</a></li>
                                            <li class="has-dropdown">
                                                <a href="javascript:void(0)">Notre Expertise</a>
                                                <ul class="tp-submenu submenu">
                                                    <li><a href="{{route('web.councilGovernance')}}">Conseil & Gouvernance</a></li>
                                                    <li><a href="{{route('web.audissi')}}">Audit SSI</a></li>
                                                    <li><a href="{{route('web.projectManagement')}}">Pilotage de projet</a></li>
                                                    <li><a href="{{route('web.solutionsSecurite')}}">Intérgations de solutions</a></li>
                                                </ul>
                                            </li>
                                            <li class="has-dropdown">
                                                <a href="javascript:void(0)">Formations</a>
                                                <ul class="tp-submenu submenu">
                                                    <li><a href="{{route('web.ourCertificationsOffers')}}">Certifications</a></li>
                                                    <li class="d-none"><a href="">Formation en entreprise</a></li>
                                                    <li class="d-none"><a href="">Nos cursus</a></li>
                                                    <li class="d-none"><a href="">E-learning</a></li>
                                                </ul>
                                            </li>
                                            <li class="has-dropdown">
                                                <a href="javascript:void(0)">Ressources</a>
                                                <ul class="tp-submenu submenu">
                                                    <li><a href="{{route('web.freePracticeTests')}}">Tests de simulation</a></li>
                                                </ul>
                                            </li>
                                            <li><a class="d-none d-xl-block" href="{{route('web.contact')}}">Contact</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-6">
                            <div class="tp-header-right d-flex align-items-center justify-content-end">
                                <div class="">
                                    <a hreflang="en" href="{{ LaravelLocalization::getLocalizedURL('en', null, [], true) }}">
                                        <svg width="20px" height="20px" enable-background="new 0 0 512 512" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><circle cx="256" cy="256" fill="#f0f0f0" r="256"></circle><g fill="#0052b4"><path d="m52.92 100.142c-20.109 26.163-35.272 56.318-44.101 89.077h133.178z"></path><path d="m503.181 189.219c-8.829-32.758-23.993-62.913-44.101-89.076l-89.075 89.076z"></path><path d="m8.819 322.784c8.83 32.758 23.993 62.913 44.101 89.075l89.074-89.075z"></path><path d="m411.858 52.921c-26.163-20.109-56.317-35.272-89.076-44.102v133.177z"></path><path d="m100.142 459.079c26.163 20.109 56.318 35.272 89.076 44.102v-133.176z"></path><path d="m189.217 8.819c-32.758 8.83-62.913 23.993-89.075 44.101l89.075 89.075z"></path><path d="m322.783 503.181c32.758-8.83 62.913-23.993 89.075-44.101l-89.075-89.075z"></path><path d="m370.005 322.784 89.075 89.076c20.108-26.162 35.272-56.318 44.101-89.076z"></path></g><g fill="#d80027"><path d="m509.833 222.609h-220.44-.001v-220.442c-10.931-1.423-22.075-2.167-33.392-2.167-11.319 0-22.461.744-33.391 2.167v220.44.001h-220.442c-1.423 10.931-2.167 22.075-2.167 33.392 0 11.319.744 22.461 2.167 33.391h220.44.001v220.442c10.931 1.423 22.073 2.167 33.392 2.167 11.317 0 22.461-.743 33.391-2.167v-220.44-.001h220.442c1.423-10.931 2.167-22.073 2.167-33.392 0-11.317-.744-22.461-2.167-33.391z"></path><path d="m322.783 322.784 114.236 114.236c5.254-5.252 10.266-10.743 15.048-16.435l-97.802-97.802h-31.482z"></path><path d="m189.217 322.784h-.002l-114.235 114.235c5.252 5.254 10.743 10.266 16.435 15.048l97.802-97.804z"></path><path d="m189.217 189.219v-.002l-114.236-114.237c-5.254 5.252-10.266 10.743-15.048 16.435l97.803 97.803h31.481z"></path><path d="m322.783 189.219 114.237-114.238c-5.252-5.254-10.743-10.266-16.435-15.047l-97.802 97.803z"></path></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g></svg>
                                    </a>
                                </div>
                                <div class="mx-2">
                                    <a hreflang="en" href="{{ LaravelLocalization::getLocalizedURL('fr', null, [], true) }}">
                                        <svg width="20px" height="20px" enable-background="new 0 0 512 512" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><circle cx="256" cy="256" fill="#f0f0f0" r="256"></circle><path d="m512 256c0-110.071-69.472-203.906-166.957-240.077v480.155c97.485-36.172 166.957-130.007 166.957-240.078z" fill="#d80027"></path><path d="m0 256c0 110.071 69.473 203.906 166.957 240.077v-480.154c-97.484 36.171-166.957 130.006-166.957 240.077z" fill="#0052b4"></path><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g></svg>
                                    </a>
                                </div>

                                <div class="tp-header-cart tp-header-cart-agen tp-ml-10 d-nonee">
                                    <button class="cartmini-open-btn p-relative" data-bs-toggle="modal" data-bs-target="#cartMiniModal">
                                        <i class="flaticon-shopping-cart"></i>
                                        <span class="tp-header-badge p-absolute">2</span>
                                    </button>
                                </div>

                                <div class="tp-header-login2 tp-ml-10" style="margin: 0 5px;padding: 0 10px;margin-left: 1em;">
                                    @auth
                                        <a href="{{route('get.admin.login')}}" class="tp-header-user-fin" style="text-transform: initial;">
                                            <i class="flaticon-user" style="font-size: 16px;margin-right: 0"></i>
                                            <span class="d-none d-xl-block" style="font-size: 16px;margin-left: 10px">Mon compte</span>
                                        </a>
                                    @else
                                        @if(Route::has('get.admin.login'))
                                            <a href="{{route('get.admin.login')}}" class="tp-header-user-fin" style="text-transform: initial;">
                                                <i class="flaticon-user" style="font-size: 16px;margin-right: 0"></i>
                                                <span class="d-none d-xl-block" style="font-size: 16px;margin-left: 10px">Se connecter</span>
                                            </a>
                                        @endif
                                    @endauth

                                </div>

                                <div class="tp-menu-bar tp-header-hamburger-toogle tp-header-hamburger d-block d-lg-none">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- tp-offcanvus-area-start -->
            <div class="tpoffcanvas-area">
                <div class="tpoffcanvas">
                    <div class="tpoffcanvas__close-btn">
                        <button class="close-btn"><i class="fal fa-times"></i></button>
                    </div>
                    <div class="tpoffcanvas__logo">
                        <a href="{{route('web.home')}}">
                            <img style="width: 200px;" src="{{asset('assets/images/logo/logo.png')}}" alt="{{env('APP_NAME')}}">
                        </a>
                    </div>
                    <div class="tp-main-menu-mobile d-lg-none"></div>
                    {{--<div class="tpoffcanvas-btn mb-50">
                        <a class="tp-btn" href="">En savoir plus</a>
                    </div>--}}
                    <div class="tpoffcanvas__contact-info">
                        <div class="tpoffcanvas__contact-title">
                            <h5>Contatez nous</h5>
                        </div>
                        <ul>
                            <li>
                                <i class="fa-light fa-location-dot"></i>
                                <a href="https://www.google.com/maps/@41.6758525,-86.2531698,18.17z" target="_blank">Immeuble ATIOGBE A. Estelle sise à Jéricho C/661, Rue ESGIS derrière la banque BIIC ex BIBE, Cotonou BP: 01 BP 3009 Cotonou BENIN</a>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:contact@admsecur.com"><span>contact@admsecur.com</span></a>
                            </li>
                            <li>
                                <i class="fal fa-phone-alt"></i>
                                <a href="tel:+22997346464">+229 97 34 64 64</a>
                            </li>
                        </ul>
                    </div>
                    <div class="tpoffcanvas__social">
                        <div class="social-icon">
                            <a target="_blank" href="https://www.facebook.com/AdmSecur"><i class="fa-brands fa-facebook-f"></i></a>
                            <a target="_blank" href="https://www.linkedin.com/company/admsecur-sarl/"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a target="_blank" href="https://instagram.com/admsecur?igshid=YmMyMTA2M2Y="><i class="fa-brands fa-instagram"></i></a>
                            <a target="_blank" href="https://twitter.com/admsecur"><i class="fa-brands fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="body-overlay"></div>
            <!-- tp-offcanvus-area-end -->


            <!-- cart mini area start -->
            {{--<div class="tp-cartmini__area">
                <div class="modal fade" id="cartMiniModal" tabindex="-1" aria-labelledby="cartMiniModal" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="tp-cartmini__wrapper">
                                <div class="tp-cartmini__top d-flex align-items-center justify-content-between">
                                    <h4>Your Cart</h4>
                                    <div class="tp-cartminit__close">
                                        <button type="button" data-bs-dismiss="modal" data-bs-target="#cartMiniModal" class="tp-cartmini__close-btn"> <i class="fal fa-times"></i></button>
                                    </div>
                                </div>
                                <div class="tp-cartmini__list">
                                    <ul>
                                        <li class="tp-cartmini__item p-relative d-flex align-items-start">
                                            <div class="tp-cartmini__thumb mr-15">
                                                <a href="shop-details.html">
                                                    <img src="assets/img/shop/product.png" alt="">
                                                </a>
                                            </div>
                                            <div class="tp-cartmini__content">
                                                <h3 class="tp-cartmini__title">
                                                    <a href="shop-details.html">Form Stylish Glass Base</a>
                                                </h3>
                                                <span class="tp-cartmini__price">
                                                  <span class="price">1 × $70.00</span>
                                               </span>
                                            </div>
                                            <a href="#" class="tp-cartmini__remove">
                                                <i class="fal fa-times"></i>
                                            </a>
                                        </li>
                                        <li class="tp-cartmini__item p-relative d-flex align-items-start">
                                            <div class="tp-cartmini__thumb mr-15">
                                                <a href="shop-details.html">
                                                    <img src="assets/img/shop/product-2.png" alt="">
                                                </a>
                                            </div>
                                            <div class="tp-cartmini__content">
                                                <h3 class="tp-cartmini__title">
                                                    <a href="shop-details.html">Form Jogar Shoes</a>
                                                </h3>
                                                <span class="tp-cartmini__price">
                                                  <span class="price">1 × $95.99</span>
                                               </span>
                                            </div>
                                            <a href="#" class="tp-cartmini__remove">
                                                <i class="fal fa-times"></i>
                                            </a>
                                        </li>
                                        <li class="tp-cartmini__item p-relative d-flex align-items-start">
                                            <div class="tp-cartmini__thumb mr-15">
                                                <a href="shop-details.html">
                                                    <img src="assets/img/shop/product-3.png" alt="">
                                                </a>
                                            </div>
                                            <div class="tp-cartmini__content">
                                                <h3 class="tp-cartmini__title">
                                                    <a href="shop-details.html">Alarm Cloack Chinese</a>
                                                </h3>
                                                <span class="tp-cartmini__price">
                                                  <span class="price">1 × $120.00</span>
                                               </span>
                                            </div>
                                            <a href="#" class="tp-cartmini__remove">
                                                <i class="fal fa-times"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tp-cartmini__total d-flex align-items-center justify-content-between">
                                    <h5>Total</h5>
                                    <span>$180.00</span>
                                </div>
                                <div class="tp-cartmini__bottom">
                                    <a href="cart.html" class="tp-cartmini-btn w-100 mb-20">view cart</a>
                                    <a href="checkout.html" class="tp-cartmini-btn-2 w-100">checkout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="body-overlay"></div>--}}
            <!-- cart mini area end -->

            <!-- main-header-area-end -->
        </header>

        <!-- main-area start -->
        {{ $slot }}
        <!-- main-area end -->

        <!-- footer-area-start -->
        <footer>
            <div class="tp-footer-agen-area p-relative">
                <div class="footer-area pt-120 pb-70  bg-position-default" style="background-color : #35639c; background-image: url({{asset('assets/images/breadcrumb/bg-circuit-1.png')}})">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-3  col-md-6">
                                <div class="tp-footer-widget tp-footer-colum1 mb-40  wow fadeInUp" data-wow-delay=".3s" data-wow-duration="1s">
                                    <div class="tp-footer-logo mb-20">
                                        <a href="#"><img style="height: 60px;" src="{{asset('assets/images/logo/logo-white.png')}}" alt="{{env('APP_NAME')}}"></a>
                                    </div>
                                    <div class="tp-footer-content-3 mb-20">
                                        <p class="tp-footer-para-2">Cabinet de conseil et d'expertise technique spécialiste de la sécurité du système d'information.</p>
                                        <a href="tel:+22997346464" class="tp-footer-number">+229 97 34 64 64</a>
                                        <a href="mailto:contact@admsecur.com" class="tp-footer-email m-0">contact@admsecur.com</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3  col-md-6">
                                <div class="tp-footer-widget tp-footer-colum2 mb-40  wow fadeInUp" data-wow-delay=".5s" data-wow-duration="1s">
                                    <h3 class="tp-footer-widget-title mb-20">Nos services</h3>
                                    <div class="tp-footer-content">
                                        <ul class="tp-footer-link">
                                            <li><a href="{{route('web.councilGovernance')}}">Conseil & Gouvernance</a></li>
                                            <li><a href="{{route('web.audissi')}}">Audit SSI</a></li>
                                            <li><a href="{{route('web.projectManagement')}}">Pilotage de projet</a></li>
                                            <li><a href="{{route('web.solutionsSecurite')}}">Intérgations de solutions</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="tp-footer-widget tp-footer-colum3 mb-40  wow fadeInUp" data-wow-delay=".7s" data-wow-duration="1s">
                                    <h3 class="tp-footer-widget-title mb-20">Nos formations</h3>
                                    <div class="tp-footer-content">
                                        <ul class="tp-footer-link">
                                            <li><a href="{{route('web.ourCertificationsOffers')}}">Certifications</a></li>
                                            <li class="d-none"><a href="">Formation en entreprise</a></li>
                                            <li class="d-none"><a href="">Nos cursus</a></li>
                                            <li class="d-none"><a href="">E-learning</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-8">
                                <div class="tp-footer-widget tp-footer-colum3 mb-40  wow fadeInUp" data-wow-delay=".7s" data-wow-duration="1s">
                                    <h3 class="tp-footer-widget-title mb-20">Liens utiles</h3>
                                    <div class="tp-footer-content">
                                        <ul class="tp-footer-link">
                                            <li><a href="{{route('web.about')}}">À propos de ADMSECUR</a></li>
                                            <li><a href="{{route('web.contact')}}">Contactez-nous</a></li>
                                            <li><a href="{{route('web.events')}}">Actualités</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tp-footer-bootom-agen pt-15 pb-15">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-4 col-lg-4 col-md-4">
                                <div class="tp-footer-copyright">
                                    <p class="m-0"> Copyright 2024 {{env("APP_NAME")}} All Rights Reserved.</p>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-3 col-md-2">
                                <div class="tp-footer-agen-social text-center">
                                    <a target="_blank" href="https://www.facebook.com/AdmSecur"><i class="fa-brands fa-facebook-f"></i></a>
                                    <a target="_blank" href="https://www.linkedin.com/company/admsecur-sarl/"><i class="fa-brands fa-linkedin-in"></i></a>
                                    <a target="_blank" href="https://instagram.com/admsecur?igshid=YmMyMTA2M2Y="><i class="fa-brands fa-instagram"></i></a>
                                    <a target="_blank" href="https://twitter.com/admsecur"><i class="fa-brands fa-twitter"></i></a>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-5 col-md-6">
                                <div class="tp-footer-copyright tp-footer-copyright-2 text-right">
                                    <a target="_blank" href="{{route('web.career')}}">Carrière</a>
                                    <a href="{{route('web.privacyPolicy')}}">Politique de confidentialité</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- footer-area-end -->
        <!-- JS here -->
        <script src="{{asset('assets/js/vendor/jquery.js')}}"></script>
        <script src="{{asset('assets/js/vendor/waypoints.js')}}"></script>
        <script src="{{asset('assets/js/bootstrap-bundle.js')}}"></script>
        <script src="{{asset('assets/js/meanmenu.js')}}"></script>
        <script src="{{asset('assets/js/swiper-bundle.js')}}"></script>
        <script src="{{asset('assets/js/ion.rangeSlider.min.js')}}"></script>
        <script src="{{asset('assets/js/magnific-popup.js')}}"></script>
        <script src="{{asset('assets/js/jquery.counterup.min.js')}}"></script>
        <script src="{{asset('assets/js/one-page-nav-min.js')}}"></script>
        <script src="{{asset('assets/js/wow.js')}}"></script>

        @livewireScripts

        <script src="{{asset('assets/js/main.js')}}"></script>

        @stack('scripts')

    </body>

</html>




