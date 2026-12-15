ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
COMPOSE_FILE="${COMPOSE_FILE:-$ROOT_DIR/docker-compose.yml}"
DB_SERVICE="${DB_SERVICE:-db}"
BACKUP_ROOT="${BACKUP_ROOT:-$HOME/kampus-backup}"
OFFSITE_ROOT="${OFFSITE_ROOT:-$HOME/kampus-backup-offsite}"
KEEP_FULL_DAYS="${KEEP_FULL_DAYS:-14}"
KEEP_BINLOG_DAYS="${KEEP_BINLOG_DAYS:-14}"
LOG_FILE="$BACKUP_ROOT/backup-log.csv"

db_exec() {
    docker compose -f "$COMPOSE_FILE" exec -T "$DB_SERVICE" sh -c "$1"
}

record() {
    mkdir -p "$BACKUP_ROOT"
    [ -f "$LOG_FILE" ] || echo "waktu,jenis,berkas,ukuran_byte,durasi_detik,sha256" >"$LOG_FILE"
    echo "$1" >>"$LOG_FILE"
}

sha256_of() {
    if command -v sha256sum >/dev/null 2>&1; then
        sha256sum "$1" | cut -d" " -f1
    else
        shasum -a 256 "$1" | cut -d" " -f1
    fi
}
