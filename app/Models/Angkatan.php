<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Angkatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'angkatan_tb';
    protected $primaryKey = 'id_angkatan';

    protected $fillable = [
        'nama_angkatan',
    ];

    /**
     * Get the asisten for the angkatan.
     */
    public function asisten()
    {
        return $this->hasMany(Asisten::class, 'id_angkatan', 'id_angkatan');
    }

    /**
     * Get the matkul for the angkatan.
     */
    public function matkul()
    {
        return $this->hasMany(Matkul::class, 'id_angkatan', 'id_angkatan');
    }

    /**
     * Get the semester for the angkatan.
     */
    public function semester()
    {
        return $this->hasMany(Semester::class, 'id_angkatan', 'id_angkatan');
    }
}
