<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', 'छत्तीसगढ़ अभियोजन विभाग, छत्तीसगढ़ शासन')</title>
    <meta name="description" content="Chhattisgarh Prosecution Department, Government of Chhattisgarh, India.">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">
    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/tg-flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/default-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
</head>
<body class="{{ app()->getLocale() }}">
    {{-- Header --}}
    @include('public.layouts.include.public-header')
    {{-- Page Content --}}
    <main class="main-area fix">
        @yield('content')
    </main>

    {{-- Footer --}}
   @include('public.layouts.include.public-footer')

   {{-- <!-- The social media icon bar -->
<div class="icon-bar">
  <a href="#" class="facebook"><i class="fa-brands fa-facebook-f"></i></a>
  <a href="#" class="twitter"><i class="fa-brands fa-x-twitter"></i></a>
  <a href="#" class="google"><i class="fa-brands fa-instagram"></i></a>
  <a href="#" class="youtube"><i class="fa-brands fa-youtube"></i></a>
</div> --}}


    <!-- JS -->
    <script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.marquee.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.easy-ticker.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
