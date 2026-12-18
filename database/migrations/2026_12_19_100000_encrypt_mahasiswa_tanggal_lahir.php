<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("SET SESSION block_encryption_mode = 'aes-256-cbc'");

        DB::statement('ALTER TABLE mahasiswa ADD COLUMN tanggal_lahir_enc VARBINARY(48) NULL AFTER kota_asal, ADD COLUMN iv_sementara VARBINARY(16) NULL');
        DB::statement('UPDATE mahasiswa SET iv_sementara = RANDOM_BYTES(16)');
        DB::update(
            "UPDATE mahasiswa SET tanggal_lahir_enc = CONCAT(iv_sementara, AES_ENCRYPT(DATE_FORMAT(tanggal_lahir, '%Y-%m-%d'), UNHEX(SHA2(?, 256)), iv_sementara))",
            [config('kampus.data_key')]
        );
        DB::statement('ALTER TABLE mahasiswa DROP COLUMN tanggal_lahir, DROP COLUMN iv_sementara, CHANGE COLUMN tanggal_lahir_enc tanggal_lahir VARBINARY(48) NOT NULL');
    }
};
