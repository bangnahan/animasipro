<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Webhook Tripay diverifikasi dengan HMAC, bukan CSRF.
        $middleware->validateCsrfTokens(except: ["tripay/callback"]);
        // Cookie Meta (_fbp/_fbc) dibuat oleh pixel di browser, jadi jangan didekripsi Laravel.
        $middleware->encryptCookies(except: ["_fbp", "_fbc"]);
        $middleware->trustProxies(at: "*");
        // Tamu yang membuka /admin diarahkan ke halaman masuk milik panel, bukan rute "login" bawaan.
        $middleware->redirectGuestsTo(fn () => route("masuk"));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
