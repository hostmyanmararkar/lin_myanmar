<style type="text/css">
  .userDoropDown:hover {
    background: #000;
  }

  nav,
  div,
  select,
  option,
  button,
  span {
    font-family: "Masterpiece Uni Sans", Padauk, Padauk, Myanmar3, Yunghkio, Parabaik !important;
  }
</style>

<div class="top-bar">
  <div class="container">
    <div class="row">
      <div class="col-md"><i class="fas fa-envelope"></i> <a href="mailto:lmp99374@gmail.com">lmp99374@gmail.com</a>
      </div>
      <div class="col md text-center"><i class="fas fa-mobile-alt"></i> <a href="tel:095063983">095063983</a></div>
      <div class="col md text-center"><i class="fab fa-viber"></i> <a href="viber://chat?number=095063983">095063983</a></div>
      <div class="col-md text-right top-fb"><a rel="nofollow" href="https://www.facebook.com/lin.myanmarproperty.12" target="_blank"><i
            class="fab fa-facebook"></i></a></div>
    </div>
  </div>
</div>

<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand text-danger" href="{{url('/myanmar')}}" style="font-family: Berlin Sans FB; font-size: 20px;"><img width="230"
        src="{{asset('imgs/navLogo2.png')}}"></a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
      aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{url('/')}}">EN</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-danger" href="{{url('/myanmar')}}">ျမန္မာ</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{url('/myanmar')}}">ပင္မစာမ်က္နွာ</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{url('/myanmar/user/sell/page')}}">ေရာင္းရန္</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{url('/myanmar/user/rent/page')}}">ငွားရန္</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{url('myanmar/user/agent/page')}}">​အက်ဳိး​ေဆာင္​မ်ား</a>
        </li>
        @if(session('username'))
        <li class="nav-item">
          <a class="nav-link" href="{{url('myanmar/user/upload/post')}}">ေၾကာ္ျငာတင္ရန္</a>
        </li>
        @endif
        @if(session('username'))
        <li class="nav-item">
          <a class="nav-link" href="{{url('myanmar/user/buy/credit/page')}}">ခရက္ဒစ္ပိြဳင့္ဝယ္ရန္</a>
        </li>
        @endif
        <li class="nav-item">
          <a class="nav-link" href="{{url('myanmar/user/show/howtouse')}}">အသံုးျပဳနည္း</a>
        </li>
        @if(session('username') === 'Admin_1' || session('username') === 'Admin_2' || session('username') === 'Admin_3')
        <li class="nav-item">
          <a class="nav-link" href="{{url('/user/admin/dashboard/page')}}"
            style="font-family: Baskerville Old Face; font-weight: bold; font-size: 18px; color: #000;">All Users</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{url('/user/admin/allPost/page')}}"
            style="font-family: Baskerville Old Face; font-weight: bold; font-size: 18px; color: #000;">All Posts</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{url('/user/buy/credit/request/page')}}"
            style="font-family: Baskerville Old Face; font-weight: bold; font-size: 18px; color: #000;">Requests
            <span>{{count($requests)}}</span></a>
        </li>
        @endif

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false" style="font-weight: bold;">
            @if(session('username'))
            <i class="fas fa-user"></i>&nbsp;{{session('username')}}
            @endif
            @if(!session('username'))
            <i class="fas fa-user"></i>&nbsp;<span>Account ဖြင့္ရန္</span>
            @endif
          </a>
          <div class="dropdown-menu bg-dark drop1" aria-labelledby="navbarDropdown">
            @if(session('username'))
            <a class="dropdown-item text-white userDoropDown" href="{{url('myanmar/user/show/myAccount/page', session('username'))}}">မိမိ Account</a>
            <a class="dropdown-item text-white userDoropDown" href="{{url('myanmar/user/logout')}}">Logout လုပ္ရန္</a>
            @else
            <a class="dropdown-item text-white userDoropDown" href="{{url('myanmar/user/register')}}">Register
              လုပ္ရန္</a>
            <a class="dropdown-item text-white userDoropDown" href="{{url('myanmar/user/login')}}">Login လုပ္ရန္</a>
            @endif
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>