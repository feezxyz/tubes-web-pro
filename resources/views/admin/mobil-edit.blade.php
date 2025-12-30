<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Mobil</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <!-- Bootstrap 5 CSS for Admin Form -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="admin-wrapper">

  {{-- SIDEBAR --}}
  @include('partials.admin-sidebar', ['active' => 'mobil'])

  {{-- MAIN --}}
  <main class="main-content bg-light">
    <div class="container-fluid p-4">
        <h1 class="mb-4 text-dark fw-bold">Edit Data Mobil</h1>

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-warning text-dark p-3 rounded-top-4">
                <h5 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Form Edit Mobil</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.mobil.update', $mobil->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Mobil</label>
                            <input type="text" name="nama" value="{{ $mobil->nama }}" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->name }}" {{ $mobil->kategori == $category->name ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Harga Sewa</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga" value="{{ $mobil->harga }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="tersedia" {{ $mobil->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="disewa" {{ $mobil->status == 'disewa' ? 'selected' : '' }}>Disewa</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Gambar Saat Ini</label>
                            <div class="mb-2">
                                @if($mobil->gambar)
                                    <img src="{{ asset($mobil->gambar) }}" alt="Gambar Mobil" class="img-thumbnail rounded shadow-sm" style="max-height: 150px">
                                @else
                                    <span class="text-muted fst-italic">Belum ada gambar</span>
                                @endif
                            </div>
                            <label class="form-label">Ganti Gambar (Opsional)</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4 justify-content-end">
                        <a href="{{ route('admin.mobil.index') }}" class="btn btn-secondary px-4 rounded-pill">
                            <i class="fas fa-arrow-left me-1"></i> Batal
                        </a>
                        <button class="btn btn-primary px-4 rounded-pill">
                            <i class="fas fa-save me-1"></i> Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
  </main>
</div>

<!-- Bootstrap & FontAwesome -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</body>
</html>
