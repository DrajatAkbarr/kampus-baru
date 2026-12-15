#!/bin/bash
OUT="$1"
INTERVAL="${2:-5}"
cd "$(dirname "$0")/.."

echo "waktu,threads_connected,threads_running,max_used_connections,row_lock_waits,row_lock_time_ms,slow_queries,questions,db_cpu_persen,db_mem,app_cpu_persen,app_mem" >"$OUT"

while true; do
    STATUS=$(docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -N -B -e "SHOW GLOBAL STATUS WHERE Variable_name IN (\"Threads_connected\",\"Threads_running\",\"Max_used_connections\",\"Innodb_row_lock_waits\",\"Innodb_row_lock_time\",\"Slow_queries\",\"Questions\")" 2>/dev/null' | sort | awk '{v[$1]=$2} END {printf "%s,%s,%s,%s,%s,%s,%s", v["Threads_connected"], v["Threads_running"], v["Max_used_connections"], v["Innodb_row_lock_waits"], v["Innodb_row_lock_time"], v["Slow_queries"], v["Questions"]}')
    STATS=$(docker stats --no-stream --format '{{.Name}},{{.CPUPerc}},{{.MemUsage}}' 2>/dev/null | awk -F, '
        $1 ~ /-db-/ {dbc=$2; split($3, a, " / "); dbm=a[1]}
        $1 ~ /-app-/ {apc=$2; split($3, b, " / "); apm=b[1]}
        END {gsub("%", "", dbc); gsub("%", "", apc); printf "%s,%s,%s,%s", dbc, dbm, apc, apm}')
    echo "$(date +%H:%M:%S),$STATUS,$STATS" >>"$OUT"
    sleep "$INTERVAL"
done
