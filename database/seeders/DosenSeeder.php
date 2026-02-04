<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        Dosen::insert([
            ['nama_dosen'=>'Dr. Ahmad','created_at'=>now(),'updated_at'=>now()],
            ['nama_dosen'=>'Dr. Siti','created_at'=>now(),'updated_at'=>now()],
            ['nama_dosen'=>'Dr. Budi','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
