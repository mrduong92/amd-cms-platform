<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    public const STATUSES = ['new' => 'Mới', 'contacted' => 'Đã gọi lại', 'quoted' => 'Đã báo giá', 'won' => 'Chốt đơn', 'lost' => 'Không chốt'];
    public const SOURCES = ['quote' => 'Danh sách báo giá', 'contact' => 'Form liên hệ', 'agent' => 'Đăng ký đại lý'];

    protected $guarded = [];
    public const CHANNELS = ['google-ads' => 'Google Ads', 'facebook-ads' => 'Facebook / Instagram Ads', 'tiktok-ads' => 'TikTok Ads', 'google' => 'Google (tìm kiếm)', 'facebook' => 'Facebook', 'zalo' => 'Zalo', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'email' => 'Email', 'referral' => 'Website khác', 'direct' => 'Truy cập trực tiếp'];

    protected $casts = ['extra' => 'array', 'tracking' => 'array'];

    /** Suy ra kênh từ dữ liệu "lần gần nhất" (UTM, gclid/fbclid, trang giới thiệu). */
    public static function channelOf(array $t): string
    {
        $src = strtolower((string) ($t['utm_source'] ?? ''));
        $med = strtolower((string) ($t['utm_medium'] ?? ''));
        $ref = strtolower((string) parse_url((string) ($t['referrer'] ?? ''), PHP_URL_HOST));
        $paid = in_array($med, ['cpc', 'ppc', 'paid', 'paidsocial', 'paid_social', 'display'], true);
        if (! empty($t['gclid']) || (str_contains($src, 'google') && $paid)) {
            return 'google-ads';
        }
        if (! empty($t['ttclid']) || (str_contains($src, 'tiktok') && $paid)) {
            return 'tiktok-ads';
        }
        if (! empty($t['fbclid']) || ((str_contains($src, 'facebook') || str_contains($src, 'instagram') || $src === 'fb' || $src === 'ig') && $paid)) {
            return 'facebook-ads';
        }
        if (in_array($med, ['email', 'e-mail', 'newsletter'], true)) {
            return 'email';
        }
        foreach (['zalo' => 'zalo', 'facebook' => 'facebook', 'tiktok' => 'tiktok', 'youtube' => 'youtube', 'google' => 'google', 'email' => 'email', 'mail' => 'email'] as $needle => $ch) {
            if ($src !== '' && str_contains($src, $needle)) {
                return $ch;
            }
        }
        if (! empty($t['zarsrc']) || str_contains($ref, 'zalo.me') || str_contains($ref, 'zalo.vn')) {
            return 'zalo';
        }
        foreach (['google.' => 'google', 'facebook.' => 'facebook', 'fb.com' => 'facebook', 'instagram.' => 'facebook', 'tiktok.' => 'tiktok', 'youtube.' => 'youtube', 'bing.' => 'google', 'coccoc.' => 'google'] as $needle => $ch) {
            if ($ref !== '' && str_contains($ref, $needle)) {
                return $ch;
            }
        }

        return $ref !== '' ? 'referral' : 'direct';
    }

    public function items() { return $this->hasMany(QuoteRequestItem::class); }
    public function assignee() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function zaloLogs() { return $this->hasMany(ZaloLog::class); }
}
