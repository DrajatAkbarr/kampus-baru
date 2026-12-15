<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Support\PageData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class MataKuliahController extends Controller
{
    public function index(Request $request): Response
    {
        $q = trim($request->string('q')->toString());
        $prodi = $request->string('prodi')->toString();

        $rows = MataKuliah::query()
            ->join('dosen', 'dosen.id', '=', 'mata_kuliah.dosen_id')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('mata_kuliah.kode_mk', 'like', addcslashes($q, '%_\\').'%')->orWhere('mata_kuliah.nama_mk', 'like', '%'.addcslashes($q, '%_\\').'%')))
            ->when($prodi !== '', fn ($query) => $query->where('mata_kuliah.prodi', $prodi))
            ->orderBy('mata_kuliah.kode_mk')
            ->select('mata_kuliah.kode_mk', 'mata_kuliah.nama_mk', 'mata_kuliah.sks', 'mata_kuliah.prodi', 'mata_kuliah.semester', 'dosen.nama as dosen')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/MataKuliah/Index', [
            'items' => PageData::from($rows, fn ($m) => (array) $m->only(['kode_mk', 'nama_mk', 'sks', 'prodi', 'semester', 'dosen'])),
            'filters' => ['q' => $q, 'prodi' => $prodi],
            'prodi' => DB::table('mata_kuliah')->distinct()->orderBy('prodi')->pluck('prodi'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/MataKuliah/Form', ['item' => null, 'dosen' => $this->dosen(), 'prodi' => $this->prodi()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['kode_mk' => ['required', 'regex:/^MK[0-9]{4}$/', 'unique:mata_kuliah,kode_mk']] + $this->rules());
        MataKuliah::create($data);

        return redirect()->route('admin.mata-kuliah.index')->with('status', 'Mata kuliah ditambahkan.');
    }

    public function edit(string $mataKuliah): Response
    {
        $m = MataKuliah::findOrFail($mataKuliah);

        return Inertia::render('Admin/MataKuliah/Form', [
            'item' => $m->only(['kode_mk', 'nama_mk', 'sks', 'prodi', 'dosen_id', 'semester']),
            'dosen' => $this->dosen(),
            'prodi' => $this->prodi(),
        ]);
    }

    public function update(Request $request, string $mataKuliah): RedirectResponse
    {
        MataKuliah::findOrFail($mataKuliah)->update($request->validate($this->rules()));

        return redirect()->route('admin.mata-kuliah.index')->with('status', 'Mata kuliah diperbarui.');
    }

    public function destroy(string $mataKuliah): RedirectResponse
    {
        $course = MataKuliah::findOrFail($mataKuliah);

        if ($course->krs()->exists()) {
            return back()->withErrors(['delete' => 'Mata kuliah masih dipakai di KRS dan tidak bisa dihapus.']);
        }

        $course->delete();

        return redirect()->route('admin.mata-kuliah.index')->with('status', 'Mata kuliah dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_mk' => ['required', 'string', 'max:120'],
            'sks' => ['required', 'integer', 'between:1,6'],
            'prodi' => ['required', 'string', 'max:60'],
            'dosen_id' => ['required', 'exists:dosen,id'],
            'semester' => ['required', 'integer', 'between:1,14'],
        ];
    }

    private function dosen()
    {
        return DB::table('dosen')->orderBy('nama')->get(['id', 'nama', 'prodi']);
    }

    private function prodi(): array
    {
        return DB::table('mata_kuliah')->distinct()->orderBy('prodi')->pluck('prodi')->all();
    }
}
