<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Siswa::create([
            'kelas_id'       => 1, 
            'nis'            => 242510202,
            'nama_siswa'     => 'Puji Maharani',
            'jeins_kelamin'  => 'P',
            'tangal_lahir'   => '2009-01-12',
            'alamat'         => 'Ciamis',
            'email'          => 'maharanipuji13@gmail.com',
            'no_telepon'     => '081928310714',
        ]);
    }
}
