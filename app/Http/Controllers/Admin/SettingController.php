<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /** Thứ tự và tên các nhóm cài đặt (nhóm lạ vẫn hiện ở cuối). */
    public const GROUPS = [
        'general' => ['Chung', 'bi-gear', 'Cài đặt chung'],
        'appearance' => ['Giao diện', 'bi-palette', 'Giao diện (logo, ảnh header, favicon)'],
        'contact' => ['Liên hệ', 'bi-telephone', 'Thông tin liên hệ'],
        'social' => ['Mạng xã hội', 'bi-share', 'Mạng xã hội'],
        'seo' => ['SEO & theo dõi', 'bi-search', 'SEO, theo dõi và mã tùy chỉnh'],
        'security' => ['Chống spam', 'bi-shield-check', 'Chống spam (CAPTCHA) cho form báo giá / đại lý'],
        'footer' => ['Footer', 'bi-layout-text-sidebar', 'Cài đặt Footer'],
    ];

    public function index(Request $request)
    {
        $group = $request->get('group', 'general');
        $settings = Setting::getByGroup($group);
        $present = Setting::distinct()->pluck('group')->all();
        $groups = collect(array_keys(self::GROUPS))->filter(fn ($g) => in_array($g, $present, true))->merge(collect($present)->diff(array_keys(self::GROUPS)))->values();
        $meta = self::GROUPS;

        return view('admin.settings.index', compact('settings', 'groups', 'group', 'meta'));
    }

    public function update(Request $request)
    {
        $group = (string) $request->input('group', 'general');
        $settings = Setting::where('group', $group)->get();

        foreach ($settings as $setting) {
            $key = $setting->key;
            if ($setting->type === 'boolean') {
                $value = $request->boolean($key) ? '1' : '0';
            } elseif (! $request->exists($key)) {
                continue;
            } else {
                $value = $request->input($key);
                if ($setting->type === 'image') {
                    $value = $this->path($value);   // ảnh chọn từ File Manager
                } elseif ($setting->type === 'select') {
                    $opts = array_keys(config('mixiang.setting_options.'.$key, []));
                    $value = in_array($value, $opts, true) ? $value : ($opts[0] ?? '');
                } elseif ($setting->type === 'number') {
                    $value = $value === null || $value === '' ? '' : (string) max(0, (int) $value);
                }
            }
            Setting::set($key, $value);
        }

        return redirect()->route('admin.settings.index', ['group' => $group])->with('success', 'Cài đặt đã được lưu.');
    }

    /** URL do File Manager trả về -> đường dẫn tương đối trong storage. */
    private function path(?string $url): ?string
    {
        if (is_string($url) && str_starts_with($url, '/images/')) {
            return $url;   // ảnh mẫu nằm trong public/images, không phải file trong storage
        }
        if (empty($url)) {
            return null;
        }
        if (! str_starts_with($url, 'http')) {
            return ltrim(preg_replace('#^/?storage/#', '', $url), '/') ?: $url;
        }

        return ltrim(preg_replace('#^/storage/#', '', parse_url($url)['path'] ?? ''), '/');
    }
}
