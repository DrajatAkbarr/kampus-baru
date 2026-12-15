<?php

namespace App\Console\Commands;

use App\Support\KampusData;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateKampus extends Command
{
    protected $signature = 'kampus:generate {--mahasiswa=10500 : Jumlah mahasiswa} {--fresh : Kosongkan tabel terlebih dahulu} {--seed=20260915 : Seed acak}';

    protected $description = 'Membuat data fiktif presensi kampus (target lebih dari 1 juta baris presensi)';

    public function handle(): int
    {
        $data = new KampusData((int) $this->option('mahasiswa'), (int) $this->option('seed'));

        if ($this->option('fresh')) {
            $this->info('Mengosongkan tabel...');
            $data->wipe();
        } elseif (DB::table('mahasiswa')->exists()) {
            $this->error('Tabel sudah berisi data. Gunakan --fresh untuk mengulang.');

            return self::FAILURE;
        }

        $start = microtime(true);
        $data->run();
        $total = round(microtime(true) - $start, 1);

        $this->table(['Tahap', 'Detik'], collect($data->timings())->map(fn ($s, $k) => [$k, $s])->values()->all());
        $this->info("Total waktu: {$total} detik");

        $this->table(
            ['Tabel', 'Baris', 'Data (MB)', 'Index (MB)'],
            collect(['dosen', 'mahasiswa', 'mata_kuliah', 'krs', 'pertemuan', 'presensi', 'users'])->map(function ($table) {
                $info = DB::selectOne('SELECT data_length AS data_bytes, index_length AS index_bytes FROM information_schema.TABLES WHERE table_schema = DATABASE() AND table_name = ?', [$table]);

                return [$table, number_format(DB::table($table)->count()), round($info->data_bytes / 1048576, 1), round($info->index_bytes / 1048576, 1)];
            })->all(),
        );

        return self::SUCCESS;
    }
}
