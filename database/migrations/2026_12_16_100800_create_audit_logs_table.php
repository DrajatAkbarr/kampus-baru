<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TRIGGERS = [
        'trg_presensi_audit_update',
        'trg_presensi_audit_delete',
        'trg_mahasiswa_audit_update',
        'trg_mahasiswa_audit_delete',
        'trg_mata_kuliah_audit_update',
        'trg_pertemuan_audit_update',
        'trg_users_audit_update',
    ];

    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('occurred_at', 3)->useCurrent();
            $table->unsignedBigInteger('actor_user_id')->nullable();
            $table->string('actor_ip', 45)->nullable();
            $table->string('db_user', 80);
            $table->string('action', 40);
            $table->string('table_name', 40);
            $table->string('record_id', 40)->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('detail', 255)->nullable();
            $table->index('occurred_at');
            $table->index(['table_name', 'record_id']);
            $table->index('actor_user_id');
        });

        $this->trigger('trg_presensi_audit_update', 'AFTER UPDATE ON presensi', 'NOT (OLD.status <=> NEW.status)', 'ubah_presensi', 'presensi', 'NEW.id_presensi', "JSON_OBJECT('nim', OLD.nim, 'kode_mk', OLD.kode_mk, 'pertemuan_ke', OLD.pertemuan_ke, 'status', OLD.status)", "JSON_OBJECT('nim', NEW.nim, 'kode_mk', NEW.kode_mk, 'pertemuan_ke', NEW.pertemuan_ke, 'status', NEW.status)");
        $this->trigger('trg_presensi_audit_delete', 'AFTER DELETE ON presensi', '1 = 1', 'hapus_presensi', 'presensi', 'OLD.id_presensi', "JSON_OBJECT('nim', OLD.nim, 'kode_mk', OLD.kode_mk, 'pertemuan_ke', OLD.pertemuan_ke, 'status', OLD.status)", 'NULL');
        $this->trigger('trg_mahasiswa_audit_update', 'AFTER UPDATE ON mahasiswa', 'NOT (OLD.nama <=> NEW.nama) OR NOT (OLD.jurusan <=> NEW.jurusan) OR NOT (OLD.angkatan <=> NEW.angkatan) OR NOT (OLD.kota_asal <=> NEW.kota_asal)', 'ubah_mahasiswa', 'mahasiswa', 'NEW.nim', "JSON_OBJECT('nama', OLD.nama, 'jurusan', OLD.jurusan, 'angkatan', OLD.angkatan, 'kota_asal', OLD.kota_asal)", "JSON_OBJECT('nama', NEW.nama, 'jurusan', NEW.jurusan, 'angkatan', NEW.angkatan, 'kota_asal', NEW.kota_asal)");
        $this->trigger('trg_mahasiswa_audit_delete', 'AFTER DELETE ON mahasiswa', '1 = 1', 'hapus_mahasiswa', 'mahasiswa', 'OLD.nim', "JSON_OBJECT('nama', OLD.nama, 'jurusan', OLD.jurusan, 'angkatan', OLD.angkatan)", 'NULL');
        $this->trigger('trg_mata_kuliah_audit_update', 'AFTER UPDATE ON mata_kuliah', 'NOT (OLD.nama_mk <=> NEW.nama_mk) OR NOT (OLD.sks <=> NEW.sks) OR NOT (OLD.dosen_id <=> NEW.dosen_id)', 'ubah_mata_kuliah', 'mata_kuliah', 'NEW.kode_mk', "JSON_OBJECT('nama_mk', OLD.nama_mk, 'sks', OLD.sks, 'dosen_id', OLD.dosen_id)", "JSON_OBJECT('nama_mk', NEW.nama_mk, 'sks', NEW.sks, 'dosen_id', NEW.dosen_id)");
        $this->trigger('trg_pertemuan_audit_update', 'AFTER UPDATE ON pertemuan', 'NOT (OLD.status <=> NEW.status)', 'ubah_pertemuan', 'pertemuan', 'NEW.id', "JSON_OBJECT('kode_mk', OLD.kode_mk, 'pertemuan_ke', OLD.pertemuan_ke, 'status', OLD.status)", "JSON_OBJECT('kode_mk', NEW.kode_mk, 'pertemuan_ke', NEW.pertemuan_ke, 'status', NEW.status)");
        $this->trigger('trg_users_audit_update', 'AFTER UPDATE ON users', 'NOT (OLD.role <=> NEW.role) OR NOT (OLD.email <=> NEW.email) OR NOT (OLD.password <=> NEW.password)', 'ubah_akun', 'users', 'NEW.id', "JSON_OBJECT('role', OLD.role, 'email', OLD.email, 'password_changed', FALSE)", "JSON_OBJECT('role', NEW.role, 'email', NEW.email, 'password_changed', NOT (OLD.password <=> NEW.password))");
    }

    public function down(): void
    {
        foreach (self::TRIGGERS as $name) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$name}");
        }

        Schema::dropIfExists('audit_logs');
    }

    private function trigger(string $name, string $event, string $condition, string $action, string $table, string $key, string $old, string $new): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS {$name}");
        DB::unprepared(<<<SQL
CREATE TRIGGER {$name} {$event} FOR EACH ROW
BEGIN
    IF @kampus_audit_off IS NULL AND ({$condition}) THEN
        INSERT INTO audit_logs (actor_user_id, actor_ip, db_user, action, table_name, record_id, old_values, new_values)
        VALUES (@kampus_user_id, @kampus_ip, USER(), '{$action}', '{$table}', {$key}, {$old}, {$new});
    END IF;
END
SQL);
    }
};
