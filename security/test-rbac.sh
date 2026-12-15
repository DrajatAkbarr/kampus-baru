#!/bin/bash
set -uo pipefail

cd "$(dirname "$0")/.."

OPERATOR_PASSWORD="${KAMPUS_OPS_OPERATOR_PASSWORD:-ops_operator_dev_password}"
MANAGER_PASSWORD="${KAMPUS_OPS_MANAGER_PASSWORD:-ops_manager_dev_password}"
AUDITOR_PASSWORD="${KAMPUS_OPS_AUDITOR_PASSWORD:-ops_auditor_dev_password}"
DBA_PASSWORD="${KAMPUS_OPS_DBA_PASSWORD:-ops_dba_dev_password}"
APP_PASSWORD="$(docker compose exec -T app printenv DB_PASSWORD | tr -d "\r\n")"
ROOT_PASSWORD="$(docker compose exec -T db printenv MYSQL_ROOT_PASSWORD | tr -d "\r\n")"

run() {
    local user="$1" password="$2" expect="$3" sql="$4" output status
    output=$(docker compose exec -T -e MYSQL_PWD="$password" db mysql -u"$user" kampus -t -e "$sql" 2>&1 | grep -v "Using a password")
    status=$?
    if echo "$output" | grep -q "^ERROR"; then result="DITOLAK"; else result="BERHASIL"; fi
    if [ "$result" = "$expect" ]; then verdict="SESUAI"; else verdict="TIDAK SESUAI"; fi
    printf '\n[%s] %s sebagai %s (harapan: %s, hasil: %s)\n    %s\n' "$verdict" "$user" "$user" "$expect" "$result" "$sql"
    echo "$output" | sed 's/^/    /'
}

echo "=== A. kampus_app (akun aplikasi, least privilege)"
run kampus_app "$APP_PASSWORD" BERHASIL "SELECT COUNT(*) AS jumlah_mk FROM mata_kuliah"
run kampus_app "$APP_PASSWORD" BERHASIL "UPDATE presensi SET status = status WHERE id_presensi = 1"
run kampus_app "$APP_PASSWORD" DITOLAK "DROP TABLE presensi"
run kampus_app "$APP_PASSWORD" DITOLAK "DELETE FROM presensi WHERE id_presensi = 1"
run kampus_app "$APP_PASSWORD" DITOLAK "SELECT user FROM mysql.user"
run kampus_app "$APP_PASSWORD" DITOLAK "CREATE USER hacker IDENTIFIED BY 'x'"

echo
echo "=== B. ops_operator (staf akademik: baca presensi, ubah kolom status saja)"
run ops_operator "$OPERATOR_PASSWORD" BERHASIL "SELECT nim, kode_mk, pertemuan_ke, status FROM presensi ORDER BY id_presensi DESC LIMIT 3"
run ops_operator "$OPERATOR_PASSWORD" BERHASIL "UPDATE presensi SET status = status WHERE id_presensi = 1"
run ops_operator "$OPERATOR_PASSWORD" DITOLAK "UPDATE presensi SET nim = '000000000000' WHERE id_presensi = 1"
run ops_operator "$OPERATOR_PASSWORD" DITOLAK "UPDATE mata_kuliah SET sks = 6 WHERE kode_mk = 'MK0010'"
run ops_operator "$OPERATOR_PASSWORD" DITOLAK "SELECT email, password FROM users LIMIT 1"
run ops_operator "$OPERATOR_PASSWORD" DITOLAK "SELECT kota_asal, tanggal_lahir FROM mahasiswa LIMIT 1"
run ops_operator "$OPERATOR_PASSWORD" DITOLAK "DELETE FROM presensi WHERE id_presensi = 1"

echo
echo "=== C. ops_manager (pimpinan: hanya view dan kolom terpilih)"
run ops_manager "$MANAGER_PASSWORD" BERHASIL "SELECT * FROM v_presensi_harian ORDER BY tanggal DESC LIMIT 3"
run ops_manager "$MANAGER_PASSWORD" BERHASIL "SELECT * FROM v_rekap_kehadiran WHERE kode_mk = 'MK0010' LIMIT 3"
run ops_manager "$MANAGER_PASSWORD" BERHASIL "SELECT kode_mk, nama_mk, sks FROM mata_kuliah LIMIT 3"
run ops_manager "$MANAGER_PASSWORD" DITOLAK "SELECT * FROM presensi LIMIT 1"
run ops_manager "$MANAGER_PASSWORD" DITOLAK "SELECT email, password FROM users LIMIT 1"
run ops_manager "$MANAGER_PASSWORD" DITOLAK "SELECT dosen_id FROM mata_kuliah LIMIT 1"

echo
echo "=== D. ops_auditor (auditor: hanya baca audit_logs)"
run ops_auditor "$AUDITOR_PASSWORD" BERHASIL "SELECT id, action, table_name, record_id, old_values, new_values FROM audit_logs ORDER BY id DESC LIMIT 4"
run ops_auditor "$AUDITOR_PASSWORD" DITOLAK "DELETE FROM audit_logs"
run ops_auditor "$AUDITOR_PASSWORD" DITOLAK "SELECT * FROM presensi LIMIT 1"

echo
echo "=== E. ops_dba (WITH GRANT OPTION: boleh meneruskan hak)"
run ops_dba "$DBA_PASSWORD" BERHASIL "GRANT SELECT ON kampus.v_presensi_harian TO kampus_auditor_role"
run ops_auditor "$AUDITOR_PASSWORD" BERHASIL "SELECT COUNT(*) AS baris FROM v_presensi_harian"
run ops_dba "$DBA_PASSWORD" BERHASIL "REVOKE SELECT ON kampus.v_presensi_harian FROM kampus_auditor_role"
run ops_auditor "$AUDITOR_PASSWORD" DITOLAK "SELECT COUNT(*) AS baris FROM v_presensi_harian"

echo
echo "=== F. REVOKE: cabut UPDATE(status) dari role staf"
run ops_operator "$OPERATOR_PASSWORD" BERHASIL "UPDATE presensi SET status = status WHERE id_presensi = 1"
run ops_dba "$DBA_PASSWORD" BERHASIL "REVOKE UPDATE (status) ON kampus.presensi FROM kampus_staff_role"
run ops_operator "$OPERATOR_PASSWORD" DITOLAK "UPDATE presensi SET status = status WHERE id_presensi = 1"
run ops_dba "$DBA_PASSWORD" BERHASIL "GRANT UPDATE (status) ON kampus.presensi TO kampus_staff_role"
run ops_operator "$OPERATOR_PASSWORD" BERHASIL "UPDATE presensi SET status = status WHERE id_presensi = 1"

echo "=== G. Daftar hak akses (subject, access, object)"
docker compose exec -T -e MYSQL_PWD="$ROOT_PASSWORD" db mysql -uroot -t -e "
SELECT 'kampus_app' AS subject, 'role kampus_app_role' AS via, privilege_type AS access, CONCAT(table_name) AS object FROM information_schema.table_privileges WHERE grantee = \"'kampus_app_role'@'%'\"
UNION ALL SELECT 'staf', 'role kampus_staff_role', privilege_type, table_name FROM information_schema.table_privileges WHERE grantee = \"'kampus_staff_role'@'%'\"
UNION ALL SELECT 'staf', 'role kampus_staff_role', CONCAT('UPDATE(', column_name, ')'), table_name FROM information_schema.column_privileges WHERE grantee = \"'kampus_staff_role'@'%'\"
UNION ALL SELECT 'manajer', 'role kampus_manager_role', privilege_type, table_name FROM information_schema.table_privileges WHERE grantee = \"'kampus_manager_role'@'%'\"
UNION ALL SELECT 'manajer', 'role kampus_manager_role', CONCAT('SELECT(', column_name, ')'), table_name FROM information_schema.column_privileges WHERE grantee = \"'kampus_manager_role'@'%'\"
UNION ALL SELECT 'auditor', 'role kampus_auditor_role', privilege_type, table_name FROM information_schema.table_privileges WHERE grantee = \"'kampus_auditor_role'@'%'\"
" 2>&1 | grep -v "Using a password"
