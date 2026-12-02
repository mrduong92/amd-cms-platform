<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Ngôn ngữ: ?lang=en|zh|vi trên URL (để công cụ tìm kiếm thấy từng bản ngôn ngữ, khớp hreflang) > phiên làm việc > mặc định ở Cài đặt.
 * Có ?lang hợp lệ thì ghi nhớ vào phiên để khách duyệt tiếp không phải gõ lại.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $valid = array_keys(config('mixiang.locales'));
        $q = $request->query('lang');
        if (is_string($q) && in_array($q, $valid, true)) {
            session(['locale' => $q]);
            $locale = $q;
        } else {
            $locale = session('locale') ?: (setting('default_locale') ?: 'vi');
        }
        app()->setLocale(in_array($locale, $valid, true) ? $locale : 'vi');

        return $next($request);
    }
}
