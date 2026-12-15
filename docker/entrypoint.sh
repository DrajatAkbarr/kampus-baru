#!/bin/sh
set -e

until php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: 3306).";dbname=".getenv("DB_DATABASE"), getenv("RUN_MIGRATIONS") === "1" ? getenv("DB_MIGRATE_USERNAME") : getenv("DB_USERNAME"), getenv("RUN_MIGRATIONS") === "1" ? getenv("DB_MIGRATE_PASSWORD") : getenv("DB_PASSWORD")); } catch (Exception $e) { exit(1); }' 2>/dev/null; do
    echo "menunggu database..."
    sleep 2
done

if [ "$RUN_MIGRATIONS" = "1" ]; then
    php artisan migrate --force --database=migrator
    if [ "$(DB_USERNAME="$DB_MIGRATE_USERNAME" DB_PASSWORD="$DB_MIGRATE_PASSWORD" php artisan tinker --execute='echo DB::table("mahasiswa")->count();' 2>/dev/null | tail -n1)" = "0" ]; then
        DB_USERNAME="$DB_MIGRATE_USERNAME" DB_PASSWORD="$DB_MIGRATE_PASSWORD" php artisan kampus:generate
    fi
fi

php artisan config:clear >/dev/null 2>&1 || true

exec "$@"
