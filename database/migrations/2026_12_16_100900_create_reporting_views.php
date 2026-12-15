<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW v_mahasiswa_ringkas AS
SELECT nim, nama, jurusan, angkatan
FROM mahasiswa
SQL);

        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW v_rekap_kehadiran AS
SELECT nim, kode_mk,
       COUNT(*) AS total_pertemuan,
       SUM(status = 'Hadir') AS hadir,
       SUM(status = 'Izin') AS izin,
       SUM(status = 'Sakit') AS sakit,
       SUM(status = 'Alpa') AS alpa,
       ROUND(100 * SUM(status = 'Hadir') / COUNT(*), 1) AS persen_hadir
FROM presensi
GROUP BY nim, kode_mk
SQL);

        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW v_presensi_harian AS
SELECT tanggal, status, COUNT(*) AS jumlah
FROM presensi
GROUP BY tanggal, status
SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_presensi_harian');
        DB::statement('DROP VIEW IF EXISTS v_rekap_kehadiran');
        DB::statement('DROP VIEW IF EXISTS v_mahasiswa_ringkas');
    }
};
