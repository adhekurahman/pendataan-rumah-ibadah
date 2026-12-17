<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Rumah Ibadah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4 mb-5" style="max-width: 600px;">
    <div class="card">
        <div class="card-header">Edit Rumah Ibadah</div>
        <div class="card-body">
            <form action="{{ route('rumah-ibadah.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-2">
                    <label>Jenis Ibadah</label>
                    <select name="jenis_ibadah" class="form-select" required>
                        @foreach(['Masjid', 'Gereja', 'Pura', 'Vihara', 'Klenteng'] as $j)
                            <option value="{{ $j }}" {{ $item->jenis_ibadah == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label>Nama Rumah Ibadah</label>
                    <input type="text" name="nama_rumah_ibadah" value="{{ $item->nama_rumah_ibadah }}" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi" value="{{ $item->provinsi }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Kota</label>
                        <input type="text" name="kota" value="{{ $item->kota }}" class="form-control" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control" required>{{ $item->alamat }}</textarea>
                </div>
                <div class="mb-2">
                    <label>Kapasitas</label>
                    <input type="number" name="kapasitas" value="{{ $item->kapasitas }}" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Pengurus</label>
                    <select name="pengurus_id" class="form-select" required>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" {{ $item->pengurus_id == $u->id ? 'selected' : '' }}>
                                {{ $u->nama }} ({{ $u->no_telp }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select" required>
                        @foreach(['Aktif', 'Renovasi', 'Tidak Aktif'] as $s)
                            <option value="{{ $s }}" {{ $item->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('rumah-ibadah.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
