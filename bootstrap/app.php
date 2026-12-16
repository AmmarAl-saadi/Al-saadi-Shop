<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app =  Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('portal') || $request->is('portal/*')) {
                return route('portal.login');
            }
            return url('/login'); // Fallback for standard users
        });
        // $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);
        $middleware->alias([
            'scope' => \App\Http\Middleware\CheckForAllScopes::class,
            'social' => \App\Http\Middleware\SocialMiddleware::class,
            'portal.permission' => \App\Http\Middleware\CheckPortalPermission::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {

    })
    ->create();

//$app->register(Illuminate\Database\DatabaseServiceProvider::class);

return $app;
