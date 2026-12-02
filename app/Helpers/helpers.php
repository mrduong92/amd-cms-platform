<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * Get a setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('settings')) {
    /**
     * Get all settings for a group
     *
     * @param string $group
     * @return \Illuminate\Support\Collection
     */
    function settings(string $group): \Illuminate\Support\Collection
    {
        return Setting::where('group', $group)->pluck('value', 'key');
    }
}


if (!function_exists('storage_url')) {
    /** Đường dẫn ảnh/tài liệu lưu trong storage (lfm) -> URL công khai; http(s) và "/" giữ nguyên. */
    function storage_url(?string $path): string
    {
        if (!$path) {
            return '';
        }

        return preg_match('#^(https?:)?//|^/#', $path) ? $path : asset('storage/'.ltrim($path, '/'));
    }
}

if (!function_exists('tr')) {
    /** Lấy chuỗi từ mảng đa ngôn ngữ ['vi'=>..,'en'=>..,'zh'=>..] theo ngôn ngữ hiện tại, thiếu thì dùng tiếng Việt. */
    function tr(?array $v): string
    {
        return (string) (($v[app()->getLocale()] ?? null) ?: ($v['vi'] ?? ''));
    }
}

if (!function_exists('hotline_tel')) {
    function hotline_tel(): string
    {
        return preg_replace('/\D/', '', (string) (setting('contact_hotline') ?: setting('contact_phone', '')));
    }
}

if (!function_exists('zalo_no')) {
    function zalo_no(): string
    {
        return preg_replace('/\D/', '', (string) (setting('contact_zalo_phone') ?: setting('contact_hotline') ?: setting('contact_phone', '')));
    }
}

if (!function_exists('ct')) {
    /** Chữ trang chủ sửa được trong CMS (Nội dung trang chủ); chưa sửa thì dùng chữ mặc định trong config/mixiang.php. */
    function ct(string $key, array $replace = []): string
    {
        static $defaults = null;
        $defaults ??= collect(config('mixiang.content'))->flatMap(fn ($g) => collect($g)->map(fn ($i) => $i[1]))->all();
        $loc = app()->getLocale();
        $raw = setting('content.'.$key);
        $v = is_string($raw) && $raw !== '' ? json_decode($raw, true) : (is_array($raw) ? $raw : null);
        $text = is_array($v) ? (($v[$loc] ?? '') ?: ($v['vi'] ?? '')) : '';
        $text = $text !== '' ? $text : ($loc === 'vi' ? ($defaults[$key] ?? '') : __($defaults[$key] ?? ''));
        foreach ($replace as $k => $val) {
            $text = str_replace(':'.$k, (string) $val, $text);
        }

        return $text;
    }
}


if (!function_exists('mx_list_defaults')) {
    /** Mục mặc định của danh sách lặp $name: mỗi mục [icon?, trường => ['vi','en','zh']]; lấy từ khóa chữ cũ (đã sửa) hoặc chữ mặc định + bản dịch có sẵn. */
    function mx_list_defaults(string $name): array
    {
        $def = config('mixiang.content_lists')[$name] ?? null;
        if (!$def) {
            return [];
        }
        $flat = collect(config('mixiang.content'))->flatMap(fn ($g) => collect($g)->map(fn ($i) => $i[1]))->all();
        $items = [];
        for ($i = 1; $i <= $def['count']; $i++) {
            $it = [];
            foreach ($def['fields'] as $f => [$label, $kind]) {
                if ($kind === 'icon') {
                    $it[$f] = $def['icons'][$i - 1] ?? '';
                    continue;
                }
                $key = str_replace('{i}', (string) $i, $def['keys'][$f]);
                $raw = setting('content.'.$key);
                $saved = is_string($raw) && $raw !== '' ? (json_decode($raw, true) ?: []) : [];
                $vi = (string) ($flat[$key] ?? '');
                $row = ['vi' => $saved['vi'] ?? $vi];
                foreach (['en', 'zh'] as $l) {
                    $tr = $vi !== '' ? __($vi, [], $l) : '';
                    $row[$l] = $saved[$l] ?? ($tr !== $vi ? $tr : '');
                }
                $it[$f] = $row;
            }
            $items[] = $it;
        }

        return $items;
    }
}

if (!function_exists('cl')) {
    /** Danh sách lặp đã chọn đúng ngôn ngữ: cl('why') -> [['icon'=>..,'t'=>..,'d'=>..], ...]. ":n" được thay bằng $replace['n']. */
    function cl(string $name, array $replace = []): array
    {
        $def = config('mixiang.content_lists')[$name] ?? null;
        if (!$def) {
            return [];
        }
        $raw = setting('list.'.$name);
        $saved = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
        $items = is_array($saved) ? $saved : mx_list_defaults($name);
        $loc = app()->getLocale();
        $out = [];
        foreach ($items as $it) {
            $row = [];
            foreach ($def['fields'] as $f => [$label, $kind]) {
                $v = $it[$f] ?? '';
                if ($kind !== 'icon') {
                    $v = is_array($v) ? (($v[$loc] ?? '') ?: ($v['vi'] ?? '')) : (string) $v;
                    foreach ($replace as $k => $val) {
                        $v = str_replace(':'.$k, (string) $val, $v);
                    }
                }
                $row[$f] = $v;
            }
            $out[] = $row;
        }

        return $out;
    }
}

if (!function_exists('hl')) {
    /** Làm nổi cụm từ khóa: "Gốm sứ in logo *cho từng mục đích*" -> <span class="text-primary">…</span> (đã escape HTML). */
    function hl(?string $text, string $class = 'text-primary'): \Illuminate\Support\HtmlString
    {
        $safe = e((string) $text);

        return new \Illuminate\Support\HtmlString(preg_replace('/\*(.+?)\*/u', '<span class="'.e($class).'">$1</span>', $safe));
    }
}

if (!function_exists('embed_src')) {
    /**
     * Lấy link nhúng (src) từ ô quản trị: nhận cả link trơn lẫn đoạn <iframe ...> dán từ Facebook/Google Maps.
     * Chỉ chấp nhận https và đúng tên miền cho phép; trả '' nếu không hợp lệ (không bao giờ in nguyên HTML người nhập).
     */
    function embed_src(?string $raw, array $hosts): string
    {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return '';
        }
        if (preg_match('/src\s*=\s*["\']([^"\']+)["\']/i', $raw, $m)) {
            $raw = html_entity_decode($m[1]);
        }
        $u = parse_url($raw);
        if (!$u || ($u['scheme'] ?? '') !== 'https' || empty($u['host'])) {
            return '';
        }
        foreach ($hosts as $h) {
            if ($u['host'] === $h || str_ends_with($u['host'], '.'.$h)) {
                return $raw;
            }
        }

        return '';
    }
}

if (!function_exists('fanpage_src')) {
    /** Link khung Facebook Page plugin, dựng từ link Fanpage ở Cài đặt → Mạng xã hội → Facebook (social_facebook). */
    function fanpage_src(int $w = 340, int $h = 360): string
    {
        $fb = trim((string) setting('social_facebook'));
        if ($fb === '') {
            return '';
        }

        return 'https://www.facebook.com/plugins/page.php?'.http_build_query(['href' => $fb, 'tabs' => 'timeline', 'width' => $w, 'height' => $h, 'small_header' => 'true', 'adapt_container_width' => 'true', 'hide_cover' => 'false', 'show_facepile' => 'true']);
    }
}

if (!function_exists('map_src')) {
    /** Link khung Google Maps, dựng từ địa chỉ kho (hoặc địa chỉ văn phòng) ở Cài đặt → Liên hệ. */
    function map_src(): string
    {
        $addr = trim((string) (setting('contact_warehouse_address') ?: setting('contact_address')));

        return $addr === '' ? '' : 'https://www.google.com/maps?'.http_build_query(['q' => $addr, 'output' => 'embed', 'hl' => app()->getLocale() === 'vi' ? 'vi' : 'en']);
    }
}

if (!function_exists('admin_lang')) {
    /** Ngôn ngữ nội dung đang soạn trong trang quản trị: vi | en | zh. */
    function admin_lang(): string
    {
        return (string) (request()->attributes->get('admin_lang') ?: 'vi');
    }
}

if (!function_exists('map_link')) {
    /** Link nút "Mở Google Maps": link nhập tay ở Cài đặt (contact_map_url) hoặc tự tạo từ địa chỉ kho. */
    function map_link(): string
    {
        $u = trim((string) setting('contact_map_url'));
        if ($u !== '') {
            return $u;
        }
        $addr = trim((string) (setting('contact_warehouse_address') ?: setting('contact_address')));

        return $addr === '' ? '' : 'https://www.google.com/maps/search/?'.http_build_query(['api' => 1, 'query' => $addr]);
    }
}
