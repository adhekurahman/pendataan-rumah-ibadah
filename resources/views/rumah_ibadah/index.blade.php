<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Rumah Ibadah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Pendataan Rumah Ibadah</h4>
        <div class="d-flex align-items-center gap-2">
            <span class="small text-muted">User: {{ Auth::user()->nama }}</span>
            <a href="{{ route('rumah-ibadah.create') }}" class="btn btn-primary btn-sm">+ Tambah Data</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>

    @if(session('sukses'))
        <div class="alert alert-success py-2">{{ session('sukses') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Rumah Ibadah</th>
                        <th>Jenis</th>
                        <th>Kota / Provinsi</th>
                        <th>Alamat</th>
                        <th>Kapasitas</th>
                        <th>Pengurus</th>
                        <th>No Telp Pengurus</th>
                        <th>Status</th>
                        <th>Input Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->nama_rumah_ibadah }}</td>
                        <td>{{ $row->jenis_ibadah }}</td>
                        <td>{{ $row->kota }}, {{ $row->provinsi }}</td>
                        <td>{{ $row->alamat }}</td>
                        <td>{{ $row->kapasitas }}</td>
                        <td>{{ $row->pengurus->nama ?? '-' }}</td>
                        <td>{{ $row->pengurus->no_telp ?? '-' }}</td>
                        <td>{{ $row->status }}</td>
                        <td>{{ $row->pembuat->nama ?? '-' }}</td>
                        <td>
                            <a href="{{ route('rumah-ibadah.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('rumah-ibadah.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="11" class="text-center">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
