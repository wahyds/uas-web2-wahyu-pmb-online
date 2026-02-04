<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Mahasiswa::with(['prodi','dosen'])->select('mahasiswas.*');

            return DataTables::of($data)
                ->addColumn('prodi', fn($row) => $row->prodi->nama_prodi ?? '-')
                ->addColumn('dosen', fn($row) => $row->dosen->nama_dosen ?? '-')
                ->addColumn('foto', function($row){
                    if($row->foto && Storage::disk('public')->exists($row->foto)){
                        return '<img src="'.asset('storage/'.$row->foto).'" width="50">';
                    }
                    return '-';
                })
                ->addColumn('aksi', fn($row) => '
                    <button onclick="editData('.$row->id.')" class="btn btn-warning btn-sm">Edit</button>
                    <button onclick="hapusData('.$row->id.')" class="btn btn-danger btn-sm">Hapus</button>
                ')
                ->rawColumns(['foto','aksi'])
                ->make(true);
        }

        $prodis = Prodi::all();
        $dosens = Dosen::all();

        return view('mahasiswa.index', compact('prodis','dosens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'=>'required|unique:mahasiswas,nim',
            'nama'=>'required',
            'angkatan'=>'required|digits:4',
            'prodi_id'=>'required',
            'dosen_id'=>'required',
            'foto'=>'nullable|image|max:2048'
        ]);

        $data = $request->all();
        if($request->hasFile('foto')){
            $data['foto'] = $request->file('foto')->store('mahasiswa','public');
        }

        Mahasiswa::create($data);
        return response()->json(['success'=>true]);
    }

    public function show($id)
    {
        return Mahasiswa::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nim'=>'required|unique:mahasiswas,nim,'.$id,
            'nama'=>'required',
            'angkatan'=>'required|digits:4',
            'prodi_id'=>'required',
            'dosen_id'=>'required',
            'foto'=>'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if($request->hasFile('foto')){
            if($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)){
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('mahasiswa','public');
        }

        $mahasiswa->update($data);
        return response()->json(['success'=>true]);
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        if($mahasiswa->foto && Storage::disk('public')->exists($mahasiswa->foto)){
            Storage::disk('public')->delete($mahasiswa->foto);
        }
        $mahasiswa->delete();
        return response()->json(['success'=>true]);
    }
}
