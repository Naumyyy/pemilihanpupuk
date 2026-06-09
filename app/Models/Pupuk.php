<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pupuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_pupuk',
        'merek',
        'deskripsi',
        'dosis',
    ];

    /**
     * Relasi: Pupuk milik satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Pupuk memiliki banyak Nilai Pupuk
     */
    public function nilaiPupuks()
    {
        return $this->hasMany(NilaiPupuk::class);
    }
}
