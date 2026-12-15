<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \App\Http\Middleware\AuditContext::class,
        ]);
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route(\App\Support\Panel::current(request()) === 'admin' ? 'admin.login' : 'login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();

            if ($status === 403) {
                \App\Support\Audit::record('akses_ditolak', 'http', null, $request->method().' '.$request->path());
            }
            $handled = [403, 404, 419, 429, 503];

            if (! app()->hasDebugModeEnabled()) {
                $handled[] = 500;
            }

            if (! in_array($status, $handled, true) || $request->expectsJson() || $request->is('api/*')) {
                return $response;
            }

            $detail = $status === 403 && $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
                ? $e->getMessage()
                : null;

            return Inertia::render('Error', ['status' => $status, 'detail' => $detail])
                ->toResponse($request)
                ->setStatusCode($status);
        });
    })->create();
