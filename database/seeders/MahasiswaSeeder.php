<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Dosen;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        // Prodi otomatis dibuat jika belum ada
        $prodiInformatika = Prodi::firstOrCreate(['nama_prodi'=>'Informatika']);
        $prodiSI = Prodi::firstOrCreate(['nama_prodi'=>'Sistem Informasi']);
        $prodiTK = Prodi::firstOrCreate(['nama_prodi'=>'Teknik Komputer']);

        // Dosen otomatis dibuat jika belum ada
        $dosenAhmad = Dosen::firstOrCreate(['nama_dosen'=>'Dr. Ahmad']);
        $dosenSiti = Dosen::firstOrCreate(['nama_dosen'=>'Dr. Siti']);
        $dosenBudi = Dosen::firstOrCreate(['nama_dosen'=>'Dr. Budi']);

        // Insert 5 mahasiswa
        Mahasiswa::insert([
            [
                'nim' => '221001',
                'nama' => 'Ahmad Fauzi',
                'angkatan' => 2022,
                'prodi_id' => $prodiInformatika->id,
                'dosen_id' => $dosenAhmad->id,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            [
                'nim' => '221002',
                'nama' => 'Siti Aisyah',
                'angkatan' => 2022,
                'prodi_id' => $prodiSI->id,
                'dosen_id' => $dosenSiti->id,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            [
                'nim' => '221003',
                'nama' => 'Budi Santoso',
                'angkatan' => 2022,
                'prodi_id' => $prodiTK->id,
                'dosen_id' => $dosenBudi->id,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            [
                'nim' => '231001',
                'nama' => 'Dewi Lestari',
                'angkatan' => 2023,
                'prodi_id' => $prodiInformatika->id,
                'dosen_id' => $dosenAhmad->id,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            [
                'nim' => '231002',
                'nama' => 'Rizky Pratama',
                'angkatan' => 2023,
                'prodi_id' => $prodiSI->id,
                'dosen_id' => $dosenSiti->id,
                'created_at'=>now(),
                'updated_at'=>now()
            ],
        ]);
    }
}
