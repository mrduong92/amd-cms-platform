<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /** Bỏ các cài đặt thừa: mã nhúng bản đồ / fanpage (tự dựng từ địa chỉ kho và link Facebook), Messenger, Instagram. */
    public function up(): void
    {
        foreach (['contact_map_embed', 'fanpage_embed', 'social_messenger', 'social_instagram'] as $k) {
            Setting::where('key', $k)->delete();
            Cache::forget("setting_{$k}");
        }
        // Link Google Maps: để trống = tự tạo từ địa chỉ kho (trước đây là link tìm kiếm cố định), cập nhật nhãn/mô tả cho đúng vai trò
        Setting::where('key', 'contact_map_url')->update([
            'label' => 'Link nút "Mở Google Maps" (không bắt buộc)',
            'description' => 'Bản đồ trên website tự dựng từ địa chỉ kho. Ô này chỉ dùng cho nút "Mở Google Maps" ở footer: để trống = tự tạo link từ địa chỉ kho; muốn ghim đúng điểm thì dán link chia sẻ của Google Maps.',
        ]);
        Setting::where('key', 'contact_map_url')->where('value', 'like', 'https://maps.google.com/?q=%')->update(['value' => '']);
        Cache::forget('setting_contact_map_url');
    }

    public function down(): void
    {
    }
};
