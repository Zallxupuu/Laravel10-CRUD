<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('siswa')->insert([
            'nama'=>'Ani',
            'nomor_induk'=>'20090905',
            'alamat'=>'Bandung',
            'created_at'=>date('Y-m-d H:i:s')
        ]);

        DB::table('siswa')->insert([
            'nama'=>'Suyo',
            'nomor_induk'=>'20080905',
            'alamat'=>'Bekasi',
            'created_at'=>date('Y-m-d H:i:s')
        ]);

        DB::table('siswa')->insert([
            'nama'=>'hayato',
            'nomor_induk'=>'20070905',
            'alamat'=>'Jakarta',
            'created_at'=>date('Y-m-d H:i:s')
        ]);
    }
}
