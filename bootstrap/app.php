<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: ['zalo/webhook']);
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'super' => \App\Http\Middleware\SuperAdminOnly::class,
            'admin.lang' => \App\Http\Middleware\SetAdminLang::class,
        ]);
        $middleware->encryptCookies(except: ['mx_admin_lang']);   // cookie do JS đặt (công tắc ngôn ngữ nội dung ở trang quản trị)
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\TranslateHtml::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
