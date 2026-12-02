<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

/**
 * Ngôn ngữ NỘI DUNG đang soạn trong trang quản trị (vi | en | zh), lấy từ cookie mx_admin_lang do công tắc ở thanh trên đặt.
 * Không đổi ngôn ngữ của website hay giao diện quản trị; chỉ quyết định ô dịch nào đang hiển thị và danh sách hiện tên theo ngôn ngữ nào.
 */
class SetAdminLang
{
    public function handle(Request $request, Closure $next)
    {
        $lang = (string) $request->cookie('mx_admin_lang', 'vi');
        $lang = in_array($lang, ['vi', 'en', 'zh'], true) ? $lang : 'vi';
        $request->attributes->set('admin_lang', $lang);
        View::share('adminLang', $lang);
        app()->setLocale($lang);   // __() và ->t() trong trang quản trị dùng ngôn ngữ đã chọn (không ảnh hưởng website)

        return $next($request);
    }
}
