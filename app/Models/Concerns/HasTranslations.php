<?php

namespace App\Models\Concerns;

/**
 * Hai kiểu lưu đa ngôn ngữ, cùng một cách đọc: $model->t('name').
 *  1) Model có sẵn (Product, Category, Post…): cột gốc = tiếng Việt, bản dịch ở cột JSON `translations` {"en": {"name": ..}, "zh": {..}}.
 *  2) Model mới (Document, Video, Review): bản thân cột là JSON {"vi": .., "en": .., "zh": ..}.
 * Thiếu bản dịch thì lùi về tiếng Việt.
 */
trait HasTranslations
{
    public function t(string $field, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();
        $v = $this->getAttribute($field);

        if (is_array($v)) {
            return (string) (($v[$locale] ?? '') ?: ($v['vi'] ?? ''));
        }
        if ($locale === 'vi') {
            return (string) $v;
        }
        $tr = $this->getAttribute('translations');

        return (string) ((is_array($tr) ? ($tr[$locale][$field] ?? '') : '') ?: $v);
    }
}
