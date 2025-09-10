<?php

use App\Http\Middleware\TestUser;
use App\Http\Middleware\ValidUser;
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
        // ! Aliasing middleware
        $middleware->alias([
            'IsUserValid' => ValidUser::class,
        ]);

        // ! Group Middleware
        // $middleware->appendToGroup('ok-user',[
        //     ValidUser::class,
        //     TestUser::class,
        // ]);

        // ! Global Middleware
        // $middleware->append(TestUser::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
