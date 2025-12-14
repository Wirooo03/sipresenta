<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AsistenKelas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asisten_kelas_tb';
    protected $primaryKey = 'id_asisten_kelas';

    protected $fillable = [
        'id_asisten',
        'id_kelas',
    ];

    /**
     * Get the asisten that owns the asisten_kelas.
     */
    public function asisten()
    {
        return $this->belongsTo(Asisten::class, 'id_asisten', 'id_asisten');
    }

    /**
     * Get the kelas that owns the asisten_kelas.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
}
