<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{

 public function run(): void
{
    DB::table('siswas')->insert([
        'nama_siswa' => 'Sahal Crew',
        'nis'        => '1000000',
        'id_kelas'   =>  1,
        'alamat'     => 'Sadang',
    ]);

    DB::table('siswas')->insert([
        'nama_siswa' => 'Angga',
        'nis'        => '2000000',
        'id_kelas'   =>  1,
        'alamat'     => 'Pasang Surut',
    ]);

    DB::table('siswas')->insert([
        'nama_siswa' => 'athar',
        'nis'        => '3000000',
        'id_kelas'   =>  2,
        'alamat'     => 'Pasang Surut',
    ]);

    DB::table('siswas')->insert([
        'nama_siswa' => 'Rizky',
        'nis'        => '4000000',
        'id_kelas'   =>  3,
        'alamat'     => 'Cililin',
    ]);

    DB::table('siswas')->insert([
        'nama_siswa' => 'Zaky',
        'nis'        => '5000000',
        'id_kelas'   =>  1,
        'alamat'     => 'Kopo',
    ]);
}
}

