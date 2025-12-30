<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Riwayat Booking / Keranjang</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
      body { background-color: #f4f4f4; }
      .cart-container { max-width: 900px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
      .status-badge { padding: 5px 10px; border-radius: 20px; color: white; font-size: 0.8rem; }
      .bg-warning { background-color: #ffc107!important; }
      .bg-success { background-color: #198754!important; }
      .bg-danger { background-color: #dc3545!important; }
      .back-link { text-decoration: none; color: #222; font-weight: bold; }
  </style>
</head>
<body>

<div class="container">
    <div class="cart-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fa fa-shopping-cart text-warning me-2"></i> Keranjang / Status Booking</h2>
            <a href="{{ route('home') }}" class="back-link"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>

        @if($bookings->isEmpty())
            <div class="text-center py-5">
                <i class="fa fa-folder-open fa-3x text-muted mb-3"></i>
                <p class="text-muted">Belum ada riwayat booking.</p>
                <a href="{{ route('booking') }}" class="btn btn-warning text-white">Booking Sekarang</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Mobil/Paket</th>
                            <th>Tanggal Sewa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $key => $b)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <strong>{{ $b->mobil ? $b->mobil->nama : 'Mobil Dihapus' }}</strong><br>
                                <small class="text-muted">Rp {{ $b->mobil ? number_format($b->mobil->harga) : '-' }}</small>
                            </td>
                            <td>
                                {{ $b->tanggal }} <span class="text-muted">s/d</span> {{ $b->tanggal_selesai }}
                            </td>
                            <td>
                                @if($b->status == 'menunggu')
                                    <span class="status-badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                @elseif($b->status == 'aktif')
                                    <span class="status-badge bg-success">Disetujui</span>
                                @elseif($b->status == 'selesai')
                                    <span class="status-badge bg-secondary">Selesai</span>
                                @elseif($b->status == 'ditolak')
                                    <span class="status-badge bg-danger">Ditolak</span>
                                @else
                                    <span class="status-badge bg-dark">{{ $b->status }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

</body>
</html>
