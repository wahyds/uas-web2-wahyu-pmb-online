<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
    Dashboard
</a>

<a href="{{ route('mahasiswa.index') }}" class="btn btn-info">
    Daftar Mahasiswa
</a>

</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Mahasiswa</h5>
        </div>
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/mahasiswa/{{ $mahasiswa->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>NIM</label>
                    <input type="text" name="nim" class="form-control" value="{{ $mahasiswa->nim }}">
                </div>

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $mahasiswa->nama }}">
                </div>

                <div class="mb-3">
                    <label>Angkatan</label>
                    <input type="number" name="angkatan" class="form-control" value="{{ $mahasiswa->angkatan }}">
                </div>

                <div class="mb-3">
                    <label>Program Studi</label>
                    <select name="prodi_id" class="form-control">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}" {{ $mahasiswa->prodi_id==$prodi->id?'selected':'' }}>{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Dosen Pembimbing</label>
                    <select name="dosen_id" class="form-control">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosens as $dosen)
                            <option value="{{ $dosen->id }}" {{ $mahasiswa->dosen_id==$dosen->id?'selected':'' }}>{{ $dosen->nama_dosen }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Foto</label>
                    @if($mahasiswa->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$mahasiswa->foto) }}" width="100" alt="Foto">
                        </div>
                    @endif
                    <input type="file" name="foto" class="form-control">
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="/mahasiswa" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
</body>
</html>
