<?php

namespace App\Models;

use App\Casts\EncryptedDate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $primaryKey = 'nim';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['nim', 'nama', 'jurusan', 'angkatan', 'kota_asal', 'tanggal_lahir'];

    protected function casts(): array
    {
        return ['tanggal_lahir' => EncryptedDate::class, 'angkatan' => 'integer'];
    }

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class, 'nim', 'nim');
    }

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class, 'nim', 'nim');
    }
}
