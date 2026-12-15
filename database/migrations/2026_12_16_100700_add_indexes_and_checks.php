<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('CREATE INDEX idx_presensi_mk_status ON presensi (kode_mk, status)');
        DB::statement('CREATE INDEX idx_presensi_status_tanggal ON presensi (status, tanggal)');
        DB::statement('CREATE INDEX idx_mahasiswa_jurusan_angk_kota ON mahasiswa (jurusan, angkatan, kota_asal)');

        DB::statement('ALTER TABLE mata_kuliah ADD CONSTRAINT chk_mk_sks CHECK (sks BETWEEN 1 AND 6)');
        DB::statement('ALTER TABLE mata_kuliah ADD CONSTRAINT chk_mk_semester CHECK (semester BETWEEN 1 AND 14)');
        DB::statement('ALTER TABLE mahasiswa ADD CONSTRAINT chk_mhs_angkatan CHECK (angkatan BETWEEN 2000 AND 2100)');
        DB::statement('ALTER TABLE presensi ADD CONSTRAINT chk_presensi_pertemuan CHECK (pertemuan_ke BETWEEN 1 AND 16)');
        DB::statement('ALTER TABLE pertemuan ADD CONSTRAINT chk_pertemuan_ke CHECK (pertemuan_ke BETWEEN 1 AND 16)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE pertemuan DROP CONSTRAINT chk_pertemuan_ke');
        DB::statement('ALTER TABLE presensi DROP CONSTRAINT chk_presensi_pertemuan');
        DB::statement('ALTER TABLE mahasiswa DROP CONSTRAINT chk_mhs_angkatan');
        DB::statement('ALTER TABLE mata_kuliah DROP CONSTRAINT chk_mk_semester');
        DB::statement('ALTER TABLE mata_kuliah DROP CONSTRAINT chk_mk_sks');
        DB::statement('DROP INDEX idx_mahasiswa_jurusan_angk_kota ON mahasiswa');
        DB::statement('DROP INDEX idx_presensi_status_tanggal ON presensi');
        DB::statement('DROP INDEX idx_presensi_mk_status ON presensi');
    }
};
