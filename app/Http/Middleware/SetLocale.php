<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale') ?: (setting('default_locale') ?: 'vi');
        app()->setLocale(array_key_exists($locale, config('mixiang.locales')) ? $locale : 'vi');

        return $next($request);
    }
}
