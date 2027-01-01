# Keamanan Basis Data

Ringkasan penerapan keamanan pada Sistem Presensi Kampus.

## Tiga akun database (RBAC)

| Akun | Role | Hak akses |
|---|---|---|
| `kampus_app` | `kampus_app_role` | Baca/tulis terbatas untuk aplikasi, tanpa `DROP` |
| `ops_operator` | `kampus_staff_role` | Baca presensi, ubah kolom `status` saja |
| `ops_manager` | `kampus_manager_role` | Baca view rekap dan `audit_logs` |

Prinsipnya *least privilege*: setiap akun hanya memperoleh hak yang dibutuhkan.
Akun dan hak dibuat oleh `security/apply.sh`.

Kata sandi bawaan untuk pengembangan dapat diganti lewat variabel lingkungan:

| Variabel | Bawaan |
|---|---|
| `DB_PASSWORD` | `kampus_dev_password` |
| `KAMPUS_OPS_OPERATOR_PASSWORD` | `operator123` |
| `KAMPUS_OPS_MANAGER_PASSWORD` | `manager123` |

## Pembatasan role di aplikasi

- Kolom `users.role` bernilai `admin`, `dosen`, atau `mahasiswa`.
- Middleware `App\Http\Middleware\EnsureRole` membandingkan role pengguna
  dengan daftar yang diizinkan pada rute; jika tidak cocok hasilnya 403.
- `routes/public.php` memakai `role:mahasiswa,dosen`, `routes/admin.php` memakai `role:admin`.
- Panel admin (port 8001) dan portal (port 8000) dipisah oleh `App\Support\Panel`.
- Tes otomatis: `tests/Unit/EnsureRoleTest.php` dan `tests/Unit/PanelTest.php`.

## Cara menguji

Pembuktian hak akses database (33 pengujian):

```
./security/test-rbac.sh
```

Tes role aplikasi:

```
docker compose exec app php vendor/bin/phpunit tests/Unit
```

Bukti hasil uji tersimpan di `security/bukti-rbac.txt` dan `security/bukti-sqli.txt`.

## Lapisan lain

- Kolom `mahasiswa.tanggal_lahir` dienkripsi AES-256-CBC, kunci di `KAMPUS_DATA_KEY`.
- Kata sandi pengguna di-hash dengan bcrypt.
- Query memakai prepared statement untuk mencegah SQL Injection.
- Perubahan data dicatat oleh trigger ke tabel `audit_logs`.

## Keterbatasan yang diketahui

- Trigger audit dapat dilewati oleh sesi yang mengatur `@kampus_audit_off`
  (dipakai `jmeter/cleanup.sh` untuk membersihkan data uji).
- Kata sandi bawaan hanya untuk pengembangan dan harus diganti di produksi.
- Koneksi aplikasi ke database belum memakai TLS (semua berjalan di localhost).
- Kunci enkripsi `KAMPUS_DATA_KEY` sebaiknya dipindah ke penyimpanan rahasia dan dirotasi berkala.