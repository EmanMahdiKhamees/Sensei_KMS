<!doctype html>
<html class="no-js" lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Sensei KMS - @yield('title')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/kms_logo.png') }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- favicon
             ============================================ -->
    <link rel="icon" type="image/png" href="{{ asset('assets/kms_logo.png') }}">

    <!-- Google Fonts
  ============================================ -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <!-- Bootstrap CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}">
    <!-- Bootstrap CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/font-awesome.min.css') }}">
    <!-- owl.carousel CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/owl.theme.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/owl.transitions.css') }}">
    <!-- meanmenu CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/meanmenu/meanmenu.min.css') }}">
    <!-- animate CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/animate.css') }}">
    <!-- normalize CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/normalize.css') }}">
    <!-- mCustomScrollbar CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/scrollbar/jquery.mCustomScrollbar.min.css') }}">
    <!-- jvectormap CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/jvectormap/jquery-jvectormap-2.0.3.css') }}">
    <!-- notika icon CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/notika-custom-icon.css') }}">
    <!-- wave CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/wave/waves.min.css') }}">
    <!-- main CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/main.css') }}">
    <!-- style CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
    <!-- responsive CSS
  ============================================ -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/responsive.css') }}">

    <link rel="stylesheet" href="{{ asset('admin/assets/css/custom.css') }}">

    <link rel="stylesheet" href="{{ asset('admin/assets/css/admin-dark.css') }}">

    <!-- modernizr JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/vendor/modernizr-2.8.3.min.js') }}"></script>
</head>

<body x-data="{
    dark: localStorage.getItem('admin_theme') === 'dark'
}" x-init="if (dark) document.body.classList.add('admin-dark')" :class="{ 'admin-dark': dark }">

    <!-- Start Header Top Area -->
    @include('admin.include.navbar')
    <!-- End Header Top Area -->

    <!-- Start Tabs Top Area -->
    @include('admin.include.tabs')
    <!-- End Tabs Top Area -->

    <!-- Start Status area -->
    @include('admin.include.content')
    <!-- End Status area-->

    <!-- Start Status area -->
    @include('admin.include.footer')
    <!-- End Footer area-->

    <!-- jquery
  ============================================ -->
    <script src="{{ asset('admin/assets/js/vendor/jquery-1.12.4.min.js') }}"></script>
    <!-- bootstrap JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/bootstrap.min.js') }}"></script>
    <!-- wow JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/wow.min.js') }}"></script>
    <!-- price-slider JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/jquery-price-slider.js') }}"></script>
    <!-- owl.carousel JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/owl.carousel.min.js') }}"></script>
    <!-- scrollUp JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/jquery.scrollUp.min.js') }}"></script>
    <!-- meanmenu JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/meanmenu/jquery.meanmenu.js') }}"></script>
    <!-- counterup JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/counterup/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/counterup/waypoints.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/counterup/counterup-active.js') }}"></script>
    <!-- mCustomScrollbar JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/scrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script>
    <!-- jvectormap JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/jvectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('admin/assets/js/jvectormap/jvectormap-active.js') }}"></script>
    <!-- sparkline JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/sparkline/sparkline-active.js') }}"></script>
    <!-- sparkline JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('admin/assets/js/flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('admin/assets/js/flot/curvedLines.js') }}"></script>
    <script src="{{ asset('admin/assets/js/flot/flot-active.js') }}"></script>
    <!-- knob JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/knob/jquery.knob.js') }}"></script>
    <script src="{{ asset('admin/assets/js/knob/jquery.appear.js') }}"></script>
    <script src="{{ asset('admin/assets/js/knob/knob-active.js') }}"></script>
    <!--  wave JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/wave/waves.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/wave/wave-active.js') }}"></script>
    <!--  todo JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/todo/jquery.todo.js') }}"></script>
    <!-- plugins JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/plugins.js') }}"></script>
    <!--  Chat JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/chat/moment.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/chat/jquery.chat.js') }}"></script>
    <!-- main JS
  ============================================ -->
    <script src="{{ asset('admin/assets/js/main.js') }}"></script>
    <!-- tawk chat JS
  ============================================ -->
    {{-- <script src="{{ asset('admin/assets/js/tawk-chat.js') }}"></script> --}}

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')

</body>

</html>
