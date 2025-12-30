<!DOCTYPE html>
<html>
<head>
  <title>Data User</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-wrapper">
  @include('partials.admin-sidebar', ['active' => 'user'])

  <main class="main-content">
    <h1>Data User</h1>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <table class="table">
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
      </tr>
      @forelse($users as $index => $user)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>
            <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                @csrf
                @method('DELETE')
                <button class="btn delete" type="submit">Hapus</button>
            </form>
        </td>
      </tr>
      @empty
      <tr>
          <td colspan="4" style="text-align:center">Tidak ada registered user.</td>
      </tr>
      @endforelse
    </table>
  </main>
</div>

</body>
</html>
