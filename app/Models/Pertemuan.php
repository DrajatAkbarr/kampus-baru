<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pertemuan extends Model
{
    protected $table = 'pertemuan';

    protected $fillable = ['kode_mk', 'pertemuan_ke', 'tanggal', 'topik', 'status'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class, 'kode_mk', 'kode_mk');
    }
}
