<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $fillable = [
        'fase_id',
        'nama_kriteria',
        'tipe',
        'bobot',
    ];

    /**
     * Relasi: Kriteria milik satu Fase
     */
    public function fase()
    {
        return $this->belongsTo(Fase::class);
    }

    /**
     * Relasi: Kriteria memiliki banyak Nilai Pupuk
     */
    public function nilaiPupuks()
    {
        return $this->hasMany(NilaiPupuk::class);
    }
}
