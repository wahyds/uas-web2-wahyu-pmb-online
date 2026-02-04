@extends('layouts.app')

@section('content')
<div class="container">

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">
        ← Kembali ke Dashboard
    </a>

    <div class="card">
        <div class="card-header">Tambah Mahasiswa</div>

        <div class="card-body">
            <form action="/mahasiswa" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>NIM</label>
                    <input type="text" name="nim" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Angkatan</label>
                    <input type="text" name="angkatan" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Prodi</label>
                    <select name="prodi_id" class="form-control">
                        @foreach($prodis as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Dosen</label>
                    <select name="dosen_id" class="form-control">
                        @foreach($dosens as $dsn)
                            <option value="{{ $dsn->id }}">{{ $dsn->nama_dosen }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control">
                </div>

                <button class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection
