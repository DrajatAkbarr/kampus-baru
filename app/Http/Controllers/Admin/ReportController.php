<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\KampusData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        $kode = trim($request->string('kode_mk', 'MK0010')->toString());

        $global = Cache::remember('laporan-global', 300, fn () => $this->global());

        $alpa = DB::table('presensi as p')
            ->join('mahasiswa as m', 'm.nim', '=', 'p.nim')
            ->where('p.kode_mk', $kode)->where('p.status', 'Alpa')
            ->groupBy('m.nim', 'm.nama')->havingRaw('COUNT(*) > 3')
            ->orderByDesc('jumlah')->limit(10)
            ->selectRaw('m.nim, m.nama, COUNT(*) as jumlah')->get();

        return Inertia::render('Admin/Report', $global + [
            'alpa' => $alpa,
            'kode_mk' => $kode,
            'periode' => KampusData::PERIODE,
            'daftar_mk' => Cache::remember('daftar-mk', 600, fn () => DB::table('mata_kuliah')->orderBy('kode_mk')->get(['kode_mk', 'nama_mk'])->map(fn ($row) => (array) $row)->all()),
        ]);
    }

    private function global(): array
    {
        $perMk = DB::table('presensi')->selectRaw('kode_mk, status, COUNT(*) as n')->groupBy('kode_mk', 'status')->get()->groupBy('kode_mk');
        $names = DB::table('mata_kuliah')->pluck('nama_mk', 'kode_mk');

        $matkul = $perMk->map(function ($rows, $kode) use ($names) {
            $total = $rows->sum('n');
            $alpa = (int) ($rows->firstWhere('status', 'Alpa')->n ?? 0);

            return ['kode_mk' => $kode, 'nama_mk' => $names[$kode] ?? $kode, 'alpa' => $alpa, 'persen_alpa' => round(100 * $alpa / max($total, 1), 1)];
        })->sortByDesc('alpa')->take(10)->values();

        $bulanan = DB::table('presensi')->selectRaw('status, tanggal, COUNT(*) as n')->groupBy('status', 'tanggal')->get()
            ->groupBy(fn ($row) => substr($row->tanggal, 0, 7).'|'.$row->status)
            ->map(fn ($rows, $key) => ['bulan' => explode('|', $key)[0], 'status' => explode('|', $key)[1], 'jumlah' => $rows->sum('n')])
            ->sortBy('bulan')->values();

        return [
            'jurusan' => DB::table('presensi as p')
                ->join('mahasiswa as m', 'm.nim', '=', 'p.nim')
                ->groupBy('m.jurusan')->orderBy('m.jurusan')
                ->selectRaw("m.jurusan, COUNT(*) as total, ROUND(100 * SUM(p.status = 'Hadir') / COUNT(*), 1) as persen_hadir")
                ->get()->map(fn ($row) => (array) $row)->all(),
            'matkul' => $matkul->all(),
            'bulanan' => $bulanan->all(),
        ];
    }
}
