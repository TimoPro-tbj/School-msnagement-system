<?php

use App\Http\Middleware\EnsureSchoolHasTerm;
use App\Http\Middleware\EnsureSchoolDetailsCompleted;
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
            'school.completed' => EnsureSchoolDetailsCompleted::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\EnsureRole::class,
    ]);
})
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'school.completed' => EnsureSchoolDetailsCompleted::class,
            'has.term' => EnsureSchoolHasTerm::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();