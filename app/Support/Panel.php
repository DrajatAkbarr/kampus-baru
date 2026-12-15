<?php

namespace App\Support;

use Illuminate\Http\Request;

class Panel
{
    public const PUBLIC = 'public';
    public const ADMIN = 'admin';

    public static function current(Request $request): string
    {
        return $request->getPort() === config('kampus.admin_port') ? self::ADMIN : self::PUBLIC;
    }

    public static function url(string $panel, string $path = '/'): string
    {
        $host = config("kampus.{$panel}_host");
        $port = config("kampus.{$panel}_port");

        return "http://{$host}:{$port}".$path;
    }
}
