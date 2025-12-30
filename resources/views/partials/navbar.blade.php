    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="/">
            <span>BarokahRent</span>
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent">
            <span></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto">
              <li class="nav-item active"><a class="nav-link" href="#home">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="#hm">Harga Mobil</a></li>
              <li class="nav-item"><a class="nav-link" href="#pr">Profil</a></li>
              <li class="nav-item"><a class="nav-link" href="#ula">Ulasan</a></li>
            </ul>

            <!-- CART (Only for users) -->
            @auth
            <div class="user_option">
              <a href="{{ route('booking.history') }}" class="user_link" style="margin-right: 15px; color:white;">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
              </a>
            </div>
            @endauth

            <!-- PROFILE -->
            <div class="dropdown">
              <a href="#" class="text-white dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fa fa-user"></i>
                @auth
                <span class="ms-1">{{ Auth::user()->name }}</span>
                @endauth
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                @guest
                <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                <li><a class="dropdown-item" href="{{ route('register') }}">Registrasi</a></li>
                @endguest
                @auth
                @if(Auth::user()->role === 'admin')
                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                @endif
                <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                  @csrf
                </form>
                @endauth
              </ul>
            </div>

          </div>
        </nav>
      </div>
    </header>
