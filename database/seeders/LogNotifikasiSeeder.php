<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\User;
use App\Models\LogNotifikasi;
use App\Models\Perangkat;
use App\Models\StatusMonitor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LogNotifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = User::where('roles', 'warga')->first()->id;
        $perangkatIds = Perangkat::pluck('id')->toArray();
        $types = ['info', 'warning', 'danger'];

        for ($i = 0; $i < 20; $i++) {
            LogNotifikasi::create([
                'user_id' => $userId,
                'perangkat_id' => $perangkatIds[array_rand($perangkatIds)],
                'pesan' => 'Notifikasi ke-' . ($i + 1),
                'type' => $types[array_rand($types)],
            ]);
        }
    }
}
