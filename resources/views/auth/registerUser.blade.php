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
        <link rel="stylesheet" href="{{asset('auth/vendor/fonts/tabler-icons.css')}}" />
        <link rel="stylesheet" href="{{asset('auth/vendor/fonts/flag-icons.css')}}" />

        <!-- Core CSS -->
        <link rel="stylesheet" href="{{asset('auth/vendor/css/core.css')}}" />
        <link rel="stylesheet" href="{{asset('auth/vendor/css/theme-default.css')}}" />

        <!-- Vendors CSS -->
        <link rel="stylesheet" href="{{asset('auth/vendor/libs/node-waves/node-waves.css')}}" />
        <link rel="stylesheet" href="{{asset('auth/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />
        <link rel="stylesheet" href="{{asset('auth/vendor/libs/typeahead-js/typeahead.css')}}" />

        <!-- Page CSS -->
        <!-- Page -->
        <link rel="stylesheet" href="{{asset('auth/vendor/css/pages/page-auth.css')}}" />

        <!-- Helpers -->
        <script src="{{asset('auth/vendor/js/helpers.js')}}"></script>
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
                <div class="w-px-600 mx-auto">
                    <!-- Logo -->
                    <div class="app-brand mb-4">
                        <a href="{{route('web.home')}}" class="app-brand-link gap-2">
                            <img style="width: 200px" class="" src="{{ asset('assets/images/logo/logo.png') }}" srcset="{{ asset('assets/images/logo/logo.png') }} 2x" alt="logo">
                        </a>
                    </div>
                    <!-- /Logo -->
                    <h3 class="mb-1">Créez votre compte gratuit 👋</h3>
                    <p class="mb-4">Accédez à des dizaines de formations pratiques pour développer et valider les compétences en cybersécurité les plus demandées du secteur.</p>

                    <form class="mb-3" method="POST" action="{{ route('post.admin.register') }}">
                        @csrf
                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="lastname" class="form-label">Nom *</label>
                                    <input name="lastname" autocomplete="off" type="text" class="form-control @error('lastname') is-invalid @enderror" required id="lastname" placeholder="Nom de famille">
                                    @error('lastname') <span class="invalid-feedback" role="alert"> <strong>{{ $message }}</strong> </span> @enderror
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="firstname" class="form-label">Prénom *</label>
                                    <input name="firstname" autocomplete="off" type="text" class="form-control @error('firstname') is-invalid @enderror" required id="firstname" placeholder="Prénom">
                                    @error('firstname') <span class="invalid-feedback" role="alert"> <strong>{{ $message }}</strong> </span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse email professionnelle *</label>
                            <input name="email" autocomplete="off" type="email" class="form-control @error('email') is-invalid @enderror" required id="email" placeholder="Adresse email professionnelle">
                            @error('email') <span class="invalid-feedback" role="alert"> <strong>{{ $message }}</strong> </span> @enderror
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Mot de passe *</label>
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

                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Confirmation du mot de passe *</label>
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

                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Numéro de téléphone *</label>
                                    <input name="phone" autocomplete="off" type="text" class="form-control @error('phone') is-invalid @enderror" required id="phone" placeholder="Téléphone">
                                    @error('phone') <span class="invalid-feedback" role="alert"> <strong>{{ $message }}</strong> </span> @enderror
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="company" class="form-label">Entreprise</label>
                                    <input name="company" autocomplete="off" type="text" class="form-control @error('company') is-invalid @enderror" required id="company" placeholder="Nom de l'entreprise">
                                    @error('company') <span class="invalid-feedback" role="alert"> <strong>{{ $message }}</strong> </span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember-me" />
                                <label class="form-check-label" for="remember-me"> J'ai lu et j'accepte les conditions générales et la politique de confidentialité </label>
                            </div>
                        </div>
                        <button class="btn btn-primary d-grid w-100">Enregistrer le compte</button>
                    </form>

                    <p class="text-center">
                        <span>Vous avez déjà un compte?</span>
                        <a href="">
                            <span>Connectez-vous</span>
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

        <script src="{{asset('auth/vendor/libs/jquery/jquery.js')}}"></script>
        <script src="{{asset('auth/vendor/libs/popper/popper.js')}}"></script>
        <script src="{{asset('auth/vendor/js/bootstrap.js')}}"></script>
        <script src="{{asset('auth/vendor/libs/node-waves/node-waves.js')}}"></script>
        <script src="{{asset('auth/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
        <script src="{{asset('auth/vendor/libs/hammer/hammer.js')}}"></script>
        <script src="{{asset('auth/vendor/libs/i18n/i18n.js')}}"></script>
        <script src="{{asset('auth/vendor/libs/typeahead-js/typeahead.js')}}"></script>
        <script src="{{asset('auth/vendor/js/menu.js')}}"></script>

        <!-- endbuild -->

        <!-- Main JS -->
        <script src="{{asset('auth/js/main.js')}}"></script>

        <!-- Page JS -->
        <script src="{{asset('auth/js/pages-auth.js')}}"></script>
    </body>
</html>
