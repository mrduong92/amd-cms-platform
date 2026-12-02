<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Lưu nguồn khách (UTM, kênh) cho yêu cầu báo giá + cài đặt các mã theo dõi (GTM, Google Ads, TikTok, Clarity). */
    public function up(): void
    {
        Schema::table('quote_requests', function (Blueprint $t) {
            $t->json('tracking')->nullable()->after('extra');
        });

        $rows = [
            ['gtm_id', 'Google Tag Manager (Container ID)', 25, 'VD: GTM-XXXXXXX. Nếu dùng GTM để gắn GA4/Pixel thì để trống ô GA4 và Pixel bên dưới cho khỏi đếm trùng.'],
            ['google_ads_id', 'Google Ads (ID chuyển đổi)', 26, 'VD: AW-123456789. Để trống = không gắn.'],
            ['google_ads_lead_label', 'Google Ads — nhãn chuyển đổi khi khách gửi yêu cầu', 27, 'Phần sau dấu "/" của "send_to" trong đoạn mã chuyển đổi Google Ads. Chỉ cần khi chạy quảng cáo Google.'],
            ['tiktok_pixel_id', 'TikTok Pixel ID', 28, 'VD: C1ABCDEF2GHIJKLMNO. Để trống = không gắn.'],
            ['clarity_id', 'Microsoft Clarity (Project ID)', 29, 'Xem video ghi lại cách khách dùng website (miễn phí). VD: abcd1234ef. Để trống = không gắn.'],
        ];
        foreach ($rows as [$key, $label, $order, $desc]) {
            if (! Setting::where('key', $key)->exists()) {
                Setting::create(['key' => $key, 'value' => '', 'type' => 'text', 'group' => 'seo', 'label' => $label, 'order' => $order, 'description' => $desc]);
            }
            Cache::forget("setting_{$key}");
        }
    }

    public function down(): void
    {
        Schema::table('quote_requests', function (Blueprint $t) {
            $t->dropColumn('tracking');
        });
        Setting::whereIn('key', ['gtm_id', 'google_ads_id', 'google_ads_lead_label', 'tiktok_pixel_id', 'clarity_id'])->delete();
    }
};
