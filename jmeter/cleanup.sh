#!/bin/bash
set -e
cd "$(dirname "$0")/.."

sql() {
    docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" kampus -N -B 2>/dev/null'
}

if [ ! -f jmeter/data/presensi_max_id.txt ]; then
    echo "tidak ada snapshot, tidak ada yang dibersihkan"
    exit 0
fi

PRESENSI_MAX="$(cat jmeter/data/presensi_max_id.txt)"
AUDIT_MAX="$(cat jmeter/data/audit_max_id.txt)"

{
    echo "SET @kampus_audit_off = 1;"
    echo "DELETE FROM presensi WHERE id_presensi > $PRESENSI_MAX;"
    echo "UPDATE pertemuan SET status = 'dijadwalkan' WHERE pertemuan_ke = 16;"
    echo "DELETE FROM audit_logs WHERE id > $AUDIT_MAX;"
} | sql

rm -f jmeter/data/presensi_max_id.txt jmeter/data/audit_max_id.txt
echo "presensi uji dihapus dan status pertemuan dikembalikan"
