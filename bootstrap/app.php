<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (HttpException $e, Request $request) {

            if ($e->getStatusCode() !== 403) {
                return null; // deja que Laravel maneje otros códigos
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'No tienes permiso para realizar esta acción.'
                ], 403);
            }

            return redirect()->route('dashboard')->with('flash', [
                'type' => 'danger',
                'title' => 'Acceso denegado',
                'message' => $e->getMessage() ?: 'No tienes permiso para realizar esta acción.',
            ]);
        });
    })->create();
