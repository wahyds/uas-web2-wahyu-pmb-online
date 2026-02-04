<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bimbingan;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Yajra\DataTables\Facades\DataTables;

class BimbinganController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Bimbingan::with(['mahasiswa','dosen'])->select('bimbingans.*');
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('mahasiswa', fn($row)=>$row->mahasiswa)
                ->addColumn('dosen', fn($row)=>$row->dosen->nama_dosen)
                ->addColumn('progress', fn($row)=>$row->progress)
                ->addColumn('aksi', function($row){
                    return '
                        <button class="btn btn-sm btn-primary" onclick="editBimbingan('.$row->id.')">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="hapusBimbingan('.$row->id.')">Hapus</button>
                    ';
                })
                ->rawColumns(['aksi'])
                ->make(true);
        }

        $mahasiswas = Mahasiswa::all();
        $dosens = Dosen::all();
        return view('bimbingan.index', compact('mahasiswas','dosens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id'=>'required|exists:mahasiswas,id',
            'dosen_id'=>'required|exists:dosens,id',
            'status'=>'required|string',
            'progress'=>'nullable|integer|min:0|max:100'
        ]);

        if (!isset($validated['progress'])) $validated['progress']=0;

        $b = Bimbingan::create($validated);
        return response()->json(['success'=>true, 'bimbingan'=>$b]);
    }

    public function show($id)
    {
        $b = Bimbingan::findOrFail($id);
        return response()->json($b);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'mahasiswa_id'=>'required|exists:mahasiswas,id',
            'dosen_id'=>'required|exists:dosens,id',
            'status'=>'required|string',
            'progress'=>'required|integer|min:0|max:100'
        ]);

        $b = Bimbingan::findOrFail($id);
        $b->update($validated);

        return response()->json(['success'=>true, 'bimbingan'=>$b]);
    }

    public function destroy($id)
    {
        $b = Bimbingan::findOrFail($id);
        $b->delete();
        return response()->json(['success'=>true]);
    }
}
