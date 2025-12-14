<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Semester extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'semester_tb';
    protected $primaryKey = 'id_semester';

    protected $fillable = [
        'id_angkatan',
        'nama_semester',
    ];

    /**
     * Get the angkatan that owns the semester.
     */
    public function angkatan()
    {
        return $this->belongsTo(Angkatan::class, 'id_angkatan', 'id_angkatan');
    }

    /**
     * Get the matkul for the semester.
     */
    public function matkul()
    {
        return $this->hasMany(Matkul::class, 'id_semester', 'id_semester');
    }
}
