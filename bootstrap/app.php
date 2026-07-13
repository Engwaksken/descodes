<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'role' => \App\Http\Middleware\EnsurePortalRole::class,
        ]);

        // Two separate login pages exist (admin vs. venture/investor portal).
        // Send guests to whichever one matches the area they tried to access.
        $middleware->redirectGuestsTo(function ($request) {
            return $request->is('admin/*') || $request->is('admin')
                ? route('admin.login')
                : route('portal.login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
