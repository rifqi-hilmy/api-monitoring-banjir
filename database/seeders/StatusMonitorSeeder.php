<?php

namespace Database\Seeders;

use App\Models\SensorData;
use App\Models\StatusMonitor;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StatusMonitorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = ['aman', 'siaga 1', 'siaga 2', 'bahaya'];

        foreach (SensorData::all() as $data) {
            StatusMonitor::create([
                'sensor_data_id' => $data->id,
                'status_ketinggian_air' => self::kategoriKetinggian($data->ketinggian_air),
                'status_curah_hujan' => self::kategoriCurahHujan($data->curah_hujan),
                'status_debit_air' => self::kategoriDebitAir($data->debit_air),
                'status_banjir' => $statuses[array_rand($statuses)],
            ]);
        }
    }

    private static function kategoriKetinggian($value): string
    {
        return match (true) {
            $value <= 5 => 'normal',
            $value <= 10 => 'waspada',
            $value <= 15 => 'siaga',
            default => 'awas',
        };
    }

    private static function kategoriCurahHujan($value): string
    {
        return match (true) {
            $value <= 5 => 'berawan',
            $value <= 20 => 'hujan ringan',
            $value <= 40 => 'hujan sedang',
            $value <= 60 => 'hujan lebat',
            default => 'hujan sangat lebat',
        };
    }

    private static function kategoriDebitAir($value): string
    {
        return match (true) {
            $value <= 6 => 'lambat',
            $value <= 12 => 'rata-rata',
            default => 'cepat',
        };
    }
}
