<?php

namespace Database\Seeders;

use App\Models\Perangkat;
use App\Models\SensorData;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SensorDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([1, 2, 3] as $perangkatId) {
            for ($i = 0; $i < 2; $i++) {
                SensorData::create([
                    'perangkat_id' => $perangkatId,
                    'ketinggian_air' => rand(0, 200) / 10,
                    'curah_hujan' => rand(0, 650) / 10,
                    'debit_air' => rand(0, 140) / 10,
                    'tanggal' => now()->toDateString(),
                    'jam' => now()->subSeconds($i * 5)->format('H:i:s'),
                ]);
            }
        }
    }
}
