<?php

namespace Database\Seeders;

use App\Models\Perangkat;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PerangkatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gateway = Perangkat::create([
            'perangkat_parent_id' => null,
            'nama_perangkat' => 'Gateway Sungai',
            'lokasi' => 'Jembatan Sungai Utama',
            'status' => 'aktif',
            'tipe' => 'gateway',
            'latitude' => -6.9883627,
            'longitude' => 107.6338651,
        ]);

        Perangkat::create([
            'perangkat_parent_id' => $gateway->id,
            'nama_perangkat' => 'Node Sungai A',
            'lokasi' => 'Jembatan 1 Sungai A',
            'status' => 'aktif',
            'tipe' => 'node',
            'latitude' => -6.989001,
            'longitude' => 107.631006,
        ]);

        Perangkat::create([
            'perangkat_parent_id' => $gateway->id,
            'nama_perangkat' => 'Node Sungai B',
            'lokasi' => 'Jembatan 2 Sungai A',
            'status' => 'aktif',
            'tipe' => 'node',
            'latitude' => -6.99443400,
            'longitude' => 107.63182300,
        ]);
    }
}
