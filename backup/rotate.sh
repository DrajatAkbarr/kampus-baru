#!/bin/bash
set -euo pipefail
source "$(dirname "$0")/config.sh"

prune() {
    local dir="$1" days="$2" pattern="$3"
    [ -d "$dir" ] || return 0
    local newest
    newest="$(ls -t "$dir"/$pattern 2>/dev/null | head -n1 || true)"
    find "$dir" -maxdepth 1 -type f -name "$pattern" -mtime +"$days" | while read -r file; do
        [ "$file" = "$newest" ] && continue
        rm -f "$file"
        echo "dihapus: $file"
    done
}

for ROOT in "$BACKUP_ROOT" "$OFFSITE_ROOT"; do
    prune "$ROOT/full" "$KEEP_FULL_DAYS" 'kampus-*.sql.gz'
    prune "$ROOT/binlog" "$KEEP_BINLOG_DAYS" 'mysql-bin.*'
done

echo "rotasi selesai: full > ${KEEP_FULL_DAYS} hari dan binlog > ${KEEP_BINLOG_DAYS} hari dibersihkan (backup terbaru selalu disimpan)"
