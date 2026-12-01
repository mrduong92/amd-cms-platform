<?php

namespace App\Support;

/**
 * Làm sạch HTML do người dùng CMS soạn (TinyMCE) trước khi lưu: giữ định dạng cơ bản, bỏ script/iframe/sự kiện on*,
 * chỉ cho phép liên kết http(s)/mailto/tel/đường dẫn nội bộ. Nội dung này được in ra trang khách bằng {!! !!}.
 */
class HtmlSanitizer
{
    private const ALLOWED = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'sub', 'sup', 'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'blockquote', 'a', 'img',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'figure', 'figcaption', 'span', 'div', 'hr', 'pre', 'code'];
    private const DROP_WITH_CONTENT = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'svg', 'math', 'noscript', 'template'];
    private const ATTRS = ['a' => ['href', 'title', 'target'], 'img' => ['src', 'alt', 'title', 'width', 'height'], 'td' => ['colspan', 'rowspan'], 'th' => ['colspan', 'rowspan']];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $dom = new \DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="mx-root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        $root = $dom->getElementById('mx-root') ?? $dom->documentElement;

        self::walk($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    private static function walk(\DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof \DOMComment) {
                $node->removeChild($child);
                continue;
            }
            if (! $child instanceof \DOMElement) {
                continue;
            }
            $tag = strtolower($child->tagName);
            if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                $node->removeChild($child);
                continue;
            }
            self::walk($child);
            if (! in_array($tag, self::ALLOWED, true)) {
                // thẻ lạ: giữ nội dung bên trong, bỏ thẻ
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }
            self::cleanAttributes($child, $tag);
        }
    }

    private static function cleanAttributes(\DOMElement $el, string $tag): void
    {
        $allowed = self::ATTRS[$tag] ?? [];
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            $val = trim($attr->value);
            if ($name === 'style') {
                $style = self::cleanStyle($val);
                $style === '' ? $el->removeAttribute('style') : $el->setAttribute('style', $style);
                continue;
            }
            if (! in_array($name, $allowed, true)) {
                $el->removeAttribute($attr->name);
                continue;
            }
            if (in_array($name, ['href', 'src'], true) && ! preg_match('#^(https?:|mailto:|tel:|/(?!/)|\#)#i', $val)) {
                $el->removeAttribute($attr->name);
            }
        }
        if ($tag === 'a') {
            if ($el->getAttribute('target') === '_blank') {
                $el->setAttribute('rel', 'noopener noreferrer');
            } else {
                $el->removeAttribute('target');
            }
        }
        if ($tag === 'img' && ! $el->hasAttribute('src')) {
            $el->parentNode?->removeChild($el);
        }
    }

    /** Chỉ giữ căn lề và kích thước; bỏ mọi thứ khác (url(), expression…). */
    private static function cleanStyle(string $style): string
    {
        $keep = [];
        foreach (explode(';', $style) as $decl) {
            if (! str_contains($decl, ':')) {
                continue;
            }
            [$prop, $val] = array_map('trim', explode(':', $decl, 2));
            $prop = strtolower($prop);
            if ($prop === 'text-align' && preg_match('/^(left|right|center|justify)$/i', $val)) {
                $keep[] = "text-align: {$val}";
            } elseif (in_array($prop, ['width', 'height'], true) && preg_match('/^\d{1,4}(\.\d+)?(px|%)$/', $val)) {
                $keep[] = "{$prop}: {$val}";
            }
        }

        return implode('; ', $keep);
    }
}
