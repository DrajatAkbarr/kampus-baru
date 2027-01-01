<?php

namespace Tests\Unit;

use App\Http\Middleware\EnsureRole;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class EnsureRoleTest extends TestCase
{
    /** Jalankan middleware EnsureRole untuk user dengan role tertentu. */
    private function jalankan(?string $roleUser, string ...$roleDiizinkan): int
    {
        $request = Request::create('/dashboard');
        $request->setUserResolver(fn () => $roleUser ? new User(['role' => $roleUser]) : null);

        try {
            $response = (new EnsureRole)->handle($request, fn () => response('ok'), ...$roleDiizinkan);

            return $response->getStatusCode();
        } catch (HttpException $e) {
            return $e->getStatusCode();
        }
    }

    public function test_admin_boleh_masuk_panel_admin(): void
    {
        $this->assertSame(200, $this->jalankan('admin', 'admin'));
    }

    public function test_mahasiswa_ditolak_di_panel_admin(): void
    {
        $this->assertSame(403, $this->jalankan('mahasiswa', 'admin'));
    }

    public function test_dosen_ditolak_di_panel_admin(): void
    {
        $this->assertSame(403, $this->jalankan('dosen', 'admin'));
    }

    public function test_mahasiswa_dan_dosen_boleh_masuk_portal(): void
    {
        $this->assertSame(200, $this->jalankan('mahasiswa', 'mahasiswa', 'dosen'));
        $this->assertSame(200, $this->jalankan('dosen', 'mahasiswa', 'dosen'));
    }

    public function test_admin_ditolak_di_portal(): void
    {
        $this->assertSame(403, $this->jalankan('admin', 'mahasiswa', 'dosen'));
    }

    public function test_pengguna_belum_login_ditolak(): void
    {
        $this->assertSame(403, $this->jalankan(null, 'admin'));
    }
}