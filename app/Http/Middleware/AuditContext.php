<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AuditContext
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            DB::statement('SET @kampus_user_id = ?, @kampus_ip = ?', [$request->user()->id, $request->ip()]);
        }

        return $next($request);
    }
}
