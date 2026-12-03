<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * Lấy thông tin video từ link (best-effort): tiêu đề, ảnh bìa, thời lượng.
 *  - YouTube: đủ cả ba.
 *  - Facebook (video, reel, fb.watch): ảnh bìa + thời lượng (Facebook không trả tiêu đề).
 *  - Vimeo: đủ cả ba.
 * Chỉ nhận link https của các tên miền trong danh sách cho phép (chống SSRF); ảnh tải về phải đúng định dạng ảnh, tối đa 6MB.
 */
class VideoMeta
{
    private const HOSTS = ['youtube.com', 'youtu.be', 'facebook.com', 'fb.watch', 'vimeo.com'];
    private const IMG_HOSTS = ['ytimg.com', 'fbcdn.net', 'vimeocdn.com'];
    private const UA_BOT = 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)';
    private const UA_WEB = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36';

    /** @return array{provider:string,title:?string,duration:?string,image:?string,portrait:bool,notes:array<string>} */
    public function fetch(string $url): array
    {
        $out = ['provider' => '', 'title' => null, 'duration' => null, 'image' => null, 'portrait' => false, 'notes' => [], 'url' => null];
        $url = trim($url);
        if (!$this->allowed($url)) {
            $out['notes'][] = 'Link không hợp lệ hoặc không thuộc YouTube / Facebook / Vimeo.';

            return $out;
        }
        $host = parse_url($url, PHP_URL_HOST);
        try {
            if (preg_match('/(^|\.)facebook\.com$|(^|\.)fb\.watch$/', $host)) {
                $resolved = $this->resolveShare($url);
                if ($resolved !== $url) {
                    $out['notes'][] = 'Đã đổi link chia sẻ Facebook sang link video gốc để phát được trên website.';
                }
                $url = $out['url'] = $resolved;
            }
            if (preg_match('/(^|\.)youtube\.com$|(^|\.)youtu\.be$/', $host)) {
                $this->youtube($url, $out);
            } elseif (preg_match('/(^|\.)facebook\.com$|(^|\.)fb\.watch$/', $host)) {
                $this->facebook($url, $out);
            } else {
                $this->vimeo($url, $out);
            }
        } catch (\Throwable $e) {
            $out['notes'][] = 'Không kết nối được tới máy chủ video: '.$e->getMessage();
        }

        return $out;
    }

    /** Link nhúng/portrait của một URL video (dùng cho cả admin lẫn front). */
    public static function isPortrait(string $url): bool
    {
        return (bool) preg_match('#facebook\.com/reel/|/shorts/#i', $url);
    }

    /**
     * Link chia sẻ của Facebook (…/share/r/ID, …/share/v/ID) là link chuyển hướng, khung phát nhúng không mở được.
     * Đi theo chuyển hướng (tối đa 4 bước, chỉ trong tên miền Facebook) tới link video gốc (…/reel/ID, …/watch/?v=ID).
     */
    public function resolveShare(string $url): string
    {
        if (! preg_match('#^https://([a-z0-9-]+\.)?facebook\.com/share/(r|v|reel|video)/#i', $url)) {
            return $url;
        }
        $cur = $url;
        for ($i = 0; $i < 4; $i++) {
            $r = Http::withoutRedirecting()->timeout(12)->withUserAgent(self::UA_BOT)->get($cur);
            $loc = $r->header('Location');
            if (! $r->redirect() || ! $loc) {
                break;
            }
            $next = str_starts_with($loc, 'http') ? $loc : 'https://www.facebook.com'.$loc;
            if (! $this->allowed($next)) {
                break;
            }
            $cur = $next;
            if (preg_match('#facebook\.com/(reel/\d+|[^/]+/videos/\d+|watch/?\?v=\d+|video\.php\?v=\d+)#i', $cur)) {
                break;
            }
        }
        if ($cur === $url) {
            return $url;
        }
        $p = parse_url($cur);
        $q = [];
        parse_str($p['query'] ?? '', $q);
        $keep = isset($q['v']) ? '?v='.preg_replace('/\D/', '', (string) $q['v']) : '';

        return 'https://'.$p['host'].rtrim($p['path'] ?? '', '/').$keep;
    }

    private function allowed(string $url): bool
    {
        $p = parse_url($url);
        if (!$p || ($p['scheme'] ?? '') !== 'https' || empty($p['host'])) {
            return false;
        }
        foreach (self::HOSTS as $h) {
            if ($p['host'] === $h || str_ends_with($p['host'], '.'.$h)) {
                return true;
            }
        }

        return false;
    }

    private function youtube(string $url, array &$out): void
    {
        $out['provider'] = 'youtube';
        if (!preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([\w-]{6,})~', $url, $m)) {
            $out['notes'][] = 'Không nhận ra mã video YouTube trong link.';

            return;
        }
        $id = $m[1];
        $out['portrait'] = str_contains($url, '/shorts/');
        $html = Http::timeout(12)->withUserAgent(self::UA_WEB)->get('https://www.youtube.com/watch?v='.$id)->body();
        if (preg_match('/"lengthSeconds":"(\d+)"/', $html, $d)) {
            $out['duration'] = $this->fmt((int) $d[1]);
        }
        if (preg_match('/<meta property="og:title" content="([^"]*)"/', $html, $t)) {
            $out['title'] = html_entity_decode($t[1], ENT_QUOTES);
        }
        foreach (["https://i.ytimg.com/vi/$id/maxresdefault.jpg", "https://i.ytimg.com/vi/$id/hqdefault.jpg"] as $img) {
            if ($out['image'] = $this->download($img)) {
                break;
            }
        }
    }

    private function facebook(string $url, array &$out): void
    {
        $out['provider'] = 'facebook';
        $out['portrait'] = self::isPortrait($url);
        // Ảnh bìa: og:image của trang video (chỉ trả cho User-Agent của crawler); link ảnh có hạn nên tải về lưu hẳn.
        $html = Http::timeout(15)->withUserAgent(self::UA_BOT)->get($url)->body();
        if (preg_match('/<meta property="og:image" content="([^"]+)"/', $html, $m) && ($p = $this->download(html_entity_decode($m[1])))) {
            $out['image'] = $p;
        } else {
            $out['notes'][] = 'Facebook không trả ảnh bìa (video riêng tư hoặc đã bị giới hạn) — hãy chọn ảnh bìa thủ công.';
        }
        if (preg_match('/<meta property="og:title" content="([^"]+)"/', $html, $m)) {
            $out['title'] = $this->cleanTitle(html_entity_decode($m[1], ENT_QUOTES));
        }
        // Thời lượng: nằm trong manifest DASH của trang plugin nhúng.
        $pl = Http::timeout(15)->withUserAgent(self::UA_WEB)->get('https://www.facebook.com/plugins/video.php?show_text=false&href='.urlencode($url))->body();
        if (preg_match('/mediaPresentationDuration=\\\\?"PT(?:(\d+)H)?(?:(\d+)M)?([\d.]+)S/', $pl, $d)) {
            $out['duration'] = $this->fmt((int) $d[1] * 3600 + (int) $d[2] * 60 + (int) round((float) $d[3]));
        } else {
            $out['notes'][] = 'Không đọc được thời lượng từ Facebook — có thể nhập tay (không bắt buộc).';
        }
        $out['notes'][] = 'Facebook không có tiêu đề riêng: gợi ý lấy từ dòng đầu của chú thích bài đăng — nên chỉnh lại cho gọn.';
    }

    private function vimeo(string $url, array &$out): void
    {
        $out['provider'] = 'vimeo';
        $j = Http::timeout(12)->get('https://vimeo.com/api/oembed.json', ['url' => $url])->json();
        if (!is_array($j)) {
            $out['notes'][] = 'Vimeo không trả thông tin cho link này.';

            return;
        }
        $out['title'] = $j['title'] ?? null;
        $out['duration'] = isset($j['duration']) ? $this->fmt((int) $j['duration']) : null;
        if (!empty($j['thumbnail_url'])) {
            $out['image'] = $this->download($j['thumbnail_url']);
        }
    }

    /** Tải ảnh về public disk, trả đường dẫn tương đối trong storage (hoặc null). */
    private function download(string $imgUrl): ?string
    {
        $p = parse_url($imgUrl);
        if (!$p || ($p['scheme'] ?? '') !== 'https' || empty($p['host'])) {
            return null;
        }
        $ok = false;
        foreach (self::IMG_HOSTS as $h) {
            $ok = $ok || $p['host'] === $h || str_ends_with($p['host'], '.'.$h);
        }
        if (!$ok) {
            return null;
        }
        $r = Http::timeout(15)->withUserAgent(self::UA_WEB)->get($imgUrl);
        if (!$r->ok() || strlen($r->body()) > 6 * 1024 * 1024) {
            return null;
        }
        $info = @getimagesizefromstring($r->body());
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return null;
        }
        $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2]];
        $path = 'photos/shares/mixiang/videos/'.substr(sha1($imgUrl), 0, 16).'.'.$ext;
        Storage::disk('public')->put($path, $r->body());

        return $path;
    }

    private function fmt(int $s): string
    {
        return $s >= 3600 ? sprintf('%d:%02d:%02d', intdiv($s, 3600), intdiv($s % 3600, 60), $s % 60) : sprintf('%02d:%02d', intdiv($s, 60), $s % 60);
    }

    /** Chú thích Facebook -> gợi ý tiêu đề: dòng đầu, đổi chữ Unicode "đậm/nghiêng" về chữ thường, bỏ emoji đầu dòng, cắt gọn. */
    private function cleanTitle(string $t): string
    {
        if (class_exists(\Normalizer::class)) {
            $t = \Normalizer::normalize($t, \Normalizer::FORM_KC) ?: $t;
        }
        $t = trim(preg_split('/\R/u', trim($t))[0] ?? $t);
        $t = trim(preg_replace('/^[\p{So}\p{Cs}\p{Sk}\x{FE0F}\s]+/u', '', $t));

        return mb_strlen($t) > 110 ? rtrim(mb_substr($t, 0, 107)).'…' : $t;
    }
}
