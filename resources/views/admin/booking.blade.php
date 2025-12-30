<!DOCTYPE html>
<html>
<head>
  <title>Data Booking</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <script src="{{ asset('js/admin.js') }}" defer></script>
</head>
<body>

<div class="admin-wrapper">
@include('partials.admin-sidebar', ['active' => 'booking'])

  <main class="main-content">
    <h1>Data Booking</h1>

    <table class="table">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Mobil</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>

      @foreach($bookings as $b)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $b->nama }}</td>
        <td>{{ $b->mobil->nama }}</td>
        <td>{{ $b->tanggal }}</td>
        <td>
          <span class="status {{ $b->status == 'menunggu' ? 'pending' : ($b->status == 'aktif' ? 'approved' : 'rejected') }}">
            {{ $b->status }}
          </span>
        </td>
        <td>
          @if($b->status == 'menunggu')
          <form action="{{ route('admin.booking.approve', $b->id) }}" method="POST" style="display:inline">
            @csrf
            <button class="btn acc">ACC</button>
          </form>

          <form action="{{ route('admin.booking.reject', $b->id) }}" method="POST" style="display:inline">
            @csrf
            <button class="btn reject">Tolak</button>
          </form>
          @else
          <form action="{{ route('admin.booking.destroy', $b->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
            @csrf
            @method('DELETE')
            <button class="btn delete">Hapus</button>
          </form>
          @endif
        </td>
      </tr>
      @endforeach
    </table>


  </main>
</div>

</body>
</html>
