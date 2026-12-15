#!/bin/bash
set -euo pipefail

DB_HOST="${DB_HOST:-db}"
APP_PASSWORD="${DB_PASSWORD:-kampus_dev_password}"
MIGRATOR_PASSWORD="${KAMPUS_MIGRATOR_PASSWORD:-kampus_migrator_dev_password}"
OPERATOR_PASSWORD="${KAMPUS_OPS_OPERATOR_PASSWORD:-ops_operator_dev_password}"
MANAGER_PASSWORD="${KAMPUS_OPS_MANAGER_PASSWORD:-ops_manager_dev_password}"
AUDITOR_PASSWORD="${KAMPUS_OPS_AUDITOR_PASSWORD:-ops_auditor_dev_password}"
DBA_PASSWORD="${KAMPUS_OPS_DBA_PASSWORD:-ops_dba_dev_password}"

until mysqladmin -h"$DB_HOST" -uroot -p"$MYSQL_ROOT_PASSWORD" ping --silent >/dev/null 2>&1; do sleep 2; done

mysql -h"$DB_HOST" -uroot -p"$MYSQL_ROOT_PASSWORD" <<SQL
CREATE USER IF NOT EXISTS 'kampus_migrator'@'%' IDENTIFIED BY '${MIGRATOR_PASSWORD}';
ALTER USER 'kampus_migrator'@'%' IDENTIFIED BY '${MIGRATOR_PASSWORD}';
GRANT ALL PRIVILEGES ON kampus.* TO 'kampus_migrator'@'%';

CREATE USER IF NOT EXISTS 'kampus_app'@'%' IDENTIFIED BY '${APP_PASSWORD}';
ALTER USER 'kampus_app'@'%' IDENTIFIED BY '${APP_PASSWORD}';
REVOKE ALL PRIVILEGES, GRANT OPTION FROM 'kampus_app'@'%';

CREATE USER IF NOT EXISTS 'ops_operator'@'%' IDENTIFIED BY '${OPERATOR_PASSWORD}';
ALTER USER 'ops_operator'@'%' IDENTIFIED BY '${OPERATOR_PASSWORD}';
CREATE USER IF NOT EXISTS 'ops_manager'@'%' IDENTIFIED BY '${MANAGER_PASSWORD}';
ALTER USER 'ops_manager'@'%' IDENTIFIED BY '${MANAGER_PASSWORD}';
CREATE USER IF NOT EXISTS 'ops_auditor'@'%' IDENTIFIED BY '${AUDITOR_PASSWORD}';
ALTER USER 'ops_auditor'@'%' IDENTIFIED BY '${AUDITOR_PASSWORD}';
CREATE USER IF NOT EXISTS 'ops_dba'@'%' IDENTIFIED BY '${DBA_PASSWORD}';
ALTER USER 'ops_dba'@'%' IDENTIFIED BY '${DBA_PASSWORD}';

CREATE ROLE IF NOT EXISTS 'kampus_app_role', 'kampus_staff_role', 'kampus_manager_role', 'kampus_auditor_role', 'kampus_dba_role';
SQL

until mysql -h"$DB_HOST" -uroot -p"$MYSQL_ROOT_PASSWORD" -N -e "SELECT 1 FROM information_schema.views WHERE table_schema='kampus' AND table_name='v_presensi_harian'" 2>/dev/null | grep -q 1; do sleep 3; done

mysql -h"$DB_HOST" -uroot -p"$MYSQL_ROOT_PASSWORD" <<SQL

GRANT SELECT, INSERT, UPDATE ON kampus.users TO 'kampus_app_role';
GRANT SELECT ON kampus.dosen TO 'kampus_app_role';
GRANT SELECT, INSERT, UPDATE, DELETE ON kampus.mahasiswa TO 'kampus_app_role';
GRANT SELECT, INSERT, UPDATE, DELETE ON kampus.mata_kuliah TO 'kampus_app_role';
GRANT SELECT ON kampus.krs TO 'kampus_app_role';
GRANT SELECT, UPDATE ON kampus.pertemuan TO 'kampus_app_role';
GRANT SELECT, INSERT, UPDATE ON kampus.presensi TO 'kampus_app_role';
GRANT SELECT, INSERT, UPDATE, DELETE ON kampus.sessions TO 'kampus_app_role';
GRANT SELECT, INSERT, UPDATE, DELETE ON kampus.cache TO 'kampus_app_role';
GRANT SELECT, INSERT, UPDATE, DELETE ON kampus.cache_locks TO 'kampus_app_role';
GRANT SELECT, INSERT ON kampus.audit_logs TO 'kampus_app_role';

GRANT SELECT ON kampus.presensi TO 'kampus_staff_role';
GRANT SELECT ON kampus.pertemuan TO 'kampus_staff_role';
GRANT SELECT ON kampus.mata_kuliah TO 'kampus_staff_role';
GRANT SELECT ON kampus.v_mahasiswa_ringkas TO 'kampus_staff_role';
GRANT UPDATE (status) ON kampus.presensi TO 'kampus_staff_role';

GRANT SELECT ON kampus.v_rekap_kehadiran TO 'kampus_manager_role';
GRANT SELECT ON kampus.v_presensi_harian TO 'kampus_manager_role';
GRANT SELECT ON kampus.v_mahasiswa_ringkas TO 'kampus_manager_role';
GRANT SELECT (kode_mk, nama_mk, sks, prodi, semester) ON kampus.mata_kuliah TO 'kampus_manager_role';

GRANT SELECT ON kampus.audit_logs TO 'kampus_auditor_role';

GRANT ALL PRIVILEGES ON kampus.* TO 'kampus_dba_role' WITH GRANT OPTION;

GRANT 'kampus_app_role' TO 'kampus_app'@'%';
GRANT 'kampus_staff_role' TO 'ops_operator'@'%';
GRANT 'kampus_manager_role' TO 'ops_manager'@'%';
GRANT 'kampus_auditor_role' TO 'ops_auditor'@'%';
GRANT 'kampus_dba_role' TO 'ops_dba'@'%';
SET DEFAULT ROLE 'kampus_app_role' TO 'kampus_app'@'%';
SET DEFAULT ROLE 'kampus_staff_role' TO 'ops_operator'@'%';
SET DEFAULT ROLE 'kampus_manager_role' TO 'ops_manager'@'%';
SET DEFAULT ROLE 'kampus_auditor_role' TO 'ops_auditor'@'%';
SET DEFAULT ROLE 'kampus_dba_role' TO 'ops_dba'@'%';
FLUSH PRIVILEGES;
SQL

echo "akun, role, dan hak akses KAMPUS diterapkan"
