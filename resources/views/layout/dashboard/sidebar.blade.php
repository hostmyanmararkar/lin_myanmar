<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="/" class="brand-link">
    {{-- <img src="{{asset('imgs/navLogo2.png')}}" alt="AdminLTE Logo" class="brand-image"> --}}
    <img src="{{asset('imgs/lmp-logo.png')}}" alt="AdminLTE Logo" class="brand-image">
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="{{'/storage/'.Auth::user()->img}}" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">{{Auth::user()->name}}</a>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <router-link to="/" class="nav-link">
            <i class="nav-icon fas fa-tachometer-alt"></i> Dashboard
          </router-link>
        </li>
        <li class="nav-item">
          <router-link to="/pages" class="nav-link">
            <i class="nav-icon fas fa-file-alt"></i> Pages
          </router-link>
        </li>
        <li class="nav-item">
          <router-link to="/news" class="nav-link">
            <i class="nav-icon fas fa-newspaper"></i> News
          </router-link>
        </li>
        <li class="nav-item">
          <router-link to="/categories" class="nav-link">
            <i class="nav-icon fas fa-list-ol"></i> News Categories
          </router-link>
        </li>
        <li class="nav-item">
          <router-link to="/properties/today" class="nav-link">
            <i class="nav-icon fas fa-home"></i> Today Properties
          </router-link>
        </li>
        <li class="nav-item">
          <router-link to="/slides" class="nav-link">
            <i class="nav-icon fab fa-youtube"></i> Slides
          </router-link>
        </li>
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>