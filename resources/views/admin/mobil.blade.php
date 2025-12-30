<!DOCTYPE html>
<html>
<head>
  <title>Data Mobil</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-wrapper">
  @include('partials.admin-sidebar', ['active' => 'mobil'])

  <main class="main-content">
    <h1>Data Mobil</h1>

    <table class="table">
      <tr>
        <th>No</th>
        <th>Nama Mobil</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>

      @foreach ($mobils as $mobil)
      <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $mobil->nama }}</td>
        <td>{{ $mobil->status ?? 'Tersedia' }}</td>
        <td>
          <a class="btn edit" href="/admin/mobil/{{ $mobil->id }}/edit">Edit</a>

          <form action="/admin/mobil/{{ $mobil->id }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn delete">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach
    </table>

    <div class="table-footer">
      <a href="/admin/mobil/create" class="btn add">
        Tambah Mobil
      </a>
    </div>


  </main>
</div>

</body>
</html>
