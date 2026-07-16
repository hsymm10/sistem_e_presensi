<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceScan extends Model
{
    protected $fillable = [
        'session_id', // Pastikan ini ada
        'nis',
        'nama',
        'kelas',
        'jurusan',
        'status',
        'keterangan',
        'waktu_absen', // Pastikan ini ada
        'jam_keluar',
        'latitude',
        'longitude',
        'distance',
    ];

    protected $casts = [
        'waktu_absen' => 'datetime',
    ];
}
