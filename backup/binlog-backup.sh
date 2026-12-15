#!/bin/bash
set -euo pipefail
source "$(dirname "$0")/config.sh"

mkdir -p "$BACKUP_ROOT/binlog" "$OFFSITE_ROOT/binlog"
START="$(date +%s)"

db_exec 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -e "FLUSH BINARY LOGS" 2>/dev/null'

LOGS="$(db_exec 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -N -B -e "SHOW BINARY LOGS" 2>/dev/null' | awk '{print $1}')"
ACTIVE="$(echo "$LOGS" | tail -n1)"
COPIED=0

for NAME in $LOGS; do
    [ "$NAME" = "$ACTIVE" ] && continue
    [ -f "$BACKUP_ROOT/binlog/$NAME" ] && continue
    docker compose -f "$COMPOSE_FILE" cp "$DB_SERVICE:/var/lib/mysql/$NAME" "$BACKUP_ROOT/binlog/$NAME" >/dev/null
    cp "$BACKUP_ROOT/binlog/$NAME" "$OFFSITE_ROOT/binlog/"
    SIZE="$(stat -f%z "$BACKUP_ROOT/binlog/$NAME" 2>/dev/null || stat -c%s "$BACKUP_ROOT/binlog/$NAME")"
    SUM="$(sha256_of "$BACKUP_ROOT/binlog/$NAME")"
    record "$(date '+%Y-%m-%d %H:%M:%S'),binlog,$NAME,$SIZE,0,$SUM"
    COPIED=$((COPIED + 1))
done

echo "binlog disalin: $COPIED berkas, durasi $(( $(date +%s) - START )) detik, binlog aktif: $ACTIVE"
