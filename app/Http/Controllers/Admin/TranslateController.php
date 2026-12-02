<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * Dịch tự động Việt -> Anh/Trung, tính hạn mức 500.000 ký tự/tháng (theo phương án).
 * Cần GOOGLE_TRANSLATE_KEY (Google Cloud Translation v2). Không có khóa thì báo rõ, không dịch giả.
 */
class TranslateController extends Controller
{
    public const MONTHLY_LIMIT = 500000;

    public static function usage(): array
    {
        $raw = Setting::get('translate_usage');
        $u = is_string($raw) ? (json_decode($raw, true) ?: []) : [];
        $m = now()->format('Y-m');

        return ['month' => $m, 'chars' => (int) (($u['month'] ?? null) === $m ? ($u['chars'] ?? 0) : 0), 'limit' => self::MONTHLY_LIMIT];
    }

    public function translate(Request $request)
    {
        $texts = (array) $request->input('texts', []);
        $key = config('services.google_translate.key');
        if (! $key) {
            return response()->json(['error' => 'Chưa cấu hình GOOGLE_TRANSLATE_KEY trong file .env nên chưa dịch tự động được. Bạn vẫn nhập tay bản EN/中文.'], 422);
        }
        // Chỉ dịch ngôn ngữ được yêu cầu (mặc định cả hai) để không tốn hạn mức vô ích
        $targets = array_values(array_intersect(['en', 'zh'], (array) $request->input('langs', ['en', 'zh']))) ?: ['en', 'zh'];
        $chars = array_sum(array_map(fn ($t) => mb_strlen((string) $t), $texts)) * count($targets);
        $usage = self::usage();
        if ($usage['chars'] + $chars > self::MONTHLY_LIMIT) {
            return response()->json(['error' => 'Đã hết hạn mức dịch tự động tháng này (500.000 ký tự).'], 429);
        }

        $out = [];
        foreach (array_intersect_key(['en' => 'en', 'zh' => 'zh-CN'], array_flip($targets)) as $lang => $code) {
            $res = Http::timeout(15)->post('https://translation.googleapis.com/language/translate/v2?key='.$key, [
                'q' => array_values($texts), 'source' => 'vi', 'target' => $code, 'format' => $request->input('format') === 'html' ? 'html' : 'text',
            ]);
            if (! $res->successful()) {
                return response()->json(['error' => 'Dịch vụ dịch trả lỗi: '.$res->status()], 502);
            }
            $out[$lang] = collect($res->json('data.translations'))->pluck('translatedText')->all();
        }
        Setting::set('translate_usage', json_encode(['month' => $usage['month'], 'chars' => $usage['chars'] + $chars]));

        return response()->json($out);
    }
}
