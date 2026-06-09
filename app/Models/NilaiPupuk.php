<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NilaiPupuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'pupuk_id',
        'kriteria_id',
        'nilai',
        'harga_total',
        'berat_kemasan',
    ];

    /**
     * Relasi: Nilai Pupuk milik satu Pupuk
     */
    public function pupuk()
    {
        return $this->belongsTo(Pupuk::class);
    }

    /**
     * Relasi: Nilai Pupuk milik satu Kriteria
     */
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
