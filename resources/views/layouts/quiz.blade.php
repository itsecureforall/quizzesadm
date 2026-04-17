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

        <!-- Icons -->
        <link rel="stylesheet" href="{{asset('auth/vendor/fonts/tabler-icons.css')}}" />

        <!-- CSS here -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

        <!-- theme colors -->
        <link rel="stylesheet" href="{{asset('quiz/css/colors.css')}}" />

        <!-- Theme Style -->
        <link rel="stylesheet" href="{{asset('quiz/css/style.css')}}" />
        <link rel="stylesheet" href="{{asset('auth/vendor/css/theme-default.css')}}" />
        <link rel="stylesheet" href="{{asset('quiz/css/animation.css')}}" />
        <link rel="stylesheet" href="{{asset('quiz/css/responsive.css')}}" />
        <!-- thankyou -->
        @livewireStyles

        @stack('styles')

    </head>
    <body>
        <!-- main-area start -->
        {{ $slot }}

        <!-- JS here -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

        @livewireScripts

        @stack('scripts')
    </body>

</html>




