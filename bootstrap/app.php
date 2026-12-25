<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Vercel meneruskan permintaan lewat proxy. Tanpa ini, tautan dibuat dengan http, bukan https.
        $middleware->trustProxies(at: '*');

        $middleware->alias(['role' => EnsureUserHasRole::class]);

        // Role diperiksa sebelum data dicari, supaya editor selalu mendapat 403, bukan 404.
        $middleware->prependToPriorityList(before: SubstituteBindings::class, prepend: EnsureUserHasRole::class);

        // Pengunjung yang belum login diarahkan ke route bernama login (bawaan Laravel).
        $middleware->redirectUsersTo(fn () => route('admin.dasbor'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
