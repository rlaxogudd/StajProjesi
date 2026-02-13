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
    ->withMiddleware(function (Middleware $middleware): void {
        // Web rotaları için geçerli olacak Middleware'ları buraya ekliyoruz.
        // 'append' kullanarak varolan web middleware listesine yeni bir tane ekliyoruz.
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class, // <-- Bu satırı ekleyin
        ]);

        // Eğer API rotaları için de dil ayarı gerekiyorsa, 'api' grubuna da ekleyebilirsiniz:
        // $middleware->api(append: [
        //     \App\Http\Middleware\SetLocale::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
