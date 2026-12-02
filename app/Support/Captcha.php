<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Chống spam cho form công khai: Cloudflare Turnstile hoặc Google reCAPTCHA v3 (chọn ở Cài đặt → Chống spam).
 * Chưa chọn dịch vụ hoặc thiếu khóa = tắt. Lỗi mạng khi gọi dịch vụ xác minh thì cho qua (ghi log) để không chặn khách thật.
 */
class Captcha
{
    /** Cấu hình cho trình duyệt, hoặc null nếu đang tắt. */
    public static function config(): ?array
    {
        $p = (string) setting('captcha_provider');
        $site = trim((string) setting('captcha_site_key'));
        $secret = trim((string) setting('captcha_secret_key'));
        if (! in_array($p, ['turnstile', 'recaptcha'], true) || $site === '' || $secret === '') {
            return null;
        }

        return ['provider' => $p, 'site_key' => $site];
    }

    public static function verify(Request $request): bool
    {
        $cfg = self::config();
        if (! $cfg) {
            return true;
        }
        $token = (string) $request->input('captcha_token', '');
        if ($token === '') {
            return false;
        }
        $secret = trim((string) setting('captcha_secret_key'));
        try {
            if ($cfg['provider'] === 'turnstile') {
                $r = Http::asForm()->timeout(8)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', ['secret' => $secret, 'response' => $token, 'remoteip' => $request->ip()]);

                return (bool) $r->json('success');
            }
            $r = Http::asForm()->timeout(8)->post('https://www.google.com/recaptcha/api/siteverify', ['secret' => $secret, 'response' => $token, 'remoteip' => $request->ip()]);

            return (bool) $r->json('success') && (float) $r->json('score', 0) >= 0.5 && $r->json('action') === 'lead';
        } catch (\Throwable $e) {
            Log::warning('Captcha verify unavailable: '.$e->getMessage());

            return true;
        }
    }
}
