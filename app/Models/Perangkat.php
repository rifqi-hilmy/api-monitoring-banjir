<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perangkat extends Model
{
    use HasFactory;

    protected $table = 'perangkat';

    protected $fillable = [
        'perangkat_parent_id',
        'nama_perangkat',
        'lokasi',
        'status',
        'tipe',
        'latitude',
        'longitude',
    ];

    public function sensorData()
    {
        return $this->hasMany(SensorData::class);
    }

    public function logNotifikasi()
    {
        return $this->hasMany(LogNotifikasi::class);
    }

    public function latestSensorData()
    {
        return $this->hasOne(SensorData::class)->latestOfMany();
    }
}
