<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{

 public function run(): void
{
    DB::table('kelas')->insert([
        ['nama_kelas' => 'XI PPLG 3'],
        ['nama_kelas' => 'XI PPLG 2'],
        ['nama_kelas' => 'XI PPLG 1'],
    ]);
}
}

