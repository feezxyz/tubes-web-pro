<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - BarokahRent</title>
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="form-container">
    <h2>Registrasi</h2>

    <form method="POST" action="{{ route('register.process') }}">
        @csrf

        <div class="form-group">
            <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
            @error('nama')
                <span class="error-message" style="color: red; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            @error('email')
                <span class="error-message" style="color: red; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password (Min. 5 karakter)" required>
            @error('password')
                <span class="error-message" style="color: red; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
             <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
        </div>

        <button type="submit">Daftar</button>
        <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        <div style="text-align: center; margin-top: 15px;">
            <a href="{{ route('home') }}" style="color: #222831; text-decoration: none; font-size: 0.9em;">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </form>
    </form>
</div>

</body>
</html>
