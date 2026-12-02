<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/**
 * Giao diện (HTML/JS) viết bằng tiếng Việt như prototype; với EN/中文 middleware này thay các chuỗi
 * khớp đúng khoá trong lang/{locale}.json (văn bản, alt/aria-label/placeholder, chuỗi trong <script>).
 * Nội dung lấy từ CMS đã được dịch sẵn bằng ->t(). Chuỗi chưa có bản dịch được ghi vào storage/logs/untranslated-{locale}.txt khi APP_DEBUG=true.
 */
class TranslateHtml
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        $admin = $request->is('admin*');
        // Trang quản trị dịch nhãn theo ngôn ngữ đang chọn ở công tắc VI/EN/中文; website theo ngôn ngữ của khách.
        $locale = $admin ? admin_lang() : app()->getLocale();
        $type = (string) $response->headers->get('Content-Type');
        // Trang Hướng dẫn là tài liệu dài tiếng Việt, không dịch bằng từ điển.
        if ($locale === 'vi' || ! str_contains($type, 'text/html') || $request->is('filemanager*', 'admin/huong-dan*')) {
            return $response;
        }

        $path = lang_path($locale.'.json');
        $dict = is_file($path) ? (json_decode(file_get_contents($path), true) ?: []) : [];
        $html = $response->getContent();
        $missing = [];

        // Nội dung ô nhập (<textarea>) không bao giờ được dịch: nó được gửi lại khi lưu form.
        $keep = [];
        $html = preg_replace_callback('/<textarea\b[^>]*>.*?<\/textarea>/su', function ($m) use (&$keep) {
            $keep[] = $m[0];

            return '<!--mxkeep'.(count($keep) - 1).'-->';
        }, $html);

        $look = function (string $raw) use ($dict, &$missing): ?string {
            $key = trim(html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($key === '') {
                return null;
            }
            if (isset($dict[$key])) {
                return $dict[$key];
            }
            if (preg_match('/[À-ỹĐđ]/u', $key) && mb_strlen($key) < 400) {
                $missing[$key] = true;
            }

            return null;
        };

        // 1) text node (và HTML nằm trong chuỗi JS): >text<
        $html = preg_replace_callback('/>([^<>]*[^\s<>][^<>]*)</u', function ($m) use ($look) {
            $t = $look($m[1]);
            if ($t === null) {
                return $m[0];
            }
            preg_match('/^(\s*)(.*?)(\s*)$/su', $m[1], $w);

            return '>'.$w[1].htmlspecialchars($t, ENT_NOQUOTES, 'UTF-8', false).$w[3].'<';
        }, $html);

        // 2) thuộc tính
        $html = preg_replace_callback('/\b(alt|aria-label|placeholder|title|aria-labelledby)="([^"]+)"/u', function ($m) use ($look) {
            $t = $look($m[2]);

            return $t === null ? $m[0] : $m[1].'="'.htmlspecialchars($t, ENT_COMPAT, 'UTF-8', false).'"';
        }, $html);

        // 3) chuỗi trong <script>
        $html = preg_replace_callback('/<script\b[^>]*>(.*?)<\/script>/su', function ($m) use ($look) {
            $js = preg_replace_callback('/(\')((?:[^\'\\\\\n]|\\\\.)+)\'|(")((?:[^"\\\\\n]|\\\\.)+)"/u', function ($s) use ($look) {
                $q = $s[1] !== '' ? "'" : '"';
                $inner = $s[1] !== '' ? $s[2] : $s[4];
                if (! preg_match('/[À-ỹĐđ]/u', $inner)) {
                    return $s[0];
                }
                $t = $look(stripcslashes($inner));

                return $t === null ? $s[0] : $q.addcslashes($t, $q.'\\').$q;
            }, $m[1]);

            return str_replace($m[1], $js, $m[0]);
        }, $html);

        if (config('app.debug') && $missing) {
            $file = storage_path('logs/untranslated-'.$locale.'.txt');
            $old = is_file($file) ? explode("\n", trim(file_get_contents($file))) : [];
            file_put_contents($file, implode("\n", array_unique(array_merge($old, array_keys($missing))))."\n");
        }

        $html = preg_replace_callback('/<!--mxkeep(\d+)-->/', fn ($m) => $keep[(int) $m[1]], $html);
        $response->setContent($html);

        return $response;
    }
}
