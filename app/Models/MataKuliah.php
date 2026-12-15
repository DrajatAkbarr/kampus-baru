<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $primaryKey = 'kode_mk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['kode_mk', 'nama_mk', 'sks', 'prodi', 'dosen_id', 'semester'];

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function pertemuan(): HasMany
    {
        return $this->hasMany(Pertemuan::class, 'kode_mk', 'kode_mk');
    }

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class, 'kode_mk', 'kode_mk');
    }
}
