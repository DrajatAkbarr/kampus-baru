<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Support\PageData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(): Response
    {
        return Inertia::render('Home', ['stats' => $this->stats()]);
    }

    public function about(): Response
    {
        return Inertia::render('About', ['stats' => $this->stats()]);
    }

    public function programs(): Response
    {
        return Inertia::render('Programs');
    }

    public function facilities(): Response
    {
        return Inertia::render('Facilities');
    }

    public function admission(): Response
    {
        return Inertia::render('Admission');
    }

    public function contact(): Response
    {
        return Inertia::render('Contact');
    }

    public function lecturers(Request $request): Response
    {
        $prodi = trim($request->string('prodi')->toString());

        $lecturers = Dosen::query()
            ->withCount('mataKuliah')
            ->when($prodi !== '', fn ($q) => $q->where('prodi', $prodi))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Lecturers', [
            'lecturers' => PageData::from($lecturers, fn (Dosen $d, int $i = 0) => [
                'id' => $d->id,
                'nama' => $d->nama,
                'prodi' => $d->prodi,
                'kelas' => $d->mata_kuliah_count,
            ]),
            'prodi' => Cache::remember('prodi-list', 600, fn () => Dosen::query()->distinct()->orderBy('prodi')->pluck('prodi')->all()),
            'filters' => ['prodi' => $prodi],
        ]);
    }

    private function stats(): array
    {
        return Cache::remember('stats-publik', 300, fn () => [
            'mahasiswa' => DB::table('mahasiswa')->count(),
            'dosen' => DB::table('dosen')->count(),
            'mata_kuliah' => DB::table('mata_kuliah')->count(),
            'prodi' => DB::table('mahasiswa')->distinct()->count('jurusan'),
        ]);
    }
}
