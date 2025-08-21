<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogNotifikasi extends Model
{
    use HasFactory;

    protected $table = 'log_notifikasi';

    protected $fillable = [
        'pesan',
        'user_id',
        'perangkat_id',
        'type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function perangkat()
    {
        return $this->belongsTo(Perangkat::class);
    }
}
