<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Prodi;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        Prodi::insert([
            ['nama_prodi'=>'Informatika','created_at'=>now(),'updated_at'=>now()],
            ['nama_prodi'=>'Sistem Informasi','created_at'=>now(),'updated_at'=>now()],
            ['nama_prodi'=>'Teknik Komputer','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
