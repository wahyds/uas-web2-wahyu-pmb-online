<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class DashboardController extends Controller
{
    public function index()
    {
        // Hanya untuk admin, menampilkan dashboard
        return view('dashboard.admin');
    }

    public function data()
    {
        // Total Mahasiswa
        $totalMahasiswa = Mahasiswa::count();

        // Mahasiswa per Prodi
        $chartProdi = Mahasiswa::with('prodi')
            ->get()
            ->groupBy(fn($m) => $m->prodi->nama_prodi ?? 'Unknown')
            ->map(fn($items) => count($items));

        // Mahasiswa per Angkatan
        $chartAngkatan = Mahasiswa::all()
            ->groupBy('angkatan')
            ->map(fn($items) => count($items));

        return response()->json([
            'totalMahasiswa' => $totalMahasiswa,
            'prodi' => [
                'labels' => $chartProdi->keys(),
                'values' => $chartProdi->values()
            ],
            'angkatan' => [
                'labels' => $chartAngkatan->keys(),
                'values' => $chartAngkatan->values()
            ]
        ]);
    }
}
