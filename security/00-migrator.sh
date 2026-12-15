#!/bin/bash
set -euo pipefail

mysql -uroot -p"$MYSQL_ROOT_PASSWORD" <<SQL
CREATE USER IF NOT EXISTS 'kampus_migrator'@'%' IDENTIFIED BY '${KAMPUS_MIGRATOR_PASSWORD}';
GRANT ALL PRIVILEGES ON kampus.* TO 'kampus_migrator'@'%';
SQL
