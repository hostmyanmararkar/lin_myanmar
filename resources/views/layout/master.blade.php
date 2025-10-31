<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="google-site-verification" content="@yield('google')" />
  <meta name="description" content="@yield('description')">
  <meta name="keywords" content="@yield('keywords')">
  <title>@yield('title') - Lin Myanmar Property</title>
  <link rel="shortcut icon" href="{{asset('imgs/lmp-logo.png')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('mixed/css/app.css')}}">
  <link href="https://fonts.googleapis.com/css2?family=Padauk:wght@400;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
  <link rel="stylesheet" type="text/css"
    href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.dataTables.min.css">

  {{-- Zawgyi font embed --}}
  @php
  $locale = in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en';
  @endphp
  @if ( $locale == 'my')
  <style type="text/css">
    /* @font-face {
      font-family: "Padauk";
      src: url("/fonts/Padauk-2.0_Regular_pc.ttf") format("truetype"),
           url("/fonts/Padauk-2.0_Bold_pc.ttf") format("truetype");
      font-weight: normal;
      font-style: normal;
    } */
    /* @font-face {
      font-family: "Padauk";
      src: url("/fonts/Padauk-webfont.eot");
      src: url("/fonts/Padauk-webfont.eot?#iefix") format("embedded-opentype"),
      url("/fonts/Padauk-webfont.woff") format("woff"),
      url("/fonts/Padauk-webfont.ttf") format("truetype");
      font-weight: normal;
      font-style: normal;
    } */

    @import url('https://fonts.googleapis.com/css2?family=Padauk:wght@400;700&display=swap');

    body,
    div,
    p,
    a,
    span,
    em,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    .entry-title,
    .byline,
    .entry-content,
    #sidebar-wrapper {
      font-family: "Padauk" !important;
    }
  </style>
  @endif

  <!-- For Zawgyi Font -->
  {{-- <link rel="stylesheet" href='https://mmwebfonts.comquas.com/fonts/?font=zawgyi' /> --}}

  <script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
  <script>
    (adsbygoogle = window.adsbygoogle || []).push({
      google_ad_client: "ca-pub-1002627943539469",
      enable_page_level_ads: true
    });
  </script>

  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-137680817-2"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'UA-137680817-2');
  </script>

  <!-- Facebook Pixel Code -->
  <script>
    ! function (f, b, e, v, n, t, s) {
      if (f.fbq) return;
      n = f.fbq = function () {
        n.callMethod ?
          n.callMethod.apply(n, arguments) : n.queue.push(arguments)
      };
      if (!f._fbq) f._fbq = n;
      n.push = n;
      n.loaded = !0;
      n.version = '2.0';
      n.queue = [];
      t = b.createElement(e);
      t.async = !0;
      t.src = v;
      s = b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
      'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '1381453265327614');
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=1381453265327614&ev=PageView&noscript=1" /></noscript>
  <!-- End Facebook Pixel Code -->

  <div id="fb-root"></div>
  <script async defer crossorigin="anonymous"
    src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v3.3&appId=2213347865570437&autoLogAppEvents=1">
  </script>

</head>

<body>

  @include('layout/nav')

  <div class="container">
    @include('layout.inc.messages')
  </div>
  @yield('content')

  <a class="btn btnMessenger" target="_blank" href="https://www.messenger.com/t/lin.myanmarproperty.12">
    <i class="fab fa-facebook-messenger"></i>
  </a>

  @include('layout/footer')

  <script type="text/javascript" src="{{asset('mixed/js/app.js')}}"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js">
  </script>

  <script type="text/javascript">
    var sc_project = 12246733;
    var sc_invisible = 1;
    var sc_security = "83e0711c";
  </script>
  <script type="text/javascript" src="https://www.statcounter.com/counter/counter.js" async></script>


  @yield('script')
</body>

</html>