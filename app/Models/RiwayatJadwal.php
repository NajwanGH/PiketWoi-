<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatJadwal extends Model
{
    protected $fillable = [
        'minggu_ke',
        'tanggal_mulai',
        'data_jadwal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'data_jadwal' => 'array',
        ];
    }
}
