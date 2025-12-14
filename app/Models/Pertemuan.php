<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pertemuan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pertemuan_tb';
    protected $primaryKey = 'id_pertemuan';

    protected $fillable = [
        'id_kelas',
        'id_lab',
        'tanggal_kelas',
        'waktu_masuk',
        'waktu_keluar',
        'nama_pertemuan',
    ];

    protected $casts = [
        'tanggal_kelas' => 'date',
        'waktu_masuk' => 'datetime:H:i:s',
        'waktu_keluar' => 'datetime:H:i:s',
    ];

    /**
     * Get the kelas that owns the pertemuan.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Get the lab that owns the pertemuan.
     */
    public function lab()
    {
        return $this->belongsTo(Lab::class, 'id_lab', 'id_lab');
    }

    /**
     * Get the presensi for the pertemuan.
     */
    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'id_pertemuan', 'id_pertemuan');
    }
}
