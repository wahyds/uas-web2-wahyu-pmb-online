<?php

namespace App\Http\Controllers;

use App\Events\MahasiswaCreated;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MhsController extends Controller
{
    public function create()
    {
        return view('mhs_create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mhs,nim',
            'prodi' => 'required',
            'gender' => 'required',
            'angkatan' => 'required|numeric',
        ]);

        $mahasiswa = Mahasiswa::create($data);

        // Trigger realtime event
        event(new MahasiswaCreated($mahasiswa));

        return redirect('/dashboard')->with('success','Mahasiswa berhasil ditambahkan!');
    }
}
