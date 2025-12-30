<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Booking Mobil</title>
  <link rel="stylesheet" href="{{ asset('css/form.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="form-container">
  <h2>Form Booking Mobil</h2>

  <form method="POST" action="{{ route('booking.store') }}">
    @csrf

    <div class="form-group">
        <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ old('nama', Auth::user()->role == 'admin' ? '' : Auth::user()->name) }}" required>
        @error('nama') <span class="error-message" style="color:red">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <input type="tel" name="no_hp" placeholder="No HP" value="{{ old('no_hp') }}" required>
        @error('no_hp') <span class="error-message" style="color:red">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <select name="mobil_id" required>
            <option value="">Pilih Mobil / Paket</option>
            
            <optgroup label="Daftar Mobil">
                @foreach($mobils as $mobil)
                    @if($mobil->kategori != 'Paket')
                    <option value="{{ $mobil->id }}" {{ old('mobil_id') == $mobil->id ? 'selected' : '' }}>
                        {{ $mobil->nama }} - Rp {{ number_format($mobil->harga) }}/hari
                    </option>
                    @endif
                @endforeach
            </optgroup>

            <optgroup label="Paket Spesial">
                @foreach($mobils as $mobil)
                    @if($mobil->kategori == 'Paket')
                    <option value="{{ $mobil->id }}" {{ old('mobil_id') == $mobil->id ? 'selected' : '' }}>
                        {{ $mobil->nama }} - Rp {{ number_format($mobil->harga) }}
                    </option>
                    @endif
                @endforeach
            </optgroup>
        </select>
        @error('mobil_id') <span class="error-message" style="color:red">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label style="color:#222831; display:block; text-align:left; margin-bottom:5px">Tanggal Mulai</label>
        <input type="date" name="tanggal" value="{{ old('tanggal') }}" required>
        @error('tanggal') <span class="error-message" style="color:red">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label style="color:#222831; display:block; text-align:left; margin-bottom:5px">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required>
        @error('tanggal_selesai') <span class="error-message" style="color:red">{{ $message }}</span> @enderror
    </div>

    <button type="submit">Booking Sekarang</button>
    <div style="text-align: center; margin-top: 15px;">
        <a href="{{ route('home') }}" style="color: #222831; text-decoration: none; font-size: 0.9em;">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
  </form>
</div>

</body>
</html>
