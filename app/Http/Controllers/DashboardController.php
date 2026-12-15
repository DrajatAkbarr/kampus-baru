<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\Presensi;
use App\Support\Audit;
use App\Support\KampusData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        return $request->user()->role === 'dosen' ? $this->dosen($request) : $this->mahasiswa($request);
    }

    public function kehadiran(Request $request, string $kode): Response
    {
        $nim = $request->user()->nim;
        abort_unless($request->user()->role === 'mahasiswa' && $nim, 403);
        abort_unless(DB::table('krs')->where('nim', $nim)->where('kode_mk', $kode)->exists(), 404);

        $course = DB::table('mata_kuliah as m')->join('dosen as d', 'd.id', '=', 'm.dosen_id')
            ->where('m.kode_mk', $kode)->select('m.kode_mk', 'm.nama_mk', 'm.sks', 'd.nama as dosen')->first();

        $rows = DB::table('pertemuan as t')
            ->leftJoin('presensi as p', fn ($j) => $j->on('p.kode_mk', '=', 't.kode_mk')->on('p.pertemuan_ke', '=', 't.pertemuan_ke')->where('p.nim', $nim))
            ->where('t.kode_mk', $kode)
            ->orderBy('t.pertemuan_ke')
            ->get(['t.pertemuan_ke', 't.tanggal', 't.topik', 't.status as status_pertemuan', 'p.status']);

        return Inertia::render('Dashboard/Kehadiran', [
            'course' => $course,
            'rows' => $rows->map(fn ($r) => [
                'ke' => $r->pertemuan_ke,
                'tanggal' => $r->tanggal,
                'topik' => $r->topik,
                'status' => $r->status,
                'selesai' => $r->status_pertemuan === 'selesai',
            ])->all(),
        ]);
    }

    public function kelas(Request $request, string $kode): Response
    {
        $course = $this->ownedCourse($request, $kode);

        $meetings = DB::table('pertemuan as t')
            ->leftJoin('presensi as p', fn ($j) => $j->on('p.kode_mk', '=', 't.kode_mk')->on('p.pertemuan_ke', '=', 't.pertemuan_ke'))
            ->where('t.kode_mk', $kode)
            ->groupBy('t.id', 't.pertemuan_ke', 't.tanggal', 't.status')
            ->orderBy('t.pertemuan_ke')
            ->selectRaw("t.pertemuan_ke, t.tanggal, t.status, COUNT(p.id_presensi) as terisi, COALESCE(SUM(p.status = 'Hadir'), 0) as hadir, COALESCE(SUM(p.status = 'Alpa'), 0) as alpa")
            ->get();

        return Inertia::render('Dashboard/Kelas', [
            'course' => $course->only(['kode_mk', 'nama_mk', 'sks']),
            'peserta' => DB::table('krs')->where('kode_mk', $kode)->where('periode', KampusData::PERIODE)->count(),
            'meetings' => $meetings->map(fn ($m) => [
                'ke' => $m->pertemuan_ke,
                'tanggal' => $m->tanggal,
                'status' => $m->status,
                'terisi' => (int) $m->terisi,
                'hadir' => (int) $m->hadir,
                'alpa' => (int) $m->alpa,
            ])->all(),
        ]);
    }

    public function pertemuan(Request $request, string $kode, int $ke): Response
    {
        $course = $this->ownedCourse($request, $kode);
        $meeting = DB::table('pertemuan')->where('kode_mk', $kode)->where('pertemuan_ke', $ke)->first();
        abort_unless($meeting, 404);

        $students = DB::table('krs as k')
            ->join('mahasiswa as m', 'm.nim', '=', 'k.nim')
            ->leftJoin('presensi as p', fn ($j) => $j->on('p.nim', '=', 'k.nim')->on('p.kode_mk', '=', 'k.kode_mk')->where('p.pertemuan_ke', $ke))
            ->where('k.kode_mk', $kode)->where('k.periode', KampusData::PERIODE)
            ->orderBy('m.nim')
            ->get(['m.nim', 'm.nama', 'p.status']);

        return Inertia::render('Dashboard/Pertemuan', [
            'course' => $course->only(['kode_mk', 'nama_mk']),
            'meeting' => ['ke' => $ke, 'tanggal' => $meeting->tanggal, 'status' => $meeting->status, 'topik' => $meeting->topik],
            'students' => $students->map(fn ($s) => ['nim' => $s->nim, 'nama' => $s->nama, 'status' => $s->status ?? 'Hadir'])->all(),
        ]);
    }

    public function simpan(Request $request, string $kode, int $ke): RedirectResponse
    {
        $this->ownedCourse($request, $kode);
        $meeting = DB::table('pertemuan')->where('kode_mk', $kode)->where('pertemuan_ke', $ke)->first();
        abort_unless($meeting, 404);

        $data = $request->validate([
            'status' => ['required', 'array', 'min:1'],
            'status.*' => ['required', Rule::in(Presensi::STATUSES)],
        ]);

        $enrolled = DB::table('krs')->where('kode_mk', $kode)->where('periode', KampusData::PERIODE)->pluck('nim')->flip();

        $rows = [];
        foreach ($data['status'] as $nim => $status) {
            if (isset($enrolled[(string) $nim])) {
                $rows[] = ['nim' => (string) $nim, 'kode_mk' => $kode, 'pertemuan_ke' => $ke, 'tanggal' => $meeting->tanggal, 'status' => $status];
            }
        }

        abort_if($rows === [], 422, 'Tidak ada mahasiswa yang valid.');

        DB::transaction(function () use ($rows, $meeting) {
            foreach (array_chunk($rows, 500) as $chunk) {
                DB::table('presensi')->upsert($chunk, ['nim', 'kode_mk', 'pertemuan_ke'], ['tanggal', 'status']);
            }
            DB::table('pertemuan')->where('id', $meeting->id)->update(['status' => 'selesai', 'updated_at' => now()]);
            Audit::record('isi_presensi', 'pertemuan', $meeting->id, count($rows).' mahasiswa');
        });

        return redirect()->route('dashboard.kelas', $kode)->with('status', 'Presensi pertemuan '.$ke.' tersimpan.');
    }

    private function ownedCourse(Request $request, string $kode): MataKuliah
    {
        abort_unless($request->user()->role === 'dosen', 403);

        return MataKuliah::query()->where('kode_mk', $kode)->where('dosen_id', $request->user()->dosen_id)->firstOrFail();
    }

    private function mahasiswa(Request $request): Response
    {
        $nim = $request->user()->nim;
        abort_unless($nim, 403);

        $profile = DB::table('mahasiswa')->where('nim', $nim)->first(['nim', 'nama', 'jurusan', 'angkatan']);

        $courses = DB::table('krs as k')
            ->join('mata_kuliah as m', 'm.kode_mk', '=', 'k.kode_mk')
            ->join('dosen as d', 'd.id', '=', 'm.dosen_id')
            ->where('k.nim', $nim)->where('k.periode', KampusData::PERIODE)
            ->orderBy('m.kode_mk')
            ->get(['m.kode_mk', 'm.nama_mk', 'm.sks', 'd.nama as dosen']);

        $rekap = DB::table('presensi')->where('nim', $nim)
            ->selectRaw("kode_mk, COUNT(*) as total, SUM(status = 'Hadir') as hadir, SUM(status = 'Izin') as izin, SUM(status = 'Sakit') as sakit, SUM(status = 'Alpa') as alpa")
            ->groupBy('kode_mk')->get()->keyBy('kode_mk');

        $list = $courses->map(function ($c) use ($rekap) {
            $r = $rekap[$c->kode_mk] ?? null;
            $total = (int) ($r->total ?? 0);

            return [
                'kode' => $c->kode_mk, 'nama' => $c->nama_mk, 'sks' => $c->sks, 'dosen' => $c->dosen,
                'total' => $total,
                'hadir' => (int) ($r->hadir ?? 0), 'izin' => (int) ($r->izin ?? 0),
                'sakit' => (int) ($r->sakit ?? 0), 'alpa' => (int) ($r->alpa ?? 0),
                'persen' => $total ? round(100 * ($r->hadir ?? 0) / $total, 1) : null,
            ];
        })->values();

        return Inertia::render('Dashboard/Mahasiswa', [
            'profile' => $profile,
            'periode' => KampusData::PERIODE,
            'courses' => $list,
            'summary' => [
                'sks' => $list->sum('sks'),
                'hadir' => $list->sum('hadir'),
                'total' => $list->sum('total'),
                'peringatan' => $list->where('alpa', '>', 3)->count(),
            ],
        ]);
    }

    private function dosen(Request $request): Response
    {
        $id = $request->user()->dosen_id;
        abort_unless($id, 403);

        $courses = DB::table('mata_kuliah as m')
            ->where('m.dosen_id', $id)
            ->orderBy('m.kode_mk')
            ->get(['m.kode_mk', 'm.nama_mk', 'm.sks', 'm.prodi']);

        $codes = $courses->pluck('kode_mk');
        $peserta = DB::table('krs')->whereIn('kode_mk', $codes)->where('periode', KampusData::PERIODE)->groupBy('kode_mk')->selectRaw('kode_mk, COUNT(*) as n')->pluck('n', 'kode_mk');
        $selesai = DB::table('pertemuan')->whereIn('kode_mk', $codes)->where('status', 'selesai')->groupBy('kode_mk')->selectRaw('kode_mk, COUNT(*) as n')->pluck('n', 'kode_mk');

        return Inertia::render('Dashboard/Dosen', [
            'profile' => DB::table('dosen')->where('id', $id)->first(['nidn', 'nama', 'prodi']),
            'periode' => KampusData::PERIODE,
            'courses' => $courses->map(fn ($c) => [
                'kode' => $c->kode_mk, 'nama' => $c->nama_mk, 'sks' => $c->sks, 'prodi' => $c->prodi,
                'peserta' => (int) ($peserta[$c->kode_mk] ?? 0),
                'selesai' => (int) ($selesai[$c->kode_mk] ?? 0),
                'total' => KampusData::PERTEMUAN,
            ])->values(),
        ]);
    }
}
