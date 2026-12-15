<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PresensiController extends Controller
{
    public function index(Request $request): Response
    {
        $nim = trim($request->string('nim')->toString());
        $kode = trim($request->string('kode_mk')->toString());
        $status = $request->string('status')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $rows = DB::table('presensi as p')
            ->join('mahasiswa as m', 'm.nim', '=', 'p.nim')
            ->when($nim !== '', fn ($q) => $q->where('p.nim', 'like', addcslashes($nim, '%_\\').'%'))
            ->when($kode !== '', fn ($q) => $q->where('p.kode_mk', $kode))
            ->when(in_array($status, Presensi::STATUSES, true), fn ($q) => $q->where('p.status', $status))
            ->when($dari !== '', fn ($q) => $q->where('p.tanggal', '>=', $dari))
            ->when($sampai !== '', fn ($q) => $q->where('p.tanggal', '<=', $sampai))
            ->orderByDesc('p.id_presensi')
            ->select('p.id_presensi', 'p.nim', 'm.nama', 'p.kode_mk', 'p.pertemuan_ke', 'p.tanggal', 'p.status')
            ->simplePaginate(25)
            ->withQueryString();

        return Inertia::render('Admin/Presensi/Index', [
            'rows' => [
                'data' => $rows->items(),
                'prev' => $rows->previousPageUrl(),
                'next' => $rows->nextPageUrl(),
                'page' => $rows->currentPage(),
            ],
            'filters' => compact('nim', 'status', 'dari', 'sampai') + ['kode_mk' => $kode],
            'statuses' => Presensi::STATUSES,
        ]);
    }

    public function update(Request $request, int $presensi): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Presensi::STATUSES)]]);
        Presensi::findOrFail($presensi)->update($data);

        return back()->with('status', 'Status presensi diperbarui.');
    }
}
