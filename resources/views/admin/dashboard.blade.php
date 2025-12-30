<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-wrapper">

  @include('partials.admin-sidebar', ['active' => 'dashboard'])

  <main class="main-content">
    <h1>Dashboard</h1>

    <div class="cards">
      <div class="card">
        <h3>{{ $totalMobil }}</h3>
        <p>Total Mobil</p>
      </div>
      <div class="card">
        <h3>{{ $bookingMasuk }}</h3>
        <p>Booking Masuk</p>
      </div>
      <div class="card">
        <h3>{{ $bookingAktif }}</h3>
        <p>Booking Aktif</p>
      </div>
      <div class="card">
        <h3>{{ $totalUser }}</h3>
        <p>User</p>
      </div>
    </div>
  </main>

</div>

</body>
</html>
