<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;

trait HandlesTranslations
{
    /**
     * Gắn bản dịch EN/中文 (form gửi translations[en][field]) vào dữ liệu đã validate, đồng thời làm sạch HTML
     * của các trường kiểu 'editor' (cả bản tiếng Việt lẫn bản dịch).
     */
    protected function withTranslations(Request $request, array $validated, string $model): array
    {
        $fields = $model::TRANSLATABLE;
        foreach ($fields as $name => $type) {
            if ($type === 'editor' && isset($validated[$name])) {
                $validated[$name] = HtmlSanitizer::clean($validated[$name]);
            }
        }
        $out = [];
        foreach (['en', 'zh'] as $lang) {
            foreach ($fields as $name => $type) {
                $v = trim((string) $request->input("translations.$lang.$name", ''));
                if ($v === '') {
                    continue;
                }
                $out[$lang][$name] = $type === 'editor' ? HtmlSanitizer::clean($v) : $v;
            }
        }
        $validated['translations'] = $out ?: null;

        return $validated;
    }

    /** URL do lfm trả về -> đường dẫn tương đối trong storage (lưu DB). */
    protected function storagePath(?string $url): ?string
    {
        if (is_string($url) && str_starts_with($url, '/images/')) {
            return $url;   // ảnh mẫu nằm trong public/images, không phải file trong storage
        }
        if (empty($url)) {
            return null;
        }
        if (!str_starts_with($url, 'http')) {
            return ltrim($url, '/');
        }
        $path = parse_url($url)['path'] ?? '';

        return ltrim(preg_replace('#^/storage/#', '', $path), '/');
    }
}
