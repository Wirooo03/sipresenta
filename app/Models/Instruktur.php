<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Instruktur extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'instruktur_tb';
    protected $primaryKey = 'id_instruktur';

    protected $fillable = [
        'nama_user',
    ];

    /**
     * Get the kelas for the instruktur.
     */
    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'id_instruktur', 'id_instruktur');
    }
}
