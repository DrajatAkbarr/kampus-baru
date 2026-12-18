<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class KampusData
{
    public const PERIODE = '2026/2027-1';

    public const SEMESTER_START = '2026-09-07';

    public const PERTEMUAN = 16;

    public const PERTEMUAN_SELESAI = 15;

    private const JURUSAN = [
        'Informatika' => [30, 3],
        'Sistem Informasi' => [20, 1],
        'Teknik Elektro' => [15, 2],
        'Teknik Industri' => [12, 4],
        'Manajemen Bisnis' => [13, 5],
        'Desain Komunikasi Visual' => [10, 6],
    ];

    private const ANGKATAN = [2022 => 12, 2023 => 22, 2024 => 26, 2025 => 24, 2026 => 16];

    private const KOTA = [
        'Surabaya' => 22, 'Sidoarjo' => 9, 'Malang' => 8, 'Gresik' => 6, 'Mojokerto' => 4, 'Jember' => 4,
        'Kediri' => 4, 'Banyuwangi' => 3, 'Madiun' => 3, 'Pasuruan' => 3, 'Probolinggo' => 2, 'Denpasar' => 3,
        'Semarang' => 3, 'Jakarta' => 4, 'Bandung' => 3, 'Makassar' => 2, 'Balikpapan' => 2, 'Yogyakarta' => 3,
        'Medan' => 2, 'Lombok' => 2,
    ];

    private const NAMA_DEPAN = [
        'Ahmad', 'Muhammad', 'Rizky', 'Dimas', 'Fajar', 'Bagas', 'Andika', 'Arif', 'Bayu', 'Dian', 'Eko', 'Farhan',
        'Galih', 'Hendra', 'Irfan', 'Joko', 'Kevin', 'Lukman', 'Naufal', 'Putra', 'Raka', 'Satria', 'Taufik', 'Yoga',
        'Siti', 'Putri', 'Dewi', 'Ayu', 'Nabila', 'Salsa', 'Intan', 'Rina', 'Annisa', 'Fitri', 'Citra', 'Lestari',
        'Maya', 'Novita', 'Octavia', 'Qonita', 'Rahma', 'Sekar', 'Tiara', 'Wulan', 'Yuni', 'Zahra', 'Amelia', 'Bella',
    ];

    private const NAMA_BELAKANG = [
        'Pratama', 'Saputra', 'Wijaya', 'Kusuma', 'Santoso', 'Hidayat', 'Nugroho', 'Setiawan', 'Rahman', 'Permana',
        'Firmansyah', 'Ramadhan', 'Maulana', 'Putri', 'Lestari', 'Wulandari', 'Anggraini', 'Safitri', 'Handayani',
        'Utami', 'Sari', 'Fauzi', 'Hakim', 'Susanto', 'Wibowo', 'Purnama', 'Kurniawan', 'Prasetyo', 'Cahyono', 'Ardiansyah',
        'Syahputra', 'Mahendra', 'Budiman', 'Hartono', 'Gunawan', 'Siregar', 'Lubis', 'Nasution', 'Simanjuntak', 'Halim',
    ];

    private const GELAR = ['M.T.', 'M.Kom.', 'M.Sc.', 'S.T., M.T.', 'S.Kom., M.Kom.', 'M.M.', 'M.Ds.', 'Ph.D.'];

    private const UMUM = [
        'Pendidikan Pancasila', 'Pendidikan Kewarganegaraan', 'Bahasa Indonesia', 'Bahasa Inggris Akademik',
        'Pendidikan Agama', 'Etika Profesi', 'Kewirausahaan', 'Matematika Dasar', 'Statistika Dasar',
        'Pengantar Teknologi', 'Komunikasi Ilmiah', 'Literasi Digital',
    ];

    private const MATA_KULIAH = [
        'Informatika' => [
            'Algoritma dan Pemrograman', 'Matematika Diskrit', 'Logika Informatika',
            'Struktur Data', 'Aljabar Linear', 'Organisasi Komputer',
            'Basis Data', 'Pemrograman Berorientasi Objek', 'Sistem Operasi',
            'Jaringan Komputer', 'Analisis Algoritma', 'Rekayasa Perangkat Lunak',
            'Kecerdasan Buatan', 'Pemrograman Web', 'Interaksi Manusia dan Komputer',
            'Pembelajaran Mesin', 'Keamanan Informasi', 'Komputasi Awan',
            'Pengolahan Citra Digital', 'Sistem Terdistribusi', 'Pemrograman Mobile',
            'Kerja Praktik', 'Topik Khusus Informatika', 'Tugas Akhir',
        ],
        'Sistem Informasi' => [
            'Pengantar Sistem Informasi', 'Dasar Pemrograman', 'Matematika Bisnis',
            'Analisis Proses Bisnis', 'Struktur Data', 'Akuntansi Dasar',
            'Basis Data', 'Analisis dan Perancangan Sistem', 'Jaringan Komputer',
            'Sistem Enterprise', 'Pemrograman Web', 'Manajemen Proyek TI',
            'Business Intelligence', 'Audit Sistem Informasi', 'Manajemen Layanan TI',
            'Data Warehouse', 'Tata Kelola TI', 'Sistem Pendukung Keputusan',
            'E-Commerce', 'Keamanan Sistem Informasi', 'Analitik Data',
            'Kerja Praktik', 'Topik Khusus Sistem Informasi', 'Tugas Akhir',
        ],
        'Teknik Elektro' => [
            'Fisika Dasar', 'Kalkulus', 'Rangkaian Listrik',
            'Elektronika Analog', 'Sistem Digital', 'Medan Elektromagnetik',
            'Sinyal dan Sistem', 'Mikroprosesor', 'Mesin Listrik',
            'Sistem Kontrol', 'Elektronika Daya', 'Telekomunikasi Dasar',
            'Pengolahan Sinyal Digital', 'Sistem Tertanam', 'Instrumentasi',
            'Antena dan Propagasi', 'Sistem Tenaga Listrik', 'Robotika',
            'Internet of Things', 'Jaringan Telekomunikasi', 'Energi Terbarukan',
            'Kerja Praktik', 'Topik Khusus Teknik Elektro', 'Tugas Akhir',
        ],
        'Teknik Industri' => [
            'Pengantar Teknik Industri', 'Kalkulus', 'Menggambar Teknik',
            'Statistika Industri', 'Proses Manufaktur', 'Ergonomi',
            'Penelitian Operasional', 'Perancangan Tata Letak', 'Perencanaan Produksi',
            'Pengendalian Kualitas', 'Simulasi Sistem', 'Manajemen Rantai Pasok',
            'Sistem Logistik', 'Ekonomi Teknik', 'Manajemen Operasi',
            'Perancangan Produk', 'Keselamatan Kerja', 'Pemodelan Sistem',
            'Analisis Keputusan', 'Lean Manufacturing', 'Manajemen Perawatan',
            'Kerja Praktik', 'Topik Khusus Teknik Industri', 'Tugas Akhir',
        ],
        'Manajemen Bisnis' => [
            'Pengantar Bisnis', 'Ekonomi Mikro', 'Akuntansi Pengantar',
            'Manajemen Pemasaran', 'Ekonomi Makro', 'Perilaku Organisasi',
            'Manajemen Keuangan', 'Manajemen Sumber Daya Manusia', 'Riset Pemasaran',
            'Manajemen Operasi', 'Bisnis Digital', 'Hukum Bisnis',
            'Manajemen Strategis', 'Perilaku Konsumen', 'Pasar Modal',
            'Manajemen Risiko', 'Kepemimpinan', 'Analisis Laporan Keuangan',
            'Studi Kelayakan Bisnis', 'Bisnis Internasional', 'Manajemen Merek',
            'Kerja Praktik', 'Topik Khusus Manajemen', 'Tugas Akhir',
        ],
        'Desain Komunikasi Visual' => [
            'Dasar Desain', 'Menggambar Dasar', 'Sejarah Seni Rupa',
            'Tipografi', 'Teori Warna', 'Fotografi Dasar',
            'Desain Grafis', 'Ilustrasi Digital', 'Animasi Dasar',
            'Desain Antarmuka', 'Videografi', 'Desain Kemasan',
            'Motion Graphics', 'Desain Pengalaman Pengguna', 'Periklanan',
            'Penulisan Kreatif', 'Desain Informasi', 'Fotografi Komersial',
            'Desain Interaktif', 'Manajemen Proyek Kreatif', 'Branding',
            'Kerja Praktik', 'Topik Khusus Desain', 'Tugas Akhir',
        ],
    ];

    private const SEMESTER = [1, 1, 1, 2, 2, 2, 3, 3, 3, 4, 4, 4, 5, 5, 5, 6, 6, 6, 7, 7, 7, 8, 8, 8];

    private array $timings = [];

    private array $mkJurusan = [];

    private array $mkUmum = [];

    private array $dosenByProdi = [];

    public function __construct(private int $jumlahMahasiswa = 10500, private ?int $seed = 20260915)
    {
    }

    public function wipe(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::statement('SET @kampus_audit_off = 1');
        foreach (['presensi', 'pertemuan', 'krs', 'mata_kuliah', 'mahasiswa', 'dosen', 'users', 'audit_logs'] as $table) {
            DB::table($table)->truncate();
        }
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    }

    public function run(): array
    {
        if ($this->seed !== null) {
            mt_srand($this->seed);
        }

        DB::statement('SET @kampus_audit_off = 1');
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');

        $this->measure('dosen', fn () => $this->dosen());
        $this->measure('mata_kuliah', fn () => $this->mataKuliah());
        $mahasiswa = [];
        $this->measure('mahasiswa', function () use (&$mahasiswa) {
            $mahasiswa = $this->mahasiswa();
        });
        $krs = [];
        $this->measure('krs', function () use ($mahasiswa, &$krs) {
            $krs = $this->krs($mahasiswa);
        });
        $this->measure('pertemuan', fn () => $this->pertemuan());
        $this->measure('presensi', fn () => $this->presensi($mahasiswa, $krs));
        $this->measure('akun', fn () => $this->akun());

        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        return $this->timings;
    }

    public function timings(): array
    {
        return $this->timings;
    }

    private function measure(string $name, callable $work): void
    {
        $start = microtime(true);
        $work();
        $this->timings[$name] = round(microtime(true) - $start, 1);
    }

    private function pick(array $weights): string
    {
        $total = array_sum($weights);
        $roll = mt_rand(1, $total);
        foreach ($weights as $key => $weight) {
            $roll -= $weight;
            if ($roll <= 0) {
                return (string) $key;
            }
        }

        return (string) array_key_last($weights);
    }

    private function namaOrang(): string
    {
        return self::NAMA_DEPAN[mt_rand(0, count(self::NAMA_DEPAN) - 1)].' '.self::NAMA_BELAKANG[mt_rand(0, count(self::NAMA_BELAKANG) - 1)];
    }

    private function dosen(): void
    {
        $rows = [];
        $now = now();
        $prodiList = array_merge(array_keys(self::JURUSAN), ['Umum']);
        $nidn = 800010000;
        foreach ($prodiList as $prodi) {
            $count = $prodi === 'Umum' ? 12 : 22;
            for ($i = 0; $i < $count; $i++) {
                $title = mt_rand(1, 100) <= 30 ? 'Dr. ' : (mt_rand(1, 100) <= 15 ? 'Prof. ' : '');
                $rows[] = [
                    'nidn' => '0'.$nidn++,
                    'nama' => $title.$this->namaOrang().', '.self::GELAR[mt_rand(0, count(self::GELAR) - 1)],
                    'prodi' => $prodi,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        DB::table('dosen')->insert($rows);

        foreach (DB::table('dosen')->orderBy('id')->get(['id', 'prodi']) as $row) {
            $this->dosenByProdi[$row->prodi][] = $row->id;
        }
    }

    private function mataKuliah(): void
    {
        $rows = [];
        $now = now();
        $n = 1;
        foreach (self::UMUM as $i => $name) {
            $kode = sprintf('MK%04d', $n++);
            $rows[] = $this->mkRow($kode, $name, 'Umum', ($i % 4) * 2 + 1, $now);
            $this->mkUmum[] = $kode;
        }
        foreach (self::MATA_KULIAH as $jurusan => $names) {
            foreach ($names as $i => $name) {
                $kode = sprintf('MK%04d', $n++);
                $semester = self::SEMESTER[$i];
                $rows[] = $this->mkRow($kode, $name, $jurusan, $semester, $now);
                $this->mkJurusan[$jurusan][$semester][] = $kode;
            }
        }
        DB::table('mata_kuliah')->insert($rows);
    }

    private function mkRow(string $kode, string $nama, string $prodi, int $semester, $now): array
    {
        $pool = $this->dosenByProdi[$prodi];

        return [
            'kode_mk' => $kode,
            'nama_mk' => $nama,
            'sks' => [2, 3, 3, 3, 4][mt_rand(0, 4)],
            'prodi' => $prodi,
            'dosen_id' => $pool[mt_rand(0, count($pool) - 1)],
            'semester' => $semester,
            'created_at' => $now,
            'updated_at' => $now,
        ];
    }

    private function mahasiswa(): array
    {
        $jurusanWeights = array_map(fn ($v) => $v[0], self::JURUSAN);
        $counter = [];
        $rows = [];
        $list = [];
        $now = now();
        $total = $this->jumlahMahasiswa;

        for ($i = 0; $i < $total; $i++) {
            $jurusan = $this->pick($jurusanWeights);
            $angkatan = (int) $this->pick(self::ANGKATAN);
            $key = $jurusan.$angkatan;
            $counter[$key] = ($counter[$key] ?? 0) + 1;
            $nim = sprintf('10807%02d%d%04d', $angkatan % 100, self::JURUSAN[$jurusan][1], $counter[$key]);
            $lahir = ($angkatan - 18 - mt_rand(0, 2)).'-'.sprintf('%02d-%02d', mt_rand(1, 12), mt_rand(1, 28));

            $rows[] = [
                'nim' => $nim,
                'nama' => $this->namaOrang(),
                'jurusan' => $jurusan,
                'angkatan' => $angkatan,
                'kota_asal' => $this->pick(self::KOTA),
                'tanggal_lahir' => ColumnCipher::encrypt($lahir),
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $list[] = [$nim, $jurusan, min(7, (2026 - $angkatan) * 2 + 1)];

            if (count($rows) === 3000) {
                DB::table('mahasiswa')->insert($rows);
                $rows = [];
            }
        }

        if ($rows) {
            DB::table('mahasiswa')->insert($rows);
        }

        return $list;
    }

    private function krs(array $mahasiswa): array
    {
        $rows = [];
        $result = [];
        $now = now();

        foreach ($mahasiswa as [$nim, $jurusan, $semester]) {
            $own = $this->mkJurusan[$jurusan][$semester] ?? [];
            $umum = $this->mkUmum;
            shuffle($umum);
            $courses = array_merge($own, array_slice($umum, 0, 3));
            if (mt_rand(1, 100) <= 55) {
                $elective = $this->mkJurusan[$jurusan][min(8, $semester + 1)] ?? [];
                if ($elective) {
                    $courses[] = $elective[mt_rand(0, count($elective) - 1)];
                }
            }
            $courses = array_values(array_unique($courses));

            foreach ($courses as $kode) {
                $rows[] = ['nim' => $nim, 'kode_mk' => $kode, 'periode' => self::PERIODE, 'created_at' => $now, 'updated_at' => $now];
                $result[] = [$nim, $kode];
            }

            if (count($rows) >= 4000) {
                DB::table('krs')->insert($rows);
                $rows = [];
            }
        }

        if ($rows) {
            DB::table('krs')->insert($rows);
        }

        return $result;
    }

    private function tanggal(string $kode, int $pertemuan): string
    {
        $offset = crc32($kode) % 5;

        return date('Y-m-d', strtotime(self::SEMESTER_START." +{$offset} days +".(($pertemuan - 1) * 7).' days'));
    }

    private function pertemuan(): void
    {
        $now = now();
        $rows = [];
        foreach (DB::table('krs')->distinct()->pluck('kode_mk') as $kode) {
            for ($k = 1; $k <= self::PERTEMUAN; $k++) {
                $rows[] = [
                    'kode_mk' => $kode,
                    'pertemuan_ke' => $k,
                    'tanggal' => $this->tanggal($kode, $k),
                    'topik' => 'Pertemuan '.$k,
                    'status' => $k <= self::PERTEMUAN_SELESAI ? 'selesai' : 'dijadwalkan',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        foreach (array_chunk($rows, 3000) as $chunk) {
            DB::table('pertemuan')->insert($chunk);
        }
    }

    private function presensi(array $mahasiswa, array $krs): void
    {
        $propensity = [];
        foreach ($mahasiswa as [$nim]) {
            $roll = mt_rand(1, 100);
            $propensity[$nim] = $roll <= 68 ? 0.95 : ($roll <= 90 ? 0.86 : 0.66);
        }

        $dates = [];
        $rows = [];

        foreach ($krs as [$nim, $kode]) {
            $base = $propensity[$nim];
            $mkFactor = (crc32($kode) % 7) / 100;
            $hadir = max(0.4, $base - $mkFactor / 2);

            for ($k = 1; $k <= self::PERTEMUAN_SELESAI; $k++) {
                $dates[$kode][$k] ??= $this->tanggal($kode, $k);
                $drift = $k > 10 ? 0.02 : 0;
                if (mt_rand(1, 10000) <= ($hadir - $drift) * 10000) {
                    $status = 'Hadir';
                } else {
                    $r = mt_rand(1, 100);
                    $status = $r <= 45 ? 'Alpa' : ($r <= 75 ? 'Sakit' : 'Izin');
                }
                $rows[] = ['nim' => $nim, 'kode_mk' => $kode, 'pertemuan_ke' => $k, 'tanggal' => $dates[$kode][$k], 'status' => $status];
            }

            if (count($rows) >= 4000) {
                DB::table('presensi')->insert($rows);
                $rows = [];
            }
        }

        if ($rows) {
            DB::table('presensi')->insert($rows);
        }
    }

    private function akun(): void
    {
        $hash = Hash::make('password');
        $now = now();
        $rows = [['name' => 'Administrator', 'email' => 'admin@kampus.test', 'password' => $hash, 'role' => 'admin', 'nim' => null, 'dosen_id' => null, 'created_at' => $now, 'updated_at' => $now]];

        $informatika = DB::table('mata_kuliah')->where('prodi', 'Informatika')->orderBy('kode_mk')->value('dosen_id');
        $demoDosen = DB::table('dosen')->where('id', $informatika)->first();
        $rows[] = ['name' => $demoDosen->nama, 'email' => 'dosen@kampus.test', 'password' => $hash, 'role' => 'dosen', 'nim' => null, 'dosen_id' => $demoDosen->id, 'created_at' => $now, 'updated_at' => $now];

        $demoMhs = DB::table('mahasiswa')->where('jurusan', 'Informatika')->where('angkatan', 2024)->orderBy('nim')->first();
        $rows[] = ['name' => $demoMhs->nama, 'email' => 'mahasiswa@kampus.test', 'password' => $hash, 'role' => 'mahasiswa', 'nim' => $demoMhs->nim, 'dosen_id' => null, 'created_at' => $now, 'updated_at' => $now];

        foreach (DB::table('dosen')->where('id', '!=', $demoDosen->id)->orderBy('id')->limit(60)->get() as $d) {
            $rows[] = ['name' => $d->nama, 'email' => $d->nidn.'@dosen.kampus.test', 'password' => $hash, 'role' => 'dosen', 'nim' => null, 'dosen_id' => $d->id, 'created_at' => $now, 'updated_at' => $now];
        }

        foreach (DB::table('mahasiswa')->where('nim', '!=', $demoMhs->nim)->orderBy('nim')->limit(300)->get() as $m) {
            $rows[] = ['name' => $m->nama, 'email' => $m->nim.'@mhs.kampus.test', 'password' => $hash, 'role' => 'mahasiswa', 'nim' => $m->nim, 'dosen_id' => null, 'created_at' => $now, 'updated_at' => $now];
        }

        DB::table('users')->insert($rows);
    }
}
