<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Presensi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'presensi_tb';
    protected $primaryKey = 'id_presensi';

    protected $fillable = [
        'id_pertemuan',
        'id_asisten',
        'waktu_masuk',
        'waktu_keluar',
        'keterangan',
        'catatan',
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    /**
     * Get the pertemuan that owns the presensi.
     */
    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class, 'id_pertemuan', 'id_pertemuan');
    }

    /**
     * Get the asisten that owns the presensi.
     */
    public function asisten()
    {
        return $this->belongsTo(Asisten::class, 'id_asisten', 'id_asisten');
    }
}
