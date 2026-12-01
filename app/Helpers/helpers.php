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


if (!function_exists('hl')) {
    /** Làm nổi cụm từ khóa: "Gốm sứ in logo *cho từng mục đích*" -> <span class="text-primary">…</span> (đã escape HTML). */
    function hl(?string $text, string $class = 'text-primary'): \Illuminate\Support\HtmlString
    {
        $safe = e((string) $text);

        return new \Illuminate\Support\HtmlString(preg_replace('/\*(.+?)\*/u', '<span class="'.e($class).'">$1</span>', $safe));
    }
}
