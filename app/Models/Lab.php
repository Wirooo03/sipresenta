<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lab extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lab_tb';
    protected $primaryKey = 'id_lab';

    protected $fillable = [
        'nama_lab',
    ];

    /**
     * Get the kelas for the lab.
     */
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'id_lab', 'id_lab');
    }

    /**
     * Get the pertemuan for the lab.
     */
    public function pertemuan()
    {
        return $this->hasMany(Pertemuan::class, 'id_lab', 'id_lab');
    }
}
