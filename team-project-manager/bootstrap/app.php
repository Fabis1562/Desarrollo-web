<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $handleExpired = function (Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tu sesión expiró. Recarga la página.'], 419);
            }

            if ($request->is('logout')) {
                if (! auth()->check()) {
                    return redirect()
                        ->route('login')
                        ->with('info', 'Tu sesión ya había finalizado. Inicia sesión nuevamente.');
                }

                return redirect()
                    ->back()
                    ->with('info', 'La página había expirado. Haz clic nuevamente en "Cerrar sesión".');
            }

            if (! auth()->check()) {
                return redirect()
                    ->route('login')
                    ->with('info', 'Tu sesión expiró por inactividad. Inicia sesión nuevamente.');
            }

            return redirect()
                ->back()
                ->withInput($request->except(['password', 'password_confirmation', '_token']))
                ->with('error', 'El formulario expiró por inactividad. Inténtalo de nuevo.');
        };

        $exceptions->render(function (TokenMismatchException $e, Request $request) use ($handleExpired) {
            return $handleExpired($request);
        });

        $exceptions->render(function (HttpException $e, Request $request) use ($handleExpired) {
            if ($e->getStatusCode() === 419) {
                return $handleExpired($request);
            }

            return null;
        });
    })->create();
