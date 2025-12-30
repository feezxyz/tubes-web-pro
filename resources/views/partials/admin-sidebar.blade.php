  <aside class="sidebar">
    <h2>Admin</h2>
    <ul>
      <li class="{{ $active == 'dashboard' ? 'active' : '' }}">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
      </li>
      <li class="{{ $active == 'mobil' ? 'active' : '' }}">
        <a href="{{ route('admin.mobil.index') }}">Data Mobil</a>
      </li>
      <li class="{{ $active == 'booking' ? 'active' : '' }}">
        <a href="{{ route('admin.booking.index') }}">Booking</a>
      </li>
      <li class="{{ $active == 'user' ? 'active' : '' }}">
        <a href="{{ route('admin.user') }}">User</a>
      </li>
      <li>
        <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">Logout</a>
      </li>
    </ul>
    <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
  </aside>
