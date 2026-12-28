# Sistem Presensi Kampus (Institut Nusantara)

Aplikasi presensi perkuliahan untuk Tugas Besar Sistem Basis Data. Domain sama dengan Group Assignment #1 (analisis pengaruh index terhadap query pada tabel `mahasiswa`, `mata_kuliah`, dan `presensi`). Antarmuka mengikuti gaya situs Gucci Osteria dengan palet merah dan hitam. Semua data fiktif, disimpan di **MySQL 8.4 (InnoDB)**.

## Teknologi

| Lapisan | Teknologi |
|---|---|
| Basis data | MySQL 8.4, InnoDB |
| Backend | Laravel 13 (PHP 8.3+), Eloquent dan Query Builder (prepared statements) |
| Frontend | React 19 melalui Inertia 3, Vite 8, Lenis (smooth scroll) |
| Pembuat data | Perintah Artisan `kampus:generate` |

## Dua panel, dua port

| Panel | Alamat | Untuk |
|---|---|---|
| Publik dan portal | http://localhost:8000 | pengunjung, mahasiswa, dosen |
| Admin | http://admin.localhost:8001 | admin akademik |

Panel dibedakan dari port permintaan. Hostname berbeda membuat cookie sesi kedua panel tidak saling menimpa.

## Akun demo

Semua berkata sandi `password`.

| Peran | Email | Panel | Bisa apa |
|---|---|---|---|
| admin | admin@kampus.test | admin | CRUD mahasiswa dan mata kuliah, cari dan koreksi presensi, laporan, audit |
| dosen | dosen@kampus.test | publik, `/masuk` | melihat kelas yang diampu, mengisi dan mengoreksi presensi per pertemuan |
| mahasiswa | mahasiswa@kampus.test | publik, `/masuk` | melihat rekap kehadiran per mata kuliah |

Generator juga membuat 60 akun dosen (`{nidn}@dosen.kampus.test`) dan 300 akun mahasiswa (`{nim}@mhs.kampus.test`), kata sandi sama.

## Menjalankan dengan Docker

```
docker compose up --build
```

Layanan `app` (port 8000) menjalankan migrasi lalu mengisi data lengkap secara otomatis saat pertama kali jalan (sekitar 1 sampai 2 menit untuk lebih dari 1 juta baris), `admin` di port 8001, `db` (MySQL 8.4 dengan binlog ROW) di port 3308 pada host, dan `dbsetup` yang membuat akun dan role database. Tunggu sampai `http://localhost:8000/up` menjawab 200.

Isi ulang data dari awal:

```
docker compose exec -e DB_USERNAME=kampus_migrator -e DB_PASSWORD=kampus_migrator_dev_password app php artisan kampus:generate --fresh
```

Kata sandi bawaan hanya untuk pengembangan. Ganti lewat variabel `DB_PASSWORD`, `DB_ROOT_PASSWORD`, `APP_KEY`, dan `KAMPUS_DATA_KEY`.

## Menjalankan tanpa Docker

Prasyarat: PHP 8.3+, Composer, Node 22+, dan MySQL 8.x yang sudah berjalan (`log_bin_trust_function_creators=1` agar trigger bisa dibuat).

```
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Isi `.env`: `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE=kampus`, serta `DB_USERNAME` dan `DB_PASSWORD` untuk **pengguna non-root**.

```
php artisan migrate
php artisan kampus:generate
npm run build
php artisan serve --port=8000
php artisan serve --port=8001
```

Skema lengkap tanpa Laravel ada di `database/sql/schema.sql`.

## Data

`php artisan kampus:generate` membuat data fiktif secara deterministik (seed 20260915) dengan pola yang dibuat realistis: tiap mahasiswa punya kecenderungan hadir yang berbeda, 12 mata kuliah umum diambil lintas jurusan, dan setiap mata kuliah punya 16 pertemuan mingguan (15 pertemuan pertama sudah berlangsung, pertemuan ke-16 masih terjadwal sehingga bisa diisi dosen).

| Tabel | Jumlah baris | Data | Indeks |
|---|---|---|---|
| presensi | 1.031.085 | 43,6 MB | 97,8 MB |
| krs | 68.739 | | |
| mahasiswa | 10.500 | | |
| pertemuan | 2.496 | | |
| mata_kuliah | 156 | | |
| dosen | 144 | | |
| users | 363 | | |

Distribusi status presensi: Hadir 905.623, Izin 31.457, Sakit 37.612, Alpa 56.393. Waktu generate sekitar 42 detik. Semua kunci asing valid (tidak ada presensi yatim).

Nama kolom dan indeks sengaja sama dengan GA#1 (kolom `tanggal_lahir` kini terenkripsi AES-256-CBC, lihat bagian Keamanan): `mahasiswa(nim, nama, jurusan, angkatan, kota_asal, tanggal_lahir)`, `mata_kuliah(kode_mk, nama_mk, sks, ...)`, `presensi(id_presensi, nim, kode_mk, pertemuan_ke, tanggal, status)`, serta tiga indeks `idx_presensi_mk_status`, `idx_mahasiswa_jurusan_angk_kota`, dan `idx_presensi_status_tanggal`. Kelima query GA#1 tetap bisa dijalankan; waktu pada data ini:

| Query | Baris | Waktu |
|---|---|---|
| Q1 alpa lebih dari 3 kali di MK0010 (join mahasiswa) | 66 | 14,9 ms |
| Q2 Informatika, angkatan 2024, kota Surabaya | 198 | 1,5 ms |
| Q3 status Sakit pada Oktober 2026 | 10.280 | 44,5 ms |
| Q4 satu NIM (`108072630015`) | 1 | 0,7 ms |
| Q5 NIM berawalan (`LIKE '1080726%'`) | 1.640 | 5,7 ms |

## Fitur

| Kebutuhan tugas | Lokasi |
|---|---|
| Login dengan beberapa peran | `/masuk` (mahasiswa dan dosen), `/masuk` di port 8001 (admin) |
| CRUD pada lebih dari 2 tabel | admin: `/mahasiswa`, `/mata-kuliah`, koreksi status di `/presensi` |
| Pencarian, filter, dan paginasi pada tabel besar | admin `/presensi` (1 juta baris: awalan NIM, mata kuliah, status, rentang tanggal) |
| Transaksi yang mengubah beberapa tabel | dosen menyimpan presensi: upsert `presensi`, ubah `pertemuan.status`, catat `audit_logs` dalam satu `DB::transaction` |
| Halaman laporan agregat | admin `/laporan` (kehadiran per prodi, mata kuliah dengan alpa terbanyak, mahasiswa alpa lebih dari 3 kali, status per bulan) |
| Diagram arsitektur dan ERD | di bawah, sumber di `docs/` |

Paginasi tabel presensi memakai `simplePaginate` agar tidak menjalankan `COUNT(*)` pada 1 juta baris.

## Skema dan batasan

`database/sql/schema.sql` berisi 8 tabel domain, 3 view, dan 7 trigger audit, dengan PK, FK, `NOT NULL`, `UNIQUE`, dan `CHECK` (SKS, semester, pertemuan 1 sampai 16, angkatan, dan lainnya). Tabel bawaan Laravel (`sessions`, `cache`, `jobs`, `migrations`) dibuat oleh `php artisan migrate`.

```mermaid
erDiagram
    dosen ||--o{ mata_kuliah : "mengampu"
    dosen |o--o| users : "akun dosen"
    mahasiswa |o--o| users : "akun mahasiswa"
    mahasiswa ||--o{ krs : "mengambil"
    mata_kuliah ||--o{ krs : "diambil dalam"
    mata_kuliah ||--o{ pertemuan : "terdiri dari"
    mahasiswa ||--o{ presensi : "dicatat hadir"
    mata_kuliah ||--o{ presensi : "dicatat pada"

    dosen {
        bigint id PK
        char nidn UK
        varchar nama
        varchar prodi
    }
    mahasiswa {
        char nim PK
        varchar nama
        varchar jurusan
        smallint angkatan
        varchar kota_asal
        varbinary tanggal_lahir
    }
    mata_kuliah {
        char kode_mk PK
        varchar nama_mk
        tinyint sks
        varchar prodi
        bigint dosen_id FK
        tinyint semester
    }
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        enum role "admin, dosen, mahasiswa"
        char nim FK
        bigint dosen_id FK
    }
    krs {
        bigint id PK
        char nim FK
        char kode_mk FK
        varchar periode
    }
    pertemuan {
        bigint id PK
        char kode_mk FK
        tinyint pertemuan_ke
        date tanggal
        varchar topik
        enum status "dijadwalkan, selesai"
    }
    presensi {
        bigint id_presensi PK
        char nim FK
        char kode_mk FK
        tinyint pertemuan_ke
        date tanggal
        enum status "Hadir, Izin, Sakit, Alpa"
    }
    audit_logs {
        bigint id PK
        timestamp occurred_at
        bigint actor_user_id
        varchar db_user
        varchar action
        varchar table_name
        varchar record_id
        json old_values
        json new_values
    }
```

```mermaid
flowchart LR
    subgraph Klien
        B1["Browser mahasiswa dan dosen<br/>localhost:8000"]
        B2["Browser admin<br/>admin.localhost:8001"]
    end
    subgraph Aplikasi["Aplikasi Laravel 13 + Inertia + React"]
        P["Panel publik dan portal<br/>routes/public.php"]
        A["Panel admin<br/>routes/admin.php"]
        M["Middleware<br/>auth, role, throttle"]
        C["Controller + Eloquent / Query Builder<br/>(prepared statements)"]
    end
    subgraph Data["MySQL 8.4 InnoDB"]
        D[("kampus<br/>dosen, mahasiswa, mata_kuliah, users,<br/>krs, pertemuan, presensi, audit_logs")]
    end
    G["Artisan kampus:generate<br/>lebih dari 1 juta baris presensi"]
    B1 --> P --> M
    B2 --> A --> M
    M --> C
    C -->|"user kampus_app (bukan root)"| D
    G --> D
```

Sumber diagram (Mermaid) ada di `docs/erd.mmd` dan `docs/architecture.mmd`.

## Uji beban (Apache JMeter)

Semua berkas ada di `jmeter/`. JMeter dijalankan non-GUI terhadap backend (HTTP), bukan terhadap tampilan browser.

| Skenario | Isi | Bobot thread |
|---|---|---|
| S1 Login | halaman masuk, login mahasiswa, rekap kehadiran, keluar | 10% |
| S2 Cari dan filter | admin: cari presensi (awalan NIM, mata kuliah, status, halaman), cari mahasiswa, daftar mata kuliah | 60% |
| S3 Laporan | halaman laporan dengan mata kuliah berbeda | 10% |
| S4 Tulis | login dosen, lihat kelas, simpan presensi pertemuan ke-16 (transaksi multi tabel) | 20% |

Komposisi mengikuti perilaku nyata: kebanyakan pengguna membaca dan mencari, sedikit membuka laporan, sebagian dosen mengisi presensi. Think time acak 1 sampai 3 detik. Parameter dibaca dari CSV yang dibuat dari tabel besar oleh `jmeter/prepare.sh`. Token CSRF diambil dari cookie `XSRF-TOKEN`. Setiap request punya assertion kode 200 dan isi halaman.

Rencana uji siap pakai ada di `jmeter/rencana-uji.jmx` (profil 25 thread, ramp-up 30 detik, durasi 150 detik) beserta data contohnya di `jmeter/contoh-data/`. Bisa dibuka di JMeter GUI untuk dilihat, dan dijalankan non-GUI tanpa skrip:

```
KAMPUS_THROTTLE_LOGIN=100000 KAMPUS_THROTTLE_CHECKOUT=100000 docker compose up -d
jmeter -n -t jmeter/rencana-uji.jmx -l hasil.jtl -e -o laporan -JCookieManager.save.cookies=true
```

Batas request dilonggarkan lewat variabel di baris pertama agar login berulang dari satu alamat tidak ditolak (bawaan 10 per menit). Parameter `-Jpublic_port`, `-Jadmin_port`, `-Jpublic_host`, `-Jadmin_host`, dan `-Jdata_dir` bisa diganti. Jalankan dari folder `kampus-baru` supaya jalur data contoh ditemukan.

Untuk membuat data uji dari tabel yang sebenarnya, membuat rencana dengan jumlah thread lain, atau menjalankan semua profil sekaligus (dengan pemantauan MySQL dan pembersihan otomatis), pakai skrip:

```
./jmeter/run.sh smoke
./jmeter/run.sh load
./jmeter/run.sh stress
```

`stress` menaikkan beban 10, 25, 50, dan 100 thread. Tahap lain bisa diatur dengan `STRESS_STEPS="10 50 200" ./jmeter/run.sh stress`. Skrip melonggarkan batas request hanya selama uji, memantau MySQL (koneksi, row lock, slow query log, CPU dan RAM container), lalu menghapus presensi uji dan mengembalikan status pertemuan. Hasil tiap tahap ada di `jmeter/results/`. Ringkasan per transaksi: `python3 jmeter/summarize.py <hasil.jtl>`.

Kebutuhan: JMeter 5.6.x (`JMETER_HOME`, bawaan `~/tools/apache-jmeter-5.6.3`) dan Docker yang berjalan. Pengguna Windows: ikuti `PANDUAN-JMETER-WINDOWS.md` (di folder induk) dan jalankan lewat WSL2.

### Kriteria lulus

| Kelompok halaman | Kriteria |
|---|---|
| Portal mahasiswa dan dosen (login, rekap, isi presensi) | p95 di bawah 2 detik, error di bawah 1% |
| Halaman admin berat (cari presensi, laporan agregasi) | p95 di bawah 3 detik, error di bawah 1% |

### Optimisasi yang dilakukan

Laporan awalnya memindai 1 juta baris empat kali (sekitar 2,6 detik per halaman, p95 sekitar 5 detik pada 8 thread). Sekarang agregasi dibaca dari indeks penutup `idx_presensi_mk_status` dan `idx_presensi_status_tanggal`, hasil global di-cache 5 menit, dan hanya daftar mahasiswa alpa per mata kuliah yang dihitung tiap permintaan (sekitar 12 ms).

Hasil `./jmeter/run.sh stress` pada Docker (laptop Intel i5-1038NG7, 8 core, 16 GB RAM; JMeter dan server di mesin yang sama, jadi angka cenderung konservatif; 150 detik per tahap, think time 1 sampai 3 detik, error 0% di semua tahap):

| Thread | Login mahasiswa p95 | Cari presensi (1 juta baris) p95 | Laporan p95 | Simpan presensi p95 | Transaksi/detik |
|---|---|---|---|---|---|
| 10 | 0,79 dtk | 0,10 dtk | 0,08 dtk | 0,56 dtk | 10,3 |
| 25 | 1,46 dtk | 0,32 dtk | 0,31 dtk | 0,76 dtk | 24,2 |
| 50 | 2,82 dtk | 1,05 dtk | 1,08 dtk | 2,61 dtk | 40,8 |
| 100 | 8,06 dtk | 5,79 dtk | 5,92 dtk | 6,99 dtk | 37,9 |

Pengguna maksimum yang masih memenuhi kriteria: sekitar 25 thread untuk portal mahasiswa dan dosen (p95 di bawah 2 detik), dan sekitar 50 thread untuk halaman admin (p95 di bawah 3 detik). Pada 50 thread login dan penyimpanan presensi mulai melewati batas 2 detik, dan pada 100 thread throughput jenuh di sekitar 40 transaksi per detik. Penyebab utama login lambat adalah bcrypt 12 ronde yang memakai CPU. Slow query log hanya mencatat 0 sampai 1 query lambat per tahap (lebih dari 1 detik).

Sebelum optimisasi, halaman laporan memindai 1 juta baris empat kali (sekitar 2,6 detik per halaman, p95 sekitar 5 detik pada 8 thread). Sekarang agregasi dibaca dari indeks penutup `idx_presensi_mk_status` dan `idx_presensi_status_tanggal`, hasil global di-cache 5 menit, dan hanya daftar mahasiswa alpa per mata kuliah yang dihitung tiap permintaan (sekitar 12 ms).

## Backup dan recovery

Skrip ada di `backup/`. Binary log di MySQL Docker aktif (`log_bin=ON`, `binlog_format=ROW`).

**Target:** RPO 1 jam (binlog disalin tiap jam) dan RTO 15 menit.

| Hari dan jam | Jenis | Mode | Isi | Lokasi |
|---|---|---|---|---|
| Minggu 01:00 | Full | Hot (`mysqldump --single-transaction --routines --triggers`) | seluruh database `kampus` | lokal `~/kampus-backup/full` dan offsite `~/kampus-backup-offsite/full` |
| Setiap jam | Incremental | Hot (salin binary log setelah `FLUSH BINARY LOGS`) | perubahan sejak backup sebelumnya | lokal `~/kampus-backup/binlog` dan offsite |
| Setiap hari 03:30 | Rotasi | | hapus full dan binlog lebih tua dari 14 hari | lokal dan offsite |

Aturan 3-2-1: data hidup di volume Docker, salinan lokal, dan salinan offsite. Arahkan `OFFSITE_ROOT` ke drive eksternal atau folder cloud agar benar-benar berbeda media dan lokasi.

```
./backup/full-backup.sh
./backup/binlog-backup.sh
./backup/rotate.sh
./backup/pitr-demo.sh
```

Contoh jadwal cron ada di `backup/crontab.example`. Setiap backup dicatat (waktu, ukuran, durasi, SHA-256) di `~/kampus-backup/backup-log.csv`.

`pitr-demo.sh` menjalankan skenario di container terpisah (`kampus-lab`) sehingga database utama tidak tersentuh: restore backup penuh, tambah presensi pertemuan ke-16 untuk 20.000 mahasiswa dan koreksi status, catat checksum, `DROP TABLE presensi`, restore backup penuh, replay binary log dengan `mysqlbinlog --start-position` dan `--stop-position` tepat sebelum `DROP`, lalu bandingkan jumlah baris dan `CHECKSUM TABLE`. Transkrip dan arsip hasil ada di `~/kampus-backup/pitr-demo-*`.

Hasil uji pada 1.031.085 baris presensi:

| Hasil | Nilai |
|---|---|
| Full backup | 6 MB (gzip), 3 detik |
| Restore backup penuh | 21 detik |
| Replay binlog (20.000 presensi baru dan koreksi status) | di bawah 1 detik |
| RTO aktual | 22 detik (target 900 detik) |
| Jumlah baris dan `CHECKSUM TABLE` setelah PITR | identik dengan sebelum bencana (presensi 1.051.085 baris) |

Uji ulang: RTO 68 detik (21 Desember 2026) dan 38 detik (26 Desember 2026), data identik. Transkrip ada di [docs/bukti](docs/bukti).

Image resmi `mysql:8.4` tidak membawa `mysqlbinlog`, jadi skrip mengekstraknya dari paket klien MySQL 8.4 resmi di dalam container uji (perlu internet).

## Keamanan

Skrip dan bukti ada di `security/`. Akun dan role dibuat otomatis oleh `docker compose up` (layanan `dbsetup`).

**Analisis ancaman (CIA)**

| Aspek | Ancaman | Penanggulangan |
|---|---|---|
| Confidentiality | Kebocoran hash kata sandi dan data pribadi (kota asal, tanggal lahir) lewat SQL injection | prepared statement dan validasi input, akun aplikasi tanpa akses ke `mysql.*`, kata sandi bcrypt, view tanpa kolom pribadi |
| Confidentiality | Pembaca database (backup, dump, atau akun yang lolos hak akses) melihat tanggal lahir mahasiswa | kolom `tanggal_lahir` disimpan terenkripsi AES-256-CBC dengan IV acak per baris, kunci dari `KAMPUS_DATA_KEY` |
| Confidentiality | Staf atau pimpinan membaca kolom yang bukan haknya | RBAC dengan hak per kolom dan view |
| Integrity | Akun aplikasi yang diretas menghapus atau merusak data presensi | `kampus_app` tanpa DDL dan tanpa `DELETE` pada `presensi`, `CHECK` constraint, tabel `audit_logs` lewat trigger |
| Availability | Data hilang karena salah hapus atau kerusakan disk | backup penuh dan binlog, PITR, throttle login dan penyimpanan presensi |

**Enkripsi kolom:** `mahasiswa.tanggal_lahir` bertipe `VARBINARY(48)` berisi 16 byte IV acak diikuti hasil AES-256-CBC. Kunci diturunkan dengan `SHA2(KAMPUS_DATA_KEY, 256)` dan tidak disimpan di database. Aplikasi mengenkripsi dan mendekripsi lewat `app/Support/ColumnCipher.php` dan cast `app/Casts/EncryptedDate.php`; migrasi `2026_12_19_100000_encrypt_mahasiswa_tanggal_lahir.php` mengubah data yang sudah ada dengan `AES_ENCRYPT` MySQL. Format keduanya kompatibel, sehingga hasil enkripsi aplikasi bisa dibaca `AES_DECRYPT` di MySQL (server dijalankan dengan `--block-encryption-mode=aes-256-cbc`). Ganti kunci lewat `KAMPUS_DATA_KEY`; kunci yang hilang berarti kolom tidak dapat dibaca lagi. Kata sandi akun memakai bcrypt 12 ronde, dan cookie sesi dienkripsi Laravel (AES-256-CBC).

**Akun database (least privilege):** aplikasi tidak memakai `root`.

| Akun | Role | Dipakai untuk |
|---|---|---|
| `kampus_app` | `kampus_app_role` | aplikasi saat berjalan: DML terbatas, tanpa DDL |
| `kampus_migrator` | (ALL pada `kampus.*`) | hanya `artisan migrate` dan generator data |
| `ops_operator` | `kampus_staff_role` | staf akademik: baca presensi, ubah kolom `status` saja |
| `ops_manager` | `kampus_manager_role` | pimpinan: view rekap, kolom mata kuliah terpilih, dan baca `audit_logs`; hak atas `v_presensi_harian` diberikan dengan `WITH GRANT OPTION` |

Pembuatan role: `CREATE ROLE`, `GRANT ... TO role`, lalu `GRANT role TO user` (lihat `security/apply.sh`). Ganti kata sandi bawaan lewat variabel `KAMPUS_OPS_OPERATOR_PASSWORD`, `KAMPUS_OPS_MANAGER_PASSWORD`, `KAMPUS_MIGRATOR_PASSWORD`, dan `DB_PASSWORD`.

**View:** `v_mahasiswa_ringkas` (tanpa kota asal dan tanggal lahir), `v_rekap_kehadiran` (rekap per mahasiswa dan mata kuliah), `v_presensi_harian` (ringkasan harian).

**Pembuktian dua arah:** `./security/test-rbac.sh` menjalankan 33 pengujian (hak yang benar berhasil, yang salah ditolak dengan pesan error MySQL), skenario `WITH GRANT OPTION` (manajer meneruskan lalu mencabut hak view), skenario `REVOKE` lalu `GRANT` ulang, dan mencetak daftar subject-access-object. Hasil terakhir tersimpan di `security/bukti-rbac.txt` (33 sesuai, 0 tidak sesuai). JMeter dijalankan dengan akun `kampus_app` yang terbatas dan tanpa error.

**SQL injection:** `docker compose exec -T app php < security/sqli-demo.php` menjalankan pencarian mahasiswa versi rentan (string digabung) dan versi aman (prepared statement dan validasi). Payload `UNION` membocorkan email dan hash admin pada versi rentan dan menghasilkan nol baris pada versi aman; keluaran tersimpan di `security/bukti-sqli.txt`. Aplikasi sebenarnya memakai query builder dengan binding di semua tempat yang menerima input.

**Audit:** tabel `audit_logs` diisi trigger MySQL (ubah atau hapus presensi, mahasiswa, ubah mata kuliah, pertemuan, akun) dengan pengguna database asli (`USER()`), serta oleh aplikasi untuk login, login gagal, dan penyimpanan presensi oleh dosen. Admin bisa melihatnya di `/audit`.

## Status

Selesai: aplikasi (publik, portal, admin), data lebih dari 1 juta baris, skema, ERD, arsitektur, uji beban JMeter, backup dan PITR, serta keamanan, semuanya sudah dijalankan pada Docker.

Belum dikerjakan: commit Git, laporan, video, dan slide.

## Catatan gambar

Foto kampus diambil dari situs resmi kampus dan dipakai khusus untuk tugas kuliah (sumber di `public/images/campus/CREDITS.json`). Nama institusi "Institut Nusantara" adalah nama fiktif pengganti. Semua nama dosen dan mahasiswa fiktif.
