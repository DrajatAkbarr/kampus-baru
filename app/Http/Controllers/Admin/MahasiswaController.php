<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Support\PageData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class MahasiswaController extends Controller
{
    public function index(Request $request): Response
    {
        $q = trim($request->string('q')->toString());
        $jurusan = $request->string('jurusan')->toString();
        $angkatan = $request->integer('angkatan');

        $rows = Mahasiswa::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('nim', 'like', addcslashes($q, '%_\\').'%')->orWhere('nama', 'like', '%'.addcslashes($q, '%_\\').'%')))
            ->when($jurusan !== '', fn ($query) => $query->where('jurusan', $jurusan))
            ->when($angkatan, fn ($query) => $query->where('angkatan', $angkatan))
            ->orderBy('nim')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Mahasiswa/Index', [
            'items' => PageData::from($rows, fn (Mahasiswa $m) => [
                'nim' => $m->nim, 'nama' => $m->nama, 'jurusan' => $m->jurusan, 'angkatan' => $m->angkatan, 'kota' => $m->kota_asal,
            ]),
            'filters' => ['q' => $q, 'jurusan' => $jurusan, 'angkatan' => $angkatan ?: ''],
            'jurusan' => DB::table('mahasiswa')->distinct()->orderBy('jurusan')->pluck('jurusan'),
            'angkatan' => DB::table('mahasiswa')->distinct()->orderByDesc('angkatan')->pluck('angkatan'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Mahasiswa/Form', ['item' => null, 'jurusan' => $this->jurusan()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['nim' => ['required', 'digits:12', 'unique:mahasiswa,nim']] + $this->rules());
        Mahasiswa::create($data);

        return redirect()->route('admin.mahasiswa.index')->with('status', 'Mahasiswa ditambahkan.');
    }

    public function edit(string $mahasiswa): Response
    {
        $m = Mahasiswa::findOrFail($mahasiswa);

        return Inertia::render('Admin/Mahasiswa/Form', [
            'item' => ['nim' => $m->nim, 'nama' => $m->nama, 'jurusan' => $m->jurusan, 'angkatan' => $m->angkatan, 'kota_asal' => $m->kota_asal, 'tanggal_lahir' => $m->tanggal_lahir->toDateString()],
            'jurusan' => $this->jurusan(),
        ]);
    }

    public function update(Request $request, string $mahasiswa): RedirectResponse
    {
        Mahasiswa::findOrFail($mahasiswa)->update($request->validate($this->rules()));

        return redirect()->route('admin.mahasiswa.index')->with('status', 'Data mahasiswa diperbarui.');
    }

    public function destroy(string $mahasiswa): RedirectResponse
    {
        Mahasiswa::findOrFail($mahasiswa)->delete();

        return redirect()->route('admin.mahasiswa.index')->with('status', 'Mahasiswa dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:120'],
            'jurusan' => ['required', Rule::in($this->jurusan())],
            'angkatan' => ['required', 'integer', 'between:2000,2100'],
            'kota_asal' => ['required', 'string', 'max:60'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
        ];
    }

    private function jurusan(): array
    {
        return DB::table('mahasiswa')->distinct()->orderBy('jurusan')->pluck('jurusan')->all();
    }
}
