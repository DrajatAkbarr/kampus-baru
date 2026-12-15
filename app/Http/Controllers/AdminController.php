<?php

namespace App\Http\Controllers;

use App\Support\Audit;
use App\Support\KampusData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function showLogin(): Response
    {
        return Inertia::render('Admin/Login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            Audit::record('login_gagal', 'auth', null, (string) $request->input('email'));

            throw ValidationException::withMessages(['email' => 'Email atau kata sandi salah.']);
        }

        if (! $request->user()->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages(['email' => 'Akun ini tidak punya akses admin.']);
        }

        $request->session()->regenerate();
        Audit::record('login', 'auth', $request->user()->id, $request->user()->role);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function dashboard(): Response
    {
        $data = Cache::remember('admin-dashboard', 120, function () {
            $status = DB::table('presensi')->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

            return [
                'stats' => [
                    'mahasiswa' => DB::table('mahasiswa')->count(),
                    'dosen' => DB::table('dosen')->count(),
                    'mata_kuliah' => DB::table('mata_kuliah')->count(),
                    'presensi' => (int) $status->sum(),
                ],
                'status' => $status->all(),
                'bulanan' => DB::table('presensi')->selectRaw('status, tanggal, COUNT(*) as n')->groupBy('status', 'tanggal')->get()
                    ->groupBy(fn ($row) => substr($row->tanggal, 0, 7))
                    ->map(fn ($rows, $bulan) => ['bulan' => $bulan, 'total' => $rows->sum('n'), 'hadir' => $rows->where('status', 'Hadir')->sum('n')])
                    ->sortKeys()->values()->all(),
            ];
        });

        return Inertia::render('Admin/Dashboard', [
            'stats' => $data['stats'],
            'status' => $data['status'],
            'bulanan' => $data['bulanan'],
            'periode' => KampusData::PERIODE,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
