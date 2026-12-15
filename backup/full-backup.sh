#!/bin/bash
set -euo pipefail
source "$(dirname "$0")/config.sh"

mkdir -p "$BACKUP_ROOT/full" "$OFFSITE_ROOT/full"
STAMP="$(date +%Y%m%d-%H%M%S)"
FILE="$BACKUP_ROOT/full/kampus-$STAMP.sql.gz"
START="$(date +%s)"

db_exec 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" --single-transaction --routines --triggers --events --source-data=2 --set-gtid-purged=OFF kampus 2>/dev/null' | gzip -6 >"$FILE"

SIZE="$(stat -f%z "$FILE" 2>/dev/null || stat -c%s "$FILE")"
if [ "$SIZE" -lt 1024 ]; then
    echo "backup gagal: berkas terlalu kecil ($SIZE byte)" >&2
    rm -f "$FILE"
    exit 1
fi

gzip -t "$FILE"
SUM="$(sha256_of "$FILE")"
cp "$FILE" "$OFFSITE_ROOT/full/"
DURATION=$(( $(date +%s) - START ))

record "$(date '+%Y-%m-%d %H:%M:%S'),full,$(basename "$FILE"),$SIZE,$DURATION,$SUM"
echo "full backup: $FILE"
echo "ukuran: $SIZE byte ($(( SIZE / 1048576 )) MB), durasi: ${DURATION} detik"
echo "posisi binlog: $(gunzip -c "$FILE" 2>/dev/null | head -40 | grep -m1 'CHANGE REPLICATION SOURCE TO' || true)"
