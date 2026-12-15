#!/bin/bash
set -e
PROFILE="${1:-load}"
cd "$(dirname "$0")/.."
ROOT="$(pwd)"
JMETER="${JMETER_HOME:-$HOME/tools/apache-jmeter-5.6.3}/bin/jmeter"
[ -x "$JMETER" ] || { echo "JMeter tidak ditemukan di $JMETER. Pasang JMeter 5.6.3 atau atur JMETER_HOME."; exit 1; }
PUBLIC_PORT="${PUBLIC_PORT:-8000}"
ADMIN_PORT="${ADMIN_PORT:-8001}"
STAMP="$(date +%Y%m%d-%H%M%S)"
BASE="$ROOT/jmeter/results/$PROFILE-$STAMP"
mkdir -p "$BASE"

case "$PROFILE" in
    smoke) STEPS="5"; RAMP=5; DURATION=40 ;;
    load) STEPS="${LOAD_THREADS:-25}"; RAMP=30; DURATION=180 ;;
    stress) STEPS="${STRESS_STEPS:-10 25 50 100}"; RAMP=30; DURATION=150 ;;
    *) echo "profil: smoke | load | stress"; exit 1 ;;
esac

export KAMPUS_THROTTLE_LOGIN=1000000 KAMPUS_THROTTLE_CHECKOUT=1000000
docker compose up -d >/dev/null 2>&1
until [ "$(curl -s -o /dev/null -w '%{http_code}' http://localhost:${PUBLIC_PORT}/up)" = 200 ]; do sleep 2; done

./jmeter/prepare.sh >"$BASE/prepare.log" 2>&1

{
    echo "waktu: $(date)"
    if [ "$(uname)" = "Darwin" ]; then
        echo "mesin: $(sysctl -n machdep.cpu.brand_string), $(sysctl -n hw.ncpu) core, $(( $(sysctl -n hw.memsize) / 1073741824 )) GB RAM"
    else
        echo "mesin: $(grep -m1 'model name' /proc/cpuinfo | cut -d: -f2 | xargs), $(nproc) core, $(( $(grep MemTotal /proc/meminfo | tr -s ' ' | cut -d' ' -f2) / 1048576 )) GB RAM"
    fi
    echo "docker: $(docker info --format 'cpu={{.NCPU}} ram={{.MemTotal}}')"
    echo "mysql: $(docker compose exec -T db mysql --version | tr -s ' ')"
    echo "jmeter: $("$JMETER" --version 2>&1 | grep -oE '[0-9]+\.[0-9]+\.[0-9]+' | head -1)"
    echo "java: $(java -version 2>&1 | head -1)"
    echo "php workers: $(docker compose exec -T app printenv PHP_CLI_SERVER_WORKERS)"
    echo "profil: $PROFILE, langkah thread: $STEPS, ramp-up: ${RAMP}s, durasi: ${DURATION}s"
    docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -e "SELECT @@innodb_buffer_pool_size/1048576 AS buffer_pool_mb, @@max_connections AS max_connections" 2>/dev/null'
} >"$BASE/lingkungan.txt"

docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -e "SET GLOBAL slow_query_log=ON; SET GLOBAL long_query_time=1; SET GLOBAL log_slow_extra=ON" 2>/dev/null'

for THREADS in $STEPS; do
    STEP="$BASE/t$THREADS"
    mkdir -p "$STEP"
    python3 -I jmeter/build_plan.py --threads "$THREADS" --ramp "$RAMP" --duration "$DURATION" --label "$PROFILE $THREADS thread" --out "$STEP/plan.jmx" >"$STEP/komposisi.txt"
    ./jmeter/monitor.sh "$STEP/mysql-status.csv" 5 &
    MONITOR=$!
    SLOW_BEFORE=$(docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -N -e "SHOW GLOBAL STATUS LIKE \"Slow_queries\"" 2>/dev/null' | awk '{print $2}')
    "$JMETER" -n -t "$STEP/plan.jmx" -l "$STEP/hasil.jtl" -e -o "$STEP/laporan" -Jdata_dir="$ROOT/jmeter/data" -Jpublic_port="$PUBLIC_PORT" -Jadmin_port="$ADMIN_PORT" -JCookieManager.save.cookies=true -Jjmeter.save.saveservice.output_format=csv -Jjmeter.save.saveservice.response_data.on_error=true $JMETER_EXTRA >"$STEP/jmeter.log" 2>&1 || true
    kill "$MONITOR" 2>/dev/null || true
    wait "$MONITOR" 2>/dev/null || true
    SLOW_AFTER=$(docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" -N -e "SHOW GLOBAL STATUS LIKE \"Slow_queries\"" 2>/dev/null' | awk '{print $2}')
    echo "slow_queries_selama_uji: $((SLOW_AFTER - SLOW_BEFORE))" >"$STEP/slow-queries.txt"
    echo "selesai: $THREADS thread"
done

./jmeter/cleanup.sh >"$BASE/cleanup.log" 2>&1
unset KAMPUS_THROTTLE_LOGIN KAMPUS_THROTTLE_CHECKOUT
docker compose up -d >/dev/null 2>&1
echo "hasil di $BASE"
