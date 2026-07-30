<nav class="navbar navbar-expand-lg main-navbar sticky">
  <div class="form-inline mr-auto">
    <ul class="navbar-nav mr-3">
      <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn">
          <i data-feather="align-justify"></i></a></li>
      <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
          <i data-feather="maximize"></i>
        </a></li>
      <li>
        <h2 class="mt-1" style="color:#ed1b24;">𝔾𝕊𝔹.𝕊𝔼𝕍𝔸.𝕊𝔸𝕄𝕀𝕋𝕀</h2>
      </li>
    </ul>
  </div>

  <ul class="navbar-nav navbar-right d-flex justify-content-end align-items-center w-100">

    <!-- Notification Dropdown -->
  

    <!-- User Dropdown -->
    <li class="dropdown mx-2">
      <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user text-center">
        <img alt="image" src="{{ asset('slider/icon.png') }}" class="user-img-radious-style">
      </a>
      <div class="dropdown-menu dropdown-menu-right pullDown text-center">
        <div class="dropdown-divider"></div>
		    <a href="{{route('change_password')}}" class="dropdown-item has-icon text-danger">
          <i class="fas fa-sign-out-alt"></i> Change Password
        </a>
        <a href="{{route('logout')}}" class="dropdown-item has-icon text-danger">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </div>
    </li>

  </ul>
</nav>

<style>
  @media (max-width: 768px) {
    .navbar-nav.navbar-right {
      justify-content: flex-end !important;
      width: 100%;
    }

    .nav-link-user img {
      margin-left: auto;
    }
  }
</style>
