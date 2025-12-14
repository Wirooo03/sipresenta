<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Matkul extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'matkul_tb';
    protected $primaryKey = 'id_matkul';

    protected $fillable = [
        'id_angkatan',
        'id_semester',
        'nama_matkul',
    ];

    /**
     * Get the angkatan that owns the matkul.
     */
    public function angkatan()
    {
        return $this->belongsTo(Angkatan::class, 'id_angkatan', 'id_angkatan');
    }

    /**
     * Get the semester that owns the matkul.
     */
    public function semester()
    {
        return $this->belongsTo(Semester::class, 'id_semester', 'id_semester');
    }

    /**
     * Get the kelas for the matkul.
     */
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'id_matkul', 'id_matkul');
    }
}
