CREATE DATABASE IF NOT EXISTS kampus DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kampus;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `dosen`;
CREATE TABLE `dosen` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nidn` char(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dosen_nidn_unique` (`nidn`),
  KEY `dosen_prodi_index` (`prodi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `mahasiswa`;
CREATE TABLE `mahasiswa` (
  `nim` char(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurusan` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `angkatan` smallint unsigned NOT NULL,
  `kota_asal` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` varbinary(48) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`nim`),
  KEY `idx_mahasiswa_jurusan_angk_kota` (`jurusan`,`angkatan`,`kota_asal`),
  CONSTRAINT `chk_mhs_angkatan` CHECK ((`angkatan` between 2000 and 2100))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `mata_kuliah`;
CREATE TABLE `mata_kuliah` (
  `kode_mk` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mk` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sks` tinyint unsigned NOT NULL,
  `prodi` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosen_id` bigint unsigned NOT NULL,
  `semester` tinyint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`kode_mk`),
  KEY `mata_kuliah_dosen_id_foreign` (`dosen_id`),
  KEY `mata_kuliah_prodi_index` (`prodi`),
  CONSTRAINT `mata_kuliah_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `chk_mk_semester` CHECK ((`semester` between 1 and 14)),
  CONSTRAINT `chk_mk_sks` CHECK ((`sks` between 1 and 6))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','dosen','mahasiswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mahasiswa',
  `nim` char(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dosen_id` bigint unsigned DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_nim_unique` (`nim`),
  UNIQUE KEY `users_dosen_id_unique` (`dosen_id`),
  KEY `users_role_index` (`role`),
  CONSTRAINT `users_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `dosen` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_nim_foreign` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `krs`;
CREATE TABLE `krs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nim` char(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_mk` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `krs_nim_kode_mk_periode_unique` (`nim`,`kode_mk`,`periode`),
  KEY `krs_kode_mk_periode_index` (`kode_mk`,`periode`),
  CONSTRAINT `krs_kode_mk_foreign` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode_mk`) ON DELETE RESTRICT,
  CONSTRAINT `krs_nim_foreign` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `pertemuan`;
CREATE TABLE `pertemuan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_mk` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pertemuan_ke` tinyint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `topik` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('dijadwalkan','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dijadwalkan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pertemuan_kode_mk_pertemuan_ke_unique` (`kode_mk`,`pertemuan_ke`),
  KEY `pertemuan_tanggal_index` (`tanggal`),
  CONSTRAINT `pertemuan_kode_mk_foreign` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode_mk`) ON DELETE CASCADE,
  CONSTRAINT `chk_pertemuan_ke` CHECK ((`pertemuan_ke` between 1 and 16))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `presensi`;
CREATE TABLE `presensi` (
  `id_presensi` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nim` char(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_mk` char(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pertemuan_ke` tinyint unsigned NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpa') COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_presensi`),
  UNIQUE KEY `presensi_nim_kode_mk_pertemuan_ke_unique` (`nim`,`kode_mk`,`pertemuan_ke`),
  KEY `idx_presensi_mk_status` (`kode_mk`,`status`),
  KEY `idx_presensi_status_tanggal` (`status`,`tanggal`),
  CONSTRAINT `presensi_kode_mk_foreign` FOREIGN KEY (`kode_mk`) REFERENCES `mata_kuliah` (`kode_mk`) ON DELETE RESTRICT,
  CONSTRAINT `presensi_nim_foreign` FOREIGN KEY (`nim`) REFERENCES `mahasiswa` (`nim`) ON DELETE CASCADE,
  CONSTRAINT `chk_presensi_pertemuan` CHECK ((`pertemuan_ke` between 1 and 16))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `occurred_at` timestamp(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  `actor_user_id` bigint unsigned DEFAULT NULL,
  `actor_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `db_user` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_name` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `record_id` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `detail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_occurred_at_index` (`occurred_at`),
  KEY `audit_logs_table_name_record_id_index` (`table_name`,`record_id`),
  KEY `audit_logs_actor_user_id_index` (`actor_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

CREATE OR REPLACE VIEW v_mahasiswa_ringkas AS
SELECT nim, nama, jurusan, angkatan
FROM mahasiswa;

CREATE OR REPLACE VIEW v_rekap_kehadiran AS
SELECT nim, kode_mk,
       COUNT(*) AS total_pertemuan,
       SUM(status = 'Hadir') AS hadir,
       SUM(status = 'Izin') AS izin,
       SUM(status = 'Sakit') AS sakit,
       SUM(status = 'Alpa') AS alpa,
       ROUND(100 * SUM(status = 'Hadir') / COUNT(*), 1) AS persen_hadir
FROM presensi
GROUP BY nim, kode_mk;

CREATE OR REPLACE VIEW v_presensi_harian AS
SELECT tanggal, status, COUNT(*) AS jumlah
FROM presensi
GROUP BY tanggal, status;

DELIMITER $$
CREATE TRIGGER `trg_users_audit_update` AFTER UPDATE ON `users` FOR EACH ROW BEGIN
    IF @kampus_audit_off IS NULL AND (NOT (OLD.role <=> NEW.role) OR NOT (OLD.email <=> NEW.email) OR NOT (OLD.password <=> NEW.password)) THEN
        INSERT INTO audit_logs (actor_user_id, actor_ip, db_user, action, table_name, record_id, old_values, new_values)
        VALUES (@kampus_user_id, @kampus_ip, USER(), 'ubah_akun', 'users', NEW.id, JSON_OBJECT('role', OLD.role, 'email', OLD.email, 'password_changed', FALSE), JSON_OBJECT('role', NEW.role, 'email', NEW.email, 'password_changed', NOT (OLD.password <=> NEW.password)));
    END IF;
END$$
CREATE TRIGGER `trg_mahasiswa_audit_update` AFTER UPDATE ON `mahasiswa` FOR EACH ROW BEGIN
    IF @kampus_audit_off IS NULL AND (NOT (OLD.nama <=> NEW.nama) OR NOT (OLD.jurusan <=> NEW.jurusan) OR NOT (OLD.angkatan <=> NEW.angkatan) OR NOT (OLD.kota_asal <=> NEW.kota_asal)) THEN
        INSERT INTO audit_logs (actor_user_id, actor_ip, db_user, action, table_name, record_id, old_values, new_values)
        VALUES (@kampus_user_id, @kampus_ip, USER(), 'ubah_mahasiswa', 'mahasiswa', NEW.nim, JSON_OBJECT('nama', OLD.nama, 'jurusan', OLD.jurusan, 'angkatan', OLD.angkatan, 'kota_asal', OLD.kota_asal), JSON_OBJECT('nama', NEW.nama, 'jurusan', NEW.jurusan, 'angkatan', NEW.angkatan, 'kota_asal', NEW.kota_asal));
    END IF;
END$$
CREATE TRIGGER `trg_mahasiswa_audit_delete` AFTER DELETE ON `mahasiswa` FOR EACH ROW BEGIN
    IF @kampus_audit_off IS NULL AND (1 = 1) THEN
        INSERT INTO audit_logs (actor_user_id, actor_ip, db_user, action, table_name, record_id, old_values, new_values)
        VALUES (@kampus_user_id, @kampus_ip, USER(), 'hapus_mahasiswa', 'mahasiswa', OLD.nim, JSON_OBJECT('nama', OLD.nama, 'jurusan', OLD.jurusan, 'angkatan', OLD.angkatan), NULL);
    END IF;
END$$
CREATE TRIGGER `trg_mata_kuliah_audit_update` AFTER UPDATE ON `mata_kuliah` FOR EACH ROW BEGIN
    IF @kampus_audit_off IS NULL AND (NOT (OLD.nama_mk <=> NEW.nama_mk) OR NOT (OLD.sks <=> NEW.sks) OR NOT (OLD.dosen_id <=> NEW.dosen_id)) THEN
        INSERT INTO audit_logs (actor_user_id, actor_ip, db_user, action, table_name, record_id, old_values, new_values)
        VALUES (@kampus_user_id, @kampus_ip, USER(), 'ubah_mata_kuliah', 'mata_kuliah', NEW.kode_mk, JSON_OBJECT('nama_mk', OLD.nama_mk, 'sks', OLD.sks, 'dosen_id', OLD.dosen_id), JSON_OBJECT('nama_mk', NEW.nama_mk, 'sks', NEW.sks, 'dosen_id', NEW.dosen_id));
    END IF;
END$$
CREATE TRIGGER `trg_pertemuan_audit_update` AFTER UPDATE ON `pertemuan` FOR EACH ROW BEGIN
    IF @kampus_audit_off IS NULL AND (NOT (OLD.status <=> NEW.status)) THEN
        INSERT INTO audit_logs (actor_user_id, actor_ip, db_user, action, table_name, record_id, old_values, new_values)
        VALUES (@kampus_user_id, @kampus_ip, USER(), 'ubah_pertemuan', 'pertemuan', NEW.id, JSON_OBJECT('kode_mk', OLD.kode_mk, 'pertemuan_ke', OLD.pertemuan_ke, 'status', OLD.status), JSON_OBJECT('kode_mk', NEW.kode_mk, 'pertemuan_ke', NEW.pertemuan_ke, 'status', NEW.status));
    END IF;
END$$
CREATE TRIGGER `trg_presensi_audit_update` AFTER UPDATE ON `presensi` FOR EACH ROW BEGIN
    IF @kampus_audit_off IS NULL AND (NOT (OLD.status <=> NEW.status)) THEN
        INSERT INTO audit_logs (actor_user_id, actor_ip, db_user, action, table_name, record_id, old_values, new_values)
        VALUES (@kampus_user_id, @kampus_ip, USER(), 'ubah_presensi', 'presensi', NEW.id_presensi, JSON_OBJECT('nim', OLD.nim, 'kode_mk', OLD.kode_mk, 'pertemuan_ke', OLD.pertemuan_ke, 'status', OLD.status), JSON_OBJECT('nim', NEW.nim, 'kode_mk', NEW.kode_mk, 'pertemuan_ke', NEW.pertemuan_ke, 'status', NEW.status));
    END IF;
END$$
CREATE TRIGGER `trg_presensi_audit_delete` AFTER DELETE ON `presensi` FOR EACH ROW BEGIN
    IF @kampus_audit_off IS NULL AND (1 = 1) THEN
        INSERT INTO audit_logs (actor_user_id, actor_ip, db_user, action, table_name, record_id, old_values, new_values)
        VALUES (@kampus_user_id, @kampus_ip, USER(), 'hapus_presensi', 'presensi', OLD.id_presensi, JSON_OBJECT('nim', OLD.nim, 'kode_mk', OLD.kode_mk, 'pertemuan_ke', OLD.pertemuan_ke, 'status', OLD.status), NULL);
    END IF;
END$$
DELIMITER ;
