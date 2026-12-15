#!/bin/bash
set -e
cd "$(dirname "$0")/.."
mkdir -p jmeter/data jmeter/results
PERIODE="2026/2027-1"

sql() {
    docker compose exec -T db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" kampus -N -B 2>/dev/null'
}

echo "SELECT CONCAT(u.email, ',', (SELECT k.kode_mk FROM krs k WHERE k.nim = u.nim AND k.periode = '$PERIODE' ORDER BY k.id LIMIT 1)) FROM users u WHERE u.email LIKE '%@mhs.kampus.test' ORDER BY RAND()" | sql >jmeter/data/mahasiswa_login.csv

echo "SELECT CONCAT(IF(RAND() < 0.4, '', IF(RAND() < 0.5, LEFT(a.nim, 8), a.nim)), ',', IF(RAND() < 0.4, '', b.kode_mk), ',', IF(RAND() < 0.4, '', ELT(1 + FLOOR(RAND() * 4), 'Hadir', 'Izin', 'Sakit', 'Alpa')), ',', 1 + FLOOR(RAND() * 5)) FROM (SELECT nim, ROW_NUMBER() OVER (ORDER BY RAND()) rn FROM mahasiswa) a JOIN (SELECT kode_mk, ROW_NUMBER() OVER (ORDER BY RAND()) rn FROM mata_kuliah) b ON b.rn = a.rn % (SELECT COUNT(*) FROM mata_kuliah) + 1 ORDER BY RAND() LIMIT 3000" | sql >jmeter/data/presensi_search.csv

echo "SELECT CONCAT(IF(RAND() < 0.5, SUBSTRING_INDEX(nama, ' ', 1), SUBSTRING_INDEX(nama, ' ', -1)), ',', IF(RAND() < 0.5, '', jurusan), ',', IF(RAND() < 0.5, '', angkatan), ',', 1 + FLOOR(RAND() * 3)) FROM mahasiswa ORDER BY RAND() LIMIT 3000" | sql >jmeter/data/mahasiswa_search.csv

echo "SELECT kode_mk FROM mata_kuliah ORDER BY RAND()" | sql >jmeter/data/report_mk.csv

echo "SELECT x.email, x.kode_mk, GROUP_CONCAT(x.nim ORDER BY x.rn SEPARATOR ',') FROM (SELECT u.email, mk.kode_mk, k.nim, ROW_NUMBER() OVER (PARTITION BY u.email, mk.kode_mk ORDER BY RAND()) rn FROM users u JOIN mata_kuliah mk ON mk.dosen_id = u.dosen_id JOIN krs k ON k.kode_mk = mk.kode_mk AND k.periode = '$PERIODE' WHERE u.email LIKE '%@dosen.kampus.test') x WHERE x.rn <= 5 GROUP BY x.email, x.kode_mk ORDER BY RAND()" | sql | tr '\t' ',' | awk -F, 'BEGIN { srand(); split("Hadir Hadir Hadir Hadir Hadir Hadir Izin Sakit Alpa Hadir", s, " ") } NF == 7 { line = $0; for (i = 1; i <= 5; i++) line = line "," s[int(rand() * 10) + 1]; print line }' >jmeter/data/dosen_tulis.csv

wc -l jmeter/data/*.csv

if [ ! -f jmeter/data/presensi_max_id.txt ]; then
    echo "SELECT MAX(id_presensi) FROM presensi" | sql >jmeter/data/presensi_max_id.txt
    echo "SELECT COALESCE(MAX(id), 0) FROM audit_logs" | sql >jmeter/data/audit_max_id.txt
fi
echo "persiapan selesai"
