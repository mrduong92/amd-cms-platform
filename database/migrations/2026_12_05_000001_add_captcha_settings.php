<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /** Cài đặt CAPTCHA (Cloudflare Turnstile / Google reCAPTCHA v3) cho form báo giá và đăng ký đại lý. */
    public function up(): void
    {
        $rows = [
            ['captcha_provider', 'none', 'select', 'Dịch vụ CAPTCHA', 1, 'Bật để chặn bot gửi form báo giá / đăng ký đại lý. Khách thật không phải bấm gì (chạy ẩn). Cần nhập Site key và Secret key bên dưới.'],
            ['captcha_site_key', '', 'text', 'Site key (công khai)', 2, 'Turnstile: Cloudflare Dashboard → Turnstile → Add widget (chế độ Managed). reCAPTCHA: Google reCAPTCHA Admin → tạo khóa loại v3.'],
            ['captcha_secret_key', '', 'text', 'Secret key (bí mật)', 3, 'Chỉ dùng ở máy chủ để xác minh. Không chia sẻ cho người ngoài.'],
        ];
        foreach ($rows as [$key, $value, $type, $label, $order, $desc]) {
            if (! Setting::where('key', $key)->exists()) {
                Setting::create(['key' => $key, 'value' => $value, 'type' => $type, 'group' => 'security', 'label' => $label, 'order' => $order, 'description' => $desc]);
            }
            Cache::forget("setting_{$key}");
        }
    }

    public function down(): void
    {
        Setting::whereIn('key', ['captcha_provider', 'captcha_site_key', 'captcha_secret_key'])->delete();
    }
};
