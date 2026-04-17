<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light-style layout-wide">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Favicon -->
        <link rel="apple-touch-icon" sizes="180x180" href="{{asset('favicon.png')}}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{asset('favicon.png')}}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{asset('favicon.png')}}">
        <link rel="icon" type="image/png" href="{{asset('favicon.png')}}">

        <!-- Title -->
        <title>Espace login - ADMSECUR</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
            rel="stylesheet" />

        <!-- Icons -->
        <link rel="stylesheet" href="{{asset('auth/vendor/fonts/fontawesome.css')}}" />

        <!-- Core CSS -->
        <link rel="stylesheet" href="{{asset('auth/vendor/css/core.css')}}" />

        <link rel="stylesheet" href="{{asset('auth/vendor/css/theme-default.css')}}" />

        <!-- Page CSS -->
        <!-- Page -->
        <link rel="stylesheet" href="{{asset('auth/vendor/css/pages/page-auth.css')}}" />

        <!-- Helpers -->
        <script src="{{asset('aauth/vendor/js/helpers.js')}}"></script>
    </head>

    <body>
    <div class="authentication-wrapper authentication-cover authentication-bg">
        <div class="authentication-inner row">
            <!-- /Left Text -->
            <div class="d-none d-lg-flex col-lg-7 p-0">
                <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
                    <img src="{{asset('auth/img/img-14.png')}}" alt="auth-login-cover" class="img-fluid my-5 auth-illustration" >

                    <img src="{{asset('auth/img/illustrations/bg-shape-image-light.png')}}" alt="auth-login-cover" class="platform-bg">
                </div>
            </div>
            <!-- /Left Text -->

            <!-- Login -->
            <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
                <div class="w-px-400 mx-auto">
                    <!-- Logo -->
                    <div class="app-brand mb-4">
                        <a href="" class="app-brand-link gap-2">
                            <img style="width: 200px" class="" src="{{ asset('logo.png') }}" srcset="{{ asset('logo.png') }} 2x" alt="logo">
                        </a>
                    </div>
                    <!-- /Logo -->
                    <h3 class="mb-1">Welcome to E-ADMSECUR! 👋</h3>
                    <p class="mb-4">Connectez-vous à votre espace</p>

                    <form class="mb-3" method="POST" action="{{ route('post.admin.login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail</label>
                            <input name="email" autocomplete="off" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" required id="email" placeholder="name@mail.com">
                            @error('email') <span class="invalid-feedback" role="alert"> <strong>{{ $message }}</strong> </span> @enderror
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Mot de passe</label>
                                <a href="">
                                    <small>Mot de passe oublié?</small>
                                </a>
                            </div>
                            <div class="input-group input-group-merge">
                                <input
                                    type="password"
                                    id="password"
                                    class="form-control"
                                    name="password"
                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                    aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember-me" />
                                <label class="form-check-label" for="remember-me"> Se rappeler de moi </label>
                            </div>
                        </div>
                        <button class="btn btn-primary d-grid w-100">Se connecter</button>
                    </form>

                    <p class="text-center">
                        <span>Nouveau sur notre portail?</span>
                        <a href="{{route('get.admin.register')}}">
                            <span>Créer un compte</span>
                        </a>
                    </p>

                </div>
            </div>
            <!-- /Login -->
        </div>
    </div>

        <!-- app-root @e -->
        <!-- Core JS -->
        <!-- build:js assets/vendor/js/core.js -->


        <!-- endbuild -->

        <!-- Main JS -->

        <!-- Page JS -->
    </body>
</html>
