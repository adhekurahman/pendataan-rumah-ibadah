<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Rumah Ibadah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4 mb-5" style="max-width: 600px;">
    <div class="card">
        <div class="card-header">Tambah Rumah Ibadah</div>
        <div class="card-body">
            <form action="{{ route('rumah-ibadah.store') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label>Jenis Ibadah</label>
                    <select name="jenis_ibadah" class="form-select" required>
                        <option value="Masjid">Masjid</option>
                        <option value="Gereja">Gereja</option>
                        <option value="Pura">Pura</option>
                        <option value="Vihara">Vihara</option>
                        <option value="Klenteng">Klenteng</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label>Nama Rumah Ibadah</label>
                    <input type="text" name="nama_rumah_ibadah" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Kota</label>
                        <input type="text" name="kota" class="form-control" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control" required></textarea>
                </div>
                <div class="mb-2">
                    <label>Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Pengurus</label>
                    <select name="pengurus_id" class="form-select" required>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->nama }} ({{ $u->no_telp }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Renovasi">Renovasi</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                    </select>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('rumah-ibadah.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
