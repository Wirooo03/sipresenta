<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kelas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kelas_tb';
    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'id_matkul',
        'id_lab',
        'waktu_masuk',
        'waktu_keluar',
        'nama_kelas',
        'coordinator',
        'id_instruktur',
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime:H:i:s',
        'waktu_keluar' => 'datetime:H:i:s',
    ];

    /**
     * Get the matkul that owns the kelas.
     */
    public function matkul()
    {
        return $this->belongsTo(Matkul::class, 'id_matkul', 'id_matkul');
    }

    /**
     * Get the lab that owns the kelas.
     */
    public function lab()
    {
        return $this->belongsTo(Lab::class, 'id_lab', 'id_lab');
    }

    /**
     * Get the coordinator asisten that owns the kelas.
     */
    public function coordinatorAsisten()
    {
        return $this->belongsTo(Asisten::class, 'coordinator', 'id_asisten');
    }

    /**
     * Get the instruktur that owns the kelas.
     */
    public function instruktur()
    {
        return $this->belongsTo(Instruktur::class, 'id_instruktur', 'id_instruktur');
    }

    /**
     * Get the pertemuan for the kelas.
     */
    public function pertemuan()
    {
        return $this->hasMany(Pertemuan::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Get the asisten kelas for the kelas.
     */
    public function asistenKelas()
    {
        return $this->hasMany(AsistenKelas::class, 'id_kelas', 'id_kelas');
    }

    /**
     * Get the coordinator asisten (alias for coordinatorAsisten).
     */
    public function asisten()
    {
        return $this->belongsTo(Asisten::class, 'coordinator', 'id_asisten');
    }
}
