<?php

namespace Tests\Unit;

use App\Support\Panel;
use Illuminate\Http\Request;
use Tests\TestCase;

class PanelTest extends TestCase
{
    public function test_port_admin_dikenali_sebagai_panel_admin(): void
    {
        $request = Request::create('http://localhost:'.config('kampus.admin_port').'/dashboard');

        $this->assertSame(Panel::ADMIN, Panel::current($request));
    }

    public function test_port_publik_dikenali_sebagai_panel_publik(): void
    {
        $request = Request::create('http://localhost:'.config('kampus.public_port').'/masuk');

        $this->assertSame(Panel::PUBLIC, Panel::current($request));
    }

    public function test_port_lain_jatuh_ke_panel_publik(): void
    {
        $request = Request::create('http://localhost:9999/');

        $this->assertSame(Panel::PUBLIC, Panel::current($request));
    }
}