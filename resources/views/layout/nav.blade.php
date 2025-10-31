<div class="top-bar">
  <div class="container">
    <div class="row">
      <div class="col-md"><i class="fas fa-envelope"></i> <a href="mailto:lmp99374@gmail.com">lmp99374@gmail.com</a>
      </div>
      <div class="col md text-center"><i class="fas fa-mobile-alt"></i> <a href="tel:095063983">095063983</a></div>
      <div class="col md text-center"><i class="fab fa-viber"></i> <a href="viber://chat?number=095063983">095063983</a></div>
      <div class="col-md text-right top-fb"><a rel="nofollow" href="https://www.facebook.com/lin.myanmarproperty.12" target="_blank"><i
            class="fab fa-facebook"></i></a> <a href="https://www.messenger.com/t/lin.myanmarproperty.12" rel="nofollow" target="_blank"><i
            class="fab fa-facebook-messenger"></i></a></div>
    </div>
  </div>
</div>

<div class="logo-image">
  <div class="container">
    <a class="navbar-brand lmm-red" href="{{url('/')}}"><img src="{{asset('imgs/lin-logo.png')}}">
    </a>
  </div>
</div>

<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
  <div class="container-fluid">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
      aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mg-auto">
        <li class="nav-item">
          @php
          $url_wo_domain = request()->path();
          $cur_locale = Request::segment(1);
          @endphp
          @if ($cur_locale == 'en')
          <a class="nav-link zawgyi" href="/{{str_replace_first($cur_locale, "my", $url_wo_domain)}}"><img src="{{asset('imgs/mm.png')}}" alt="">
            မြန်မာ</a>
          @else
          <a class="nav-link" href="/{{str_replace_first($cur_locale, "en", $url_wo_domain)}}"><img src="{{asset('imgs/en.png')}}" alt=""> EN</a>
          @endif
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}">
            <?php echo __('Home'); ?>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/sell/page">
            <?php echo __('Sales') ?>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/rent/page">
            <?php echo __('Rents') ?>
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="dropdown05" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?php echo __('House') ?>
          </a>
          <div class="dropdown-menu" aria-labelledby="dropdown01">
            <a class="dropdown-item" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/homr/page">
              <?php echo __('House On Main Road') ?>
            </a>
            <a class="dropdown-item" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/fo/page">
              <?php echo __('For Office') ?>
            </a>
            <a class="dropdown-item" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/fr/page">
              <?php echo __('For Restaurant') ?>
            </a>

          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="dropdown06" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?php echo __('Land') ?>
          </a>
          <div class="dropdown-menu" aria-labelledby="dropdown01">
            <a class="dropdown-item" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/lomr/page">
              <?php echo __('Land On Main Road') ?>
            </a>
            <a class="dropdown-item" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/fol/page">
              <?php echo __('For Office') ?>
            </a>
            <a class="dropdown-item" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/fbl/page">
              <?php echo __('For BOT') ?>
            </a>
            <a class="dropdown-item" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/frl/page">
              <?php echo __('For Restaurant') ?>
            </a>

          </div>
        </li>
        @if(Auth::check())
        <li class="nav-item">
          <a class="nav-link" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/agent/page">
            <?php echo __('Agents') ?>
          </a>
        </li>
        @endif
        @if(Auth::check())
        <li class="nav-item">
          <a class="nav-link" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/upload/post">
            <?php echo __('Upload Post') ?>
          </a>
        </li>
        @endif
        @if(Auth::check())
        <li class="nav-item">
          <a class="nav-link" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/buy/credit/page">
            <?php echo __('Buy Credit Points') ?>
          </a>
        </li>
        @endif

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <?php echo __('News') ?>
          </a>
          <div class="dropdown-menu" aria-labelledby="dropdown01">
            @foreach ($categories as $category)
            <a class="dropdown-item"
              href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/news/category/{{$category->id}}">
              <?php echo __($category->category_name) ?>
            </a>
            @endforeach
          </div>
        </li>

        @if (Auth::check())
        @if(Auth::user()->is_admin == 1)
        <li class="nav-item">
          <a class="nav-link" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/admin/dashboard/page">
            <?php echo __('All Users') ?>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/admin/allPost/page">
            <?php echo __('All Posts') ?>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link"
            href="/{{in_array(Request::segment(1),['en', 'my']) ? Request::segment(1) : 'en'}}/user/buy/credit/request/page">Requests
            <span></span></a>
        </li>
        @endif
        @endif

        <li class="nav-item dropdown">
          <div class="dropdown-menu bg-dark drop1" aria-labelledby="navbarDropdown">
            @guest
        <li class="nav-item dropdown">
          <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false" v-pre>
            {{ __("Account") }} <span class="caret"></span>
          </a>

          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
            <a class="nav-link dropdown-item" href="{{ route('login', App()->getLocale() )}}"><i class="fas fa-sign-in-alt"></i> {{ __('Login') }}</a>
            <a class="nav-link dropdown-item" href="{{ route('register', App()->getLocale() )}}"><i class="fas fa-user-plus"></i> {{ __('Register')
              }}</a>
          </div>
        </li>
        @else
        <li class="nav-item dropdown">
          <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true"
            aria-expanded="false" v-pre>
            {{ Auth::user()->name }} <span class="caret"></span>
          </a>

          <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
            @if (Auth::user()->is_admin > 0)
            <a class="dropdown-item" href="{{ route('dash', App()->getLocale() )}}"><i class="fas fa-tachometer-alt"></i> {{ __('Dashboard') }}</a>
            @endif
            <a class="dropdown-item" href="/{{"$locale/user/agent/detail/page/" . Auth::user()->id}}">
              <i class="fas fa-user-circle"></i> {{ __('Profile') }}
            </a>
            <a class="dropdown-item" href="{{ route('logout', App()->getLocale() )}}" onclick="event.preventDefault();
                          document.getElementById('logout-form').submit();">
              <i class="fas fa-sign-out-alt"></i> {{ __('Logout') }}
            </a>

            <form id="logout-form" action="{{ route('logout', App()->getLocale()) }}" method="POST" style="display: none;">
              @csrf
            </form>
          </div>
        </li>
        @endguest
    </div>
    </li>
    </ul>
  </div>
  </div>
</nav>