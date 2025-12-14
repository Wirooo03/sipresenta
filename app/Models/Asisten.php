<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asisten extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asisten_tb';
    protected $primaryKey = 'id_asisten';

    protected $fillable = [
        'id_angkatan',
        'nama_user',
        'nim',
        'rfid',
    ];

    /**
     * Get the angkatan that owns the asisten.
     */
    public function angkatan()
    {
        return $this->belongsTo(Angkatan::class, 'id_angkatan', 'id_angkatan');
    }

    /**
     * Get the kelas coordinated by the asisten.
     */
    public function kelasCoordinated()
    {
        return $this->hasMany(Kelas::class, 'coordinator', 'id_asisten');
    }

    /**
     * Get the asisten_kelas for the asisten.
     */
    public function asistenKelas()
    {
        return $this->hasMany(AsistenKelas::class, 'id_asisten', 'id_asisten');
    }

    /**
     * Get the presensi for the asisten.
     */
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'id_asisten', 'id_asisten');
    }
}
