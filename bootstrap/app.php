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
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Otomatis membaca notifikasi sesuai fitur yang dibuka.
        $middleware->web(append: [
            \App\Http\Middleware\ReadFeatureNotifications::class,
        ]);

        // Mengarahkan pengguna yang sudah login sesuai jenis akun.
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();

            if ($user && $user->isOwner()) {
                return route('owner.dashboard');
            }

            return route('dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
