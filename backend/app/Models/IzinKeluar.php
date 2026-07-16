<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IzinKeluar extends Model
{
    protected $table = 'izin_keluar';

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'alasan',
        'keterangan',
        'jam_keluar',
        'jam_kembali',
        'status_kembali',
        'dicatat_oleh',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
}
