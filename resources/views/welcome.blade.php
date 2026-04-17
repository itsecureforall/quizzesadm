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
<body style="font-size: 10px;">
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

                    </div>
                </div>
                <div class="col-lg-3 col-6">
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



    <!-- main-header-area-end -->
</header>

<!-- main-area start -->
<main id="main_cont" style="padding: 100%">
    <style>

        .blueBlock {
            background-color:#008cce
        }
        .grayBlock {
            background-color:#f7f9fb
        }
        .netwrix-red-button {
            font-size:2.3rem;
            font-weight:300;
            padding:10px 32px;
            color:#fff;
            background:#da262f;
            border-radius:8px
        }
        .netwrix-red-button:hover {
            background:#e53941;
            box-shadow:none
        }
        .nwx-blue-border-button {
            color:#fff;
            border:2px solid #008cce;
            font-size:1.6rem;
            padding:7px 30px;
            border-radius:5px
        }
        .nwx-blue2-border-button,
        .nwx-bordered-button-base,
        .nwx-red2-border-button {
            font-size:15px;
            font-weight:600;
            border-radius:5px;
            border-width:2px;
            border-style:solid
        }
        .nwx-blue2-border-button:hover,
        .nwx-bordered-button-base:hover,
        .nwx-red2-border-button:hover {
            color:#fff
        }
        .nwx-blue2-border-button {
            color:#0068da;
            border-color:#0068da
        }
        .nwx-blue2-border-button:hover {
            background-color:#0068da
        }
        .nwx-blue2-border-button:focus {
            color:#0068da
        }
        .nwx-blue2-border-button:focus:hover {
            color:#fff
        }
        .nwx-red2-border-button {
            color:#da262e;
            border-color:#da262e
        }
        .nwx-red2-border-button:hover {
            background-color:#da262e
        }
        .nwx-red2-border-button:focus {
            color:#da262e
        }
        .nwx-red2-border-button:focus:hover {
            color:#fff
        }
        .no-wrap {
            white-space:nowrap
        }
        button.nwx-large-btn {
            height:50px
        }
        .nwx-large-btn {
            font-size:1.8rem;
            line-height:1.45;
            font-weight:400;
            padding:11px 30px
        }
        .nwx-medium-btn {
            font-size:1.6rem;
            padding:10px 30px
        }
        .nwx-medium-btn,
        .nwx-small-btn {
            font-weight:600;
            line-height:1.45
        }
        .nwx-small-btn {
            font-size:1.4rem;
            padding:8px 30px
        }
        button.nwx-small-btn {
            height:40px
        }
        .nwx-red-btn {
            color:#fff;
            background-color:#da262e
        }
        .nwx-red-btn:hover {
            background-color:#e53941;
            color:#fff
        }
        .nwx-blue-btn {
            color:#fff;
            background-color:#0090ff
        }
        .nwx-blue-btn:hover {
            background-color:#0778f4
        }
        .nwx-blue2-btn {
            color:#fff;
            background-color:#0068da
        }
        .nwx-blue2-btn:hover {
            background-color:#1b9dda
        }
        .nwx-blue3-btn {
            color:#fff;
            background-color:#0090ff
        }
        .nwx-blue3-btn:hover {
            background-color:#1b9dda
        }
        .nwx-white-link {
            color:#fff;
            border-bottom:1px solid #fff
        }
        .nwx-white-link:active,
        .nwx-white-link:focus,
        .nwx-white-link:hover {
            color:#fff;
            border-bottom:1px solid transparent
        }
        .nwx-gray-link {
            color:#54585c;
            border-bottom:1px solid #c2c2c2
        }
        .nwx-gray-link:active,
        .nwx-gray-link:focus,
        .nwx-gray-link:hover {
            color:#0291f9;
            border-bottom-color:#0291f9
        }
        @font-face {
            font-display:swap;
            font-family:Roboto Condensed;
            src:url(/fonts/roboto-condensed/roboto-condensed-v19-latin_cyrillic-regular.woff2) format("woff2"),
            url(/fonts/roboto-condensed/roboto-condensed-v19-latin_cyrillic-regular.woff) format("woff");
            font-weight:400;
            font-style:normal
        }
        @font-face {
            font-display:swap;
            font-family:Roboto Condensed;
            src:url(/fonts/roboto-condensed/roboto-condensed-v19-latin_cyrillic-700.woff2) format("woff2"),
            url(/fonts/roboto-condensed/roboto-condensed-v19-latin_cyrillic-700.woff) format("woff");
            font-weight:600;
            font-style:normal
        }
        @font-face {
            font-display:swap;
            font-family:Roboto;
            src:url(/fonts/roboto/roboto-v27-latin_cyrillic-regular.woff2) format("woff2"),
            url(/fonts/roboto/roboto-v27-latin_cyrillic-regular.woff) format("woff");
            font-weight:400;
            font-style:normal
        }
        @font-face {
            font-display:swap;
            font-family:Roboto;
            src:url(/fonts/roboto/roboto-v27-latin_cyrillic-500.woff2) format("woff2"),
            url(/fonts/roboto/roboto-v27-latin_cyrillic-500.woff) format("woff");
            font-weight:500;
            font-style:normal
        }
        @font-face {
            font-display:swap;
            font-family:Roboto;
            src:url(/fonts/roboto/roboto-v27-latin_cyrillic-700.woff2) format("woff2"),
            url(/fonts/roboto/roboto-v27-latin_cyrillic-700.woff) format("woff");
            font-weight:600;
            font-style:normal
        }
        @font-face {
            font-display:swap;
            font-family:Open Sans;
            src:url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-regular.woff2) format("woff2"),
            url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-regular.woff2) format("woff");
            font-weight:400;
            font-style:normal
        }
        @font-face {
            font-display:swap;
            font-family:Open Sans;
            src:url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-italic.woff2) format("woff2"),
            url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-italic.woff) format("woff");
            font-weight:400;
            font-style:italic
        }
        @font-face {
            font-display:swap;
            font-family:Open Sans;
            src:url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-300.woff2) format("woff2"),
            url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-300.woff) format("woff");
            font-weight:300;
            font-style:normal
        }
        @font-face {
            font-display:swap;
            font-family:Open Sans;
            src:url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-600.woff2) format("woff2"),
            url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-600.woff) format("woff");
            font-weight:600;
            font-style:normal
        }
        @font-face {
            font-display:swap;
            font-family:Open Sans;
            src:url(/fonts/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-700.woff2) format("woff2"),
            url(/fonts/opensans/opensans/open-sans-v15-latin-ext_latin_cyrillic-ext_cyrillic-700.woff) format("woff");
            font-weight:700;
            font-style:normal
        }
        .roboto {
            font-family:Roboto,sans-serif
        }
        .roboto-condensed {
            font-family:Roboto Condensed,sans-serif
        }
        body {
            background:#f7f9fb
        }
        #navbar_cont {
            box-shadow:none!important
        }
        #navbar_cont .navbar-brand:hover {
            background:none!important
        }
        #navbar_cont .navbar-brand>img {
            width:128px
        }
        @media (min-width:1260px) and (max-width:1599px),(min-width:1600px) {
            #navbar_cont .navbar-brand {
                padding:33px 15px 28px 32px;
            }
        }
        @media (min-width:768px) and (max-width:1259px) {
            #navbar_cont .navbar-brand {
                position:absolute;
                left:50%;
                margin-left:-81px;
                padding:33px 15px 28px
            }
        }
        @media (max-width:767px) {
            #navbar_cont .navbar-brand {
                position:absolute;
                left:50%;
                margin-left:-65px;
                padding:15px 0 16px
            }
        }
        @media (min-width:1600px) {
            #navbar_cont>.container-fluid {
                max-width:1570px
            }
        }
        .thank_you_msg_cont {
            color:#54585c;
            text-align:center;
            padding-top:90px
        }
        .thank_you_msg_cont h1.thank_you_heading {
            font-size:4rem;
            font-weight:300;
            line-height:1.25
        }
        @media (min-width:768px) and (max-width:1259px),(min-width:1260px) and (max-width:1599px) {
            .thank_you_msg_cont h1.thank_you_heading {
                font-size:3rem
            }
        }
        .thank_you_msg_cont h4.thank_you_heading {
            font-size:1.6rem;
            font-weight:400;
            padding-top:6px;
            line-height:1.75
        }
        @media (min-width:1260px) and (max-width:1599px) {
            .thank_you_msg_cont h4.thank_you_heading {
                font-size:1.4rem
            }
        }
        .thank_you_msg_cont a {
            color:#008cce;
            border-bottom:1px solid rgba(51,122,183,.6);
            padding-bottom:1px
        }
        .thank_you_msg_cont a.pp-link {
            color:#337ab7;
            border-bottom:1px solid rgba(51,122,183,.4)
        }
        .thank_you_msg_cont a.pp-link:hover {
            border-bottom:1px solid #337ab7
        }
        .thank_you_msg_cont .button_mobile {
            transition:background,color .5s ease;
            border:2px solid #1f9ad5;
            color:#1f9ad5;
            font-size:1.4rem;
            background:#fff;
            display:inline-block;
            padding:8px 31px;
            position:relative;
            outline:none;
            min-width:200px
        }
        .progress {
            margin-top:16px;
            height:16px
        }
        .progress-bar-success {
            background-color:#24b78b
        }
        .step {
            text-align:center;
            border:1px solid #c6cfd4;
            background:#fff;
            position:absolute;
            width:49px;
            height:49px;
            border-radius:50%;
            color:#54585c;
            padding-top:13px;
            font-size:15px;
            top:0;
            z-index:10
        }
        .step.active {
            border:1px solid transparent;
            box-shadow:0 0 0 10px rgba(16,184,148,.2);
            color:#10b894
        }
        .step-one {
            left:0
        }
        .step-two {
            left:50%;
            margin-left:-25px
        }
        .step-three {
            right:0
        }
        .step-text {
            position:absolute;
            bottom:-30px;
            left:-40px;
            width:133px;
            color:#54585c;
            font-size:13px;
            font-weight:400
        }
        @media (max-width:767px),(min-width:768px) and (max-width:1259px) {
            .step-text {
                bottom:-55px;
                left:-21px;
                width:90px
            }
        }
        @media (max-width:767px) {
            .progress-cont {
                margin-top:60px
            }
        }
        #main_cont,
        header {
            background:#f2f5f8
        }
        footer,
        main {
            background:#fff
        }
        main {
            padding-top:65px
        }
        .container+.thank-you-msg-cont {
            margin-top:110px
        }
        .thank-you-msg-cont {
            background:#f2f5f8;
            text-align:center;
            color:#333;
            padding:0 10px 95px
        }
        .thank-you-msg-cont .thank-you-container {
            max-width:1075px;
            padding:0 15px;
            margin:0 auto
        }
        @media (min-width:768px) and (max-width:1259px) {
            .thank-you-msg-cont .thank-you-container {
                max-width:1075px
            }
        }
        .thank-you-msg-cont .thank-you-msg-solutions {
            margin-top:48px;
            display:-webkit-box;
            display:-ms-flexbox;
            display:flex;
            flex-wrap:wrap;
            justify-content:center;
            grid-gap:20px;
            gap:20px
        }
        .thank-you-msg-cont .thank-you-msg-solutions .thank-you-msg-solution {
            width:100%;
            max-width:300px;
            min-height:180px;
            padding:38px 20px 11px;
            box-shadow:0 1px 2px rgba(53,69,86,.1);
            border-radius:5px;
            background:#fff
        }
        .thank-you-msg-cont .thank-you-msg-solutions .thank-you-msg-solution:hover .thank-you-msg-solution-heading:after {
            opacity:1
        }
        .thank-you-msg-cont .thank-you-msg-solutions .thank-you-msg-solution-heading {
            width:-webkit-fit-content;
            width:-moz-fit-content;
            width:fit-content;
            margin:0 auto;
            position:relative;
            font-size:1.8rem;
            font-weight:600;
            color:#0068da
        }
        .thank-you-msg-cont .thank-you-msg-solutions .thank-you-msg-solution-heading:after {
            content:"";
            display:block;
            position:absolute;
            width:100%;
            height:2px;
            background-color:#0068da;
            bottom:0;
            opacity:0;
            transition:opacity .3s ease-in-out
        }
        .thank-you-msg-cont .thank-you-msg-solutions .thank-you-msg-solution-description {
            margin-top:16px;
            font-size:1.6rem;
            line-height:175%;
            color:#354556
        }
        .thank-you-msg-cont .icon-container {
            margin-bottom:34px
        }
        @media (max-width:767px) {
            .thank-you-msg-cont h4.thank-you-heading {
                text-align:left
            }
        }
        .thank-you-msg-cont h1 {
            font-weight:600;
            font-size:5.6rem;
            line-height:55px;
            margin:0 0 31px
        }
        @media (min-width:1260px) and (max-width:1599px) {
            .thank-you-msg-cont h1 {
                font-size:4rem
            }
        }
        @media (min-width:768px) and (max-width:1259px) {
            .thank-you-msg-cont h1 {
                font-size:4rem
            }
        }
        @media (max-width:767px) {
            .thank-you-msg-cont h1 {
                font-size:2.4rem;
                line-height:38px
            }
        }
        .thank-you-msg-cont h4 {
            font-size:1.6rem;
            line-height:30px;
            margin:0
        }
        .thank-you-msg-cont h4.thank-you-heading-solutions {
            margin-top:45px
        }
        .browser-demo-cont {
            text-align:center;
            border-bottom:1px solid #d8dce0;
            padding:110px 10px 123px
        }
        .browser-demo-cont p {
            font-size:1.6rem;
            line-height:30px;
            color:#333;
            margin-bottom:50px
        }
        .browser-demo-cont .btn_filled_red {
            padding:13px 28px
        }
        .topics-cont {
            padding:110px 0 0;
            text-align:center;
            color:#333
        }
        .topics-cont h4 {
            font-weight:600;
            font-size:3rem;
            line-height:41px;
            margin:0 0 25px
        }
        @media (max-width:767px) {
            .topics-cont h4 {
                font-size:2.6rem;
                line-height:36px
            }
        }
        .topics-cont p {
            font-size:1.6rem;
            line-height:30px;
            margin:0 0 41px
        }
        .topics-cont .topic-list {
            display:-webkit-box;
            display:-ms-flexbox;
            display:flex;
            justify-content:center;
            align-items:stretch;
            flex-wrap:wrap
        }
        .topics-cont .topic-list .topic-item {
            text-align:center;
            background:#fff;
            flex:0 0 405px;
            padding:55px 80px;
            margin:0 10px 20px;
            cursor:pointer;
            transition:box-shadow .2s
        }
        @media (min-width:768px) and (max-width:1259px) {
            .topics-cont .topic-list .topic-item {
                box-shadow:0 2px 10px rgba(17,39,66,.3);
                border-radius:4px;
                flex:0 0 327px;
                padding:50px 20px
            }
        }
        @media (max-width:767px) {
            .topics-cont .topic-list .topic-item {
                box-shadow:0 2px 10px rgba(17,39,66,.3);
                border-radius:4px;
                flex:0 0 306px;
                padding:50px 20px
            }
        }
        @media (min-width:768px) and (max-width:1259px) {
            .topics-cont .topic-list .topic-item:nth-child(3) {
                display:none
            }
        }
        .topics-cont .topic-list .topic-item:hover {
            box-shadow:0 2px 10px rgba(17,39,66,.3);
            border-radius:4px
        }
        .topics-cont .topic-list .topic-item .topic-icon {
            margin-bottom:22px
        }
        .topics-cont .topic-list .topic-item .topic-type {
            font-size:1.3rem;
            line-height:30px;
            color:#778593;
            margin-bottom:4px
        }
        .topics-cont .topic-list .topic-item .topic-text a {
            font-weight:600;
            font-size:1.7rem;
            line-height:30px;
            color:#0068da;
            border-bottom:1px solid rgba(0,104,218,0);
            transition:border-bottom .2s
        }
        .topics-cont .topic-list .topic-item:hover .topic-text a {
            border-bottom:1px solid rgba(0,104,218,.35)
        }


        .thank_you_msg_cont {
            text-align: center;
            padding-top: 90px;
        }

        h1.thank_you_heading {
            font-weight: 300;
            font-size: 5.2rem;

        }

        h4.thank_you_heading {
            font-size: 1.8rem;
            line-height: 1.5;
        }

        .thank_you_heading_pdf {
            font-size: 1.8rem;
            line-height: 1.5;
            padding-top: 0;
        }

        .thank_you_msg_cont a {
            border-bottom: 1px solid rgba(51, 122, 183, 0.6);
            padding-bottom: 1px;
        }

        .next_steps_cont {
            background: #F7F7F7;
            padding: 62px 0px;
            margin-top: 125px;
        }

        .thank_you_slide {
            position: relative;
            color: #FFF;
            background: #0c70b8;
            padding: 45px 28px;
            cursor: pointer;
        }

        .thank_you_slide div:nth-child(1) {
            font-size: 2.7rem;
            font-weight: 300;
        }

        .thank_you_slide div:nth-child(2) {
            margin-top: 11px;
            font-size: 1.4rem;
            min-height: 100px;
        }

        .thank_you_slide div:nth-child(3) {
            font-size: 1.7rem;
        }

        .button_mobile {
            transition: background, color 0.5s ease;
            border: 2px solid #1F9AD5;
            color: #1F9AD5;
            font-size: 2.7rem;
            background: #FFF;
            display: inline-block;
            padding: 18px 45px;
            position: relative;
            outline: none;
        }

        .button_mobile:hover, .button_mobile:active {
            border: 2px solid #1F9AD5;
            color: #FFF;
            background: #1F9AD5;
        }

        .button_mobile_cont {
            margin: 55px 0px;
        }

        .icon_resend {
            display: none;
            font-size: 3rem;
            color: #008DD1;
            position: absolute;
            left: -60px;
            top: 50%;
            margin-top: -15px;
        }

        @media (max-width: 1259px) {
            .button_mobile {
                font-size: 2rem;
                padding: 10px 35px;
            }

            h1.thank_you_heading {
                font-size: 4rem;

            }

            h4.thank_you_heading {
                font-size: 2rem;
            }

            .thank_you_slide div:nth-child(1) {
                font-size: 1.9rem;
            }

            .thank_you_slide div:nth-child(2) {
                font-size: 1.25rem;
            }

            .thank_you_slide div:nth-child(3) {
                font-size: 1.5rem;
            }

            .thank_you_slide {
                padding-bottom: 10px;
            }

        }

        @media (max-width: 767px) {
            .step-text {
                bottom: -75px !important;
                width: 100px;
            }

            .button_mobile {
                font-size: 4.5vw;
                padding: 4% 9%;
            }

            h1.thank_you_heading {
                font-size: 11.5vw;
            }

            h4.thank_you_heading {
                font-size: 4vw;
            }

            .thank_you_slide div:nth-child(1) {
                font-size: 3.7rem;
            }

            .thank_you_slide div:nth-child(2) {

                font-size: 2rem;
            }

            .thank_you_slide div:nth-child(3) {
                font-size: 2.5rem;
            }

            .thank_you_slide {
                padding-bottom: 10px;
                margin-bottom: 32px;
            }
        }

        #navbar_cont .navbar-brand {
            padding: 33px 15px 28px 32px;
        }

        #navbar_cont .navbar-brand > img {
            width: 128px;
        }

        #navbar_cont .navbar-brand:hover {
            background: none !important;
        }

        /* Large Screen */
        @media (min-width: 1600px) {
            #navbar_cont > .container-fluid {
                max-width: 1570px;
            }

        }

        /* Small and XSmall Screen */
        @media (max-width: 1259px) {
            #navbar_cont .navbar-brand {
                position: absolute;
                left: 50%;
                margin-left: -81px;
                padding: 33px 15px 28px 15px;
            }
        }

        /* XSmall Screen */
        @media (max-width: 767px) {
            #navbar_cont .navbar-brand {
                padding: 15px 0 16px 0;
                margin-left: -65px;
            }
        }
    </style>

    <div class="thank-you-msg-cont">
        <div class="thank-you-container">
            <h1 class="thank-you-heading">
                Thanks for checking out our content!        </h1>
            <h4 class="thank-you-heading">
                Your download will begin in a moment. If it doesn't, please <a href="/landing/downloaddoc?key=7b26299ce1f83ada46f7889b4612b2a84a32ec89b908bb45232f7a4d969ea952" target="_blank">restart the download</a>.        </h4>
            <h4 class="thank-you-heading thank-you-heading-solutions">
                With Netwrix solutions, you can secure your organization across all the primary attack surfaces: data, identity and infrastructure. Learn more about our top solutions:        </h4>
        </div>
    </div>

    <script>
        $(function () {
            $('.thank_you_slide').on({
                mouseenter: function () {
                    $(this).closest('.next_steps_cont').find('.thank_you_slide').not(this).stop().animate({ 'opacity': '0.5' });
                },
                mouseleave: function () {
                    $(this).closest('.next_steps_cont').find('.thank_you_slide').stop().animate({ 'opacity': '1' });
                },
                click: function () {
                    window.open($(this).find('.typ_link').data('link'));
                },
            });
        });
    </script>

</main>
<!-- main-area end -->

<!-- footer-area-start -->
<footer>
    <div class="tp-footer-agen-area p-relative">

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




