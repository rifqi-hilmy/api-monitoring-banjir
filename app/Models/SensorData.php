<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;

    protected $table = 'sensor_data';

    protected $fillable = [
        'perangkat_id',
        'ketinggian_air',
        'curah_hujan',
        'debit_air',
        'tanggal',
        'jam',
    ];

    public function perangkat()
    {
        return $this->belongsTo(Perangkat::class);
    }

    public function statusMonitor()
    {
        return $this->hasOne(StatusMonitor::class);
    }
}
