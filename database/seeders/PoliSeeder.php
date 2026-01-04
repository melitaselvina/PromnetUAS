<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Poli;

class PoliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Poli::create([
            'nama' => 'Umum',
            'dokter_id' => 1,
            'biaya' => 25000,
            'deskripsi' => 'Pelayanan Poli Umum'
        ]);

        Poli::create([
            'nama' => 'Gigi',
            'dokter_id' => 1,
            'biaya' => 35000,
            'deskripsi' => 'Pelayanan Poli Gigi'
        ]);

        Poli::create([
            'nama' => 'Lansia',
            'dokter_id' => 1,
            'biaya' => 20000,
            'deskripsi' => 'Pelayanan Poli Lansia'
        ]);
    }
}
