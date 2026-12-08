<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        if (getenv('VERCEL_CONTAINER') === '1') {
            $middleware->trustProxies(at: '*', headers: Request::HEADER_X_FORWARDED_PROTO);
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $exception, Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi telah kedaluwarsa. Muat ulang halaman lalu coba lagi.',
                ], 419);
            }

            if ($request->is('admin/logout')) {
                return redirect()->route('scanner')->with('status', 'Sesi admin telah berakhir. Anda sudah kembali ke halaman scan siswa.');
            }

            if ($request->is('admin', 'admin/*')) {
                return redirect()->route('admin.login')->with('error', 'Sesi telah kedaluwarsa. Silakan login kembali.');
            }

            return redirect()->route('scanner')->with('status', 'Sesi telah kedaluwarsa. Silakan coba kembali.');
        });
    })->create();
