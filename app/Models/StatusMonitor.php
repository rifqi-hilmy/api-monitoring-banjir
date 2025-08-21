<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusMonitor extends Model
{
    use HasFactory;

    protected $table = 'status_monitor';

    protected $fillable = [
        'sensor_data_id',
        'status_ketinggian_air',
        'status_curah_hujan',
        'status_debit_air',
        'status_banjir',
    ];

    public function sensorData()
    {
        return $this->belongsTo(SensorData::class);
    }
}
