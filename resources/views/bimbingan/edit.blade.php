@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">✏️ Edit Bimbingan</h1>

    <form action="{{ route('bimbingan.update', $bimbingan->id) }}" method="POST" class="bg-white shadow rounded px-8 pt-6 pb-8 mb-4">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="mahasiswa_id">Mahasiswa</label>
            <select name="mahasiswa_id" id="mahasiswa_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="">Pilih Mahasiswa</option>
                @foreach(App\Models\User::where('role','mahasiswa')->get() as $mhs)
                    <option value="{{ $mhs->id }}" {{ $bimbingan->mahasiswa_id == $mhs->id ? 'selected' : '' }}>
                        {{ $mhs->name }}
                    </option>
                @endforeach
            </select>
            @error('mahasiswa_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="judul">Judul</label>
            <input type="text" name="judul" id="judul" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('judul', $bimbingan->judul) }}">
            @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2" for="deskripsi">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('deskripsi', $bimbingan->deskripsi) }}</textarea>
            @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-between">
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Update</button>
            <a href="{{ route('bimbingan.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-600 hover:text-blue-800">Kembali</a>
        </div>
    </form>
</div>
@endsection
