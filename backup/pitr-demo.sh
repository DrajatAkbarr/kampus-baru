#!/bin/bash
set -euo pipefail
source "$(dirname "$0")/config.sh"

LAB="${LAB:-kampus-lab}"
LAB_PASSWORD="${LAB_PASSWORD:-lab_root_password}"
RTO_TARGET_SECONDS="${RTO_TARGET_SECONDS:-900}"
STAMP="$(date +%Y%m%d-%H%M%S)"
WORK="$BACKUP_ROOT/pitr-demo-$STAMP"
TABLES="dosen, krs, mahasiswa, mata_kuliah, pertemuan, presensi, users"
SOURCE_FULL="${SOURCE_FULL:-$(ls -t "$BACKUP_ROOT"/full/kampus-*.sql.gz | head -n1)}"

mkdir -p "$WORK/binlog"
exec > >(tee "$WORK/transkrip.log") 2>&1

now() { date '+%Y-%m-%d %H:%M:%S'; }
step() { echo; echo "[$(now)] === $1"; }
lab() { docker exec -i -e MYSQL_PWD="$LAB_PASSWORD" "$LAB" mysql -uroot "$@"; }
lab_quiet() { lab "$@" 2>/dev/null; }

snapshot() {
    lab_quiet -N kampus -e "SELECT 'presensi', COUNT(*) FROM presensi UNION ALL SELECT 'mahasiswa', COUNT(*) FROM mahasiswa UNION ALL SELECT 'krs', COUNT(*) FROM krs UNION ALL SELECT 'users', COUNT(*) FROM users; CHECKSUM TABLE $TABLES;" | sort
}

cleanup() {
    if [ "${KEEP_LAB:-0}" != "1" ]; then
        docker rm -fv "$LAB" >/dev/null 2>&1 || true
    fi
}
trap cleanup EXIT

step "1. Menyiapkan server uji $LAB (MySQL 8.4, binary log ROW)"
docker rm -fv "$LAB" >/dev/null 2>&1 || true
docker run -d --name "$LAB" -e MYSQL_ROOT_PASSWORD="$LAB_PASSWORD" -e MYSQL_DATABASE=kampus mysql:8.4 \
    --log-bin=mysql-bin --binlog-format=ROW --server-id=2 --innodb-buffer-pool-size=1G \
    --character-set-server=utf8mb4 --collation-server=utf8mb4_unicode_ci >/dev/null
until docker exec -e MYSQL_PWD="$LAB_PASSWORD" "$LAB" mysqladmin -uroot -h127.0.0.1 ping --silent >/dev/null 2>&1; do sleep 2; done
docker exec -i -u root "$LAB" sh -s >/dev/null 2>&1 <<'INSTALL'
cat > /etc/yum.repos.d/mysql-client.repo <<REPO
[mysql84-client]
name=MySQL 8.4 LTS Community Client
baseurl=https://repo.mysql.com/yum/mysql-8.4-community/el/9/x86_64/
enabled=1
gpgcheck=1
gpgkey=file:///etc/pki/rpm-gpg/RPM-GPG-KEY-mysql
REPO
microdnf install -y cpio
mkdir -p /tmp/dl
cd /tmp/dl
microdnf download mysql-community-client
rpm2cpio mysql-community-client-8*.rpm | cpio -idm ./usr/bin/mysqlbinlog
install -m 755 usr/bin/mysqlbinlog /usr/local/bin/mysqlbinlog
INSTALL
echo "mysqlbinlog: $(docker exec "$LAB" mysqlbinlog --version)"
lab_quiet -N -e "SELECT CONCAT('log_bin=', @@log_bin, ', binlog_format=', @@binlog_format, ', server_id=', @@server_id)"

lab_quiet -e "CREATE USER IF NOT EXISTS 'kampus_migrator'@'%' IDENTIFIED BY '$LAB_PASSWORD'; GRANT ALL PRIVILEGES ON kampus.* TO 'kampus_migrator'@'%'"

step "2. Memuat backup penuh produksi ke server uji: $(basename "$SOURCE_FULL")"
LOAD_START="$(date +%s)"
gunzip -c "$SOURCE_FULL" | lab --init-command="SET SESSION sql_log_bin=0" kampus 2>/dev/null
LOAD_SECONDS=$(( $(date +%s) - LOAD_START ))
echo "waktu restore backup penuh (1 juta baris): ${LOAD_SECONDS} detik"
lab_quiet -N kampus -e "SELECT 'presensi', COUNT(*) FROM presensi"

step "3. Backup penuh di server uji (mysqldump --single-transaction --routines --triggers)"
FULL_START="$(date +%s)"
docker exec -e MYSQL_PWD="$LAB_PASSWORD" "$LAB" mysqldump -uroot --single-transaction --routines --triggers --events --source-data=2 --set-gtid-purged=OFF kampus 2>/dev/null | gzip -6 >"$WORK/lab-full.sql.gz"
FULL_SECONDS=$(( $(date +%s) - FULL_START ))
FULL_SIZE="$(stat -f%z "$WORK/lab-full.sql.gz" 2>/dev/null || stat -c%s "$WORK/lab-full.sql.gz")"
POSITION_LINE="$(gunzip -c "$WORK/lab-full.sql.gz" 2>/dev/null | head -n 40 | grep -m1 'CHANGE REPLICATION SOURCE TO' || true)"
START_FILE="$(echo "$POSITION_LINE" | sed -E "s/.*SOURCE_LOG_FILE='([^']+)'.*/\1/")"
START_POS="$(echo "$POSITION_LINE" | sed -E 's/.*SOURCE_LOG_POS=([0-9]+).*/\1/')"
echo "ukuran: $FULL_SIZE byte ($(( FULL_SIZE / 1048576 )) MB), durasi: ${FULL_SECONDS} detik"
echo "posisi binlog saat backup: $START_FILE @ $START_POS"

step "4. Menambah data setelah backup (presensi pertemuan ke-16 untuk 20.000 mahasiswa, penutupan pertemuan, koreksi status)"
lab_quiet kampus <<'SQL'
SET @kampus_audit_off = 1;
START TRANSACTION;
INSERT INTO presensi (nim, kode_mk, pertemuan_ke, tanggal, status)
SELECT k.nim, k.kode_mk, 16, p.tanggal, ELT(1 + CRC32(CONCAT(k.nim, k.kode_mk)) % 8, 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Hadir', 'Izin', 'Sakit', 'Alpa')
FROM krs k JOIN pertemuan p ON p.kode_mk = k.kode_mk AND p.pertemuan_ke = 16
WHERE k.periode = '2026/2027-1' ORDER BY k.id LIMIT 20000;
UPDATE pertemuan SET status = 'selesai' WHERE pertemuan_ke = 16 AND kode_mk IN (SELECT DISTINCT kode_mk FROM presensi WHERE pertemuan_ke = 16);
COMMIT;
UPDATE presensi SET status = 'Izin' WHERE pertemuan_ke = 15 AND status = 'Alpa' AND id_presensi % 25 = 0;
SQL
lab_quiet -N kampus -e "SELECT 'presensi pertemuan 16', COUNT(*) FROM presensi WHERE pertemuan_ke = 16; SELECT 'presensi total', COUNT(*) FROM presensi"

step "5. Menyimpan binary log dan mencatat kondisi sebelum bencana"
lab_quiet -e "FLUSH BINARY LOGS"
for NAME in $(lab_quiet -N -e "SHOW BINARY LOGS" | awk '{print $1}'); do
    docker cp "$LAB:/var/lib/mysql/$NAME" "$WORK/binlog/$NAME" >/dev/null
done
ls -l "$WORK/binlog" | awk 'NR>1 {print "  " $9, $5, "byte"}'
snapshot >"$WORK/sebelum-bencana.txt"
BASELINE_TIME="$(now)"
echo "kondisi sebelum bencana dicatat pada $BASELINE_TIME:"
sed 's/^/  /' "$WORK/sebelum-bencana.txt"

sleep 2

step "6. SIMULASI BENCANA: DROP TABLE presensi"
DISASTER_TIME="$(now)"
echo "waktu bencana: $DISASTER_TIME"
lab_quiet kampus -e "DROP TABLE presensi"
lab_quiet -N kampus -e "SELECT COUNT(*) FROM presensi" 2>&1 || echo "(tabel presensi sudah tidak ada, sesuai bencana yang disimulasikan)"

step "7. RECOVERY: restore backup penuh lalu PITR sampai tepat sebelum DROP TABLE"
RECOVERY_START="$(date +%s)"

echo "[7a] restore backup penuh"
RESTORE_START="$(date +%s)"
lab_quiet -e "DROP DATABASE kampus; CREATE DATABASE kampus"
gunzip -c "$WORK/lab-full.sql.gz" | lab --init-command="SET SESSION sql_log_bin=0" kampus 2>/dev/null
RESTORE_SECONDS=$(( $(date +%s) - RESTORE_START ))
echo "     selesai dalam ${RESTORE_SECONDS} detik"

echo "[7b] mencari posisi tepat sebelum DROP TABLE di binary log"
LOG_FILES="$(lab_quiet -N -e "SHOW BINARY LOGS" | awk '{print $1}' | awk -v start="$START_FILE" '$1 >= start')"
STOP_FILE=""
STOP_POS=""
for NAME in $LOG_FILES; do
    OPTS=""
    [ "$NAME" = "$START_FILE" ] && OPTS="--start-position=$START_POS"
    FOUND="$(docker exec "$LAB" sh -c "mysqlbinlog --base64-output=DECODE-ROWS -vv $OPTS /var/lib/mysql/$NAME 2>/dev/null" | awk '/^# at / {last=$3} /DROP TABLE/ && /presensi/ {print last; exit}')"
    if [ -n "$FOUND" ]; then
        STOP_FILE="$NAME"
        STOP_POS="$FOUND"
        break
    fi
done
if [ -z "$STOP_FILE" ]; then
    echo "perintah DROP TABLE tidak ditemukan di binary log" >&2
    exit 1
fi
echo "     DROP TABLE ada di $STOP_FILE, stop-position = $STOP_POS"

echo "[7c] replay binary log dari $START_FILE@$START_POS sampai $STOP_FILE@$STOP_POS"
REPLAY_START="$(date +%s)"
FILES_ARG=""
for NAME in $LOG_FILES; do
    FILES_ARG="$FILES_ARG /var/lib/mysql/$NAME"
    [ "$NAME" = "$STOP_FILE" ] && break
done
docker exec -e MYSQL_PWD="$LAB_PASSWORD" "$LAB" sh -c "mysqlbinlog --start-position=$START_POS --stop-position=$STOP_POS $FILES_ARG 2>/dev/null | mysql -uroot" 2>/dev/null
REPLAY_SECONDS=$(( $(date +%s) - REPLAY_START ))
echo "     selesai dalam ${REPLAY_SECONDS} detik"

RECOVERY_SECONDS=$(( $(date +%s) - RECOVERY_START ))

step "8. Verifikasi jumlah baris dan CHECKSUM TABLE"
snapshot >"$WORK/setelah-recovery.txt"
sed 's/^/  /' "$WORK/setelah-recovery.txt"
if diff -q "$WORK/sebelum-bencana.txt" "$WORK/setelah-recovery.txt" >/dev/null; then
    VERDICT="SAMA (jumlah baris dan checksum identik dengan sebelum bencana)"
else
    VERDICT="BERBEDA"
    diff "$WORK/sebelum-bencana.txt" "$WORK/setelah-recovery.txt" || true
fi

step "RINGKASAN"
echo "backup penuh        : $FULL_SIZE byte, ${FULL_SECONDS} detik (posisi $START_FILE@$START_POS)"
echo "kondisi dicatat     : $BASELINE_TIME"
echo "waktu bencana       : $DISASTER_TIME (DROP TABLE presensi)"
echo "restore backup penuh: ${RESTORE_SECONDS} detik"
echo "replay binary log   : ${REPLAY_SECONDS} detik"
echo "RTO aktual          : ${RECOVERY_SECONDS} detik (target ${RTO_TARGET_SECONDS} detik)"
if [ "$RECOVERY_SECONDS" -le "$RTO_TARGET_SECONDS" ]; then
    echo "RTO                 : MEMENUHI target"
else
    echo "RTO                 : MELESET dari target"
fi
echo "data setelah PITR   : $VERDICT"
echo "arsip uji           : $WORK"
