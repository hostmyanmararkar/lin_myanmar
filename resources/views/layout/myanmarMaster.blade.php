<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="@yield('description')">
	<meta name="keywords" content="@yield('keywords')">
	<meta name="google-site-verification" content="@yield('google')" />
	<title>@yield('title')</title>
	<link rel="stylesheet" type="text/css" href="{{asset('css/bootstrap.min.css')}}">
	<link rel="stylesheet" type="text/css" href="{{asset('web-fonts-with-css/css/fontawesome-all.min.css')}}">
	<link rel="shortcut icon" href="{{asset('imgs/LMH Logo.png')}}">

	<link href='http://mywebfont.appspot.com/css?font=yunghkio' rel='stylesheet' type='text/css'>
	<link href='http://mywebfont.appspot.com/css?font=myanmar3' rel='stylesheet' type='text/css'>
	<link href='http://mywebfont.appspot.com/css?font=padauk' rel='stylesheet' type='text/css'>
	<link href='http://mywebfont.appspot.com/css?font=parabaik' rel='stylesheet' type='text/css'>
	<link href='http://mywebfont.appspot.com/css?font=zawgyi' rel='stylesheet' type='text/css'>

	<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
	<script>
		(adsbygoogle = window.adsbygoogle || []).push({
        google_ad_client: "ca-pub-1002627943539469",
        enable_page_level_ads: true
      });
	</script>

	<style type="text/css">
		html,
		body {
			overflow-x: hidden;
			font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
		}

		.btnMessenger {
			width: 50px;
			height: 50px;
			border-radius: 30%;
			background-color: #f1f1f1;
			position: fixed;
			bottom: 1%;
			right: 0.5%;
			box-shadow: 0 5px 15px -5px #00000070;
			color: #3498db;
		}

		.btnMessenger i {
			line-height: 40px;
			font-size: 28px;
			transition: 0.3s linear;
		}

		.btnMessenger:hover i {
			font-size: 30px;
			color: #fff;
		}

		.btnMessenger:hover {
			background-color: #0078FF;
		}
	</style>
</head>

<body>

	@include('layout/myanmarNav')

	@yield('content')

	<a class="btn btnMessenger" href="https://www.messenger.com/t/lin.myanmarproperty.12">
		<i class="fab fa-facebook-messenger"></i>
	</a>

	@include('layout/footer')

	<script type="text/javascript" src="{{asset('js/jquery-3.3.1.min.js')}}"></script>
	<script type="text/javascript" src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
	@yield('script')
</body>

</html>