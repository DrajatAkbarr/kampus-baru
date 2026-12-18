<?php

namespace App\Casts;

use App\Support\ColumnCipher;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class EncryptedDate implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Carbon
    {
        if ($value === null) {
            return null;
        }

        $plain = ColumnCipher::decrypt($value);

        return $plain === null ? null : Carbon::parse($plain)->startOfDay();
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        return ColumnCipher::encrypt(Carbon::parse($value)->toDateString());
    }
}
