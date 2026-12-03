<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Video;
use App\Support\VideoMeta;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Nhập nội dung fanpage Mixiang (qua Graph API) làm dữ liệu khởi đầu cho website:
 *  - bài đăng dài  -> bài viết blog (nháp ẩn, trừ khi --publish)
 *  - video / reel  -> mục Video thi công
 *  - ảnh trong bài -> ảnh còn thiếu của sản phẩm (khớp theo tên sản phẩm trong nội dung bài)
 * Chạy lại an toàn: bài đã nhập (external_id) và video đã có (cùng link) bị bỏ qua.
 */
class FacebookImporter
{
    public const MIN_POST_CHARS = 140;
    private const IMG_HOSTS = ['fbcdn.net', 'facebook.com', 'fbsbx.com'];

    public array $report = ['posts' => 0, 'videos' => 0, 'products' => 0, 'skipped' => 0, 'images' => 0, 'notes' => []];

    public function __construct(private FacebookGraph $graph, private bool $dry = false, private bool $publish = false) {}

    /** Thông tin trang (chỉ để hiển thị đối chiếu, không tự ghi vào Cài đặt). */
    public function pageInfo(string $pageId): array
    {
        return $this->graph->get($pageId, ['fields' => 'name,about,description,emails,phone,single_line_address,website,link,fan_count,followers_count']);
    }

    public function fetchPosts(string $pageId, int $limit, ?string $since = null): array
    {
        $fields = 'id,message,created_time,permalink_url,full_picture,status_type,attachments{media_type,type,url,title,media{image{src}},subattachments{media_type,media{image{src}}}}';
        $params = ['fields' => $fields, 'limit' => min(25, $limit)];
        if ($since) {
            $params['since'] = strtotime($since);
        }

        return $this->graph->paginate($pageId.'/posts', $params, $limit);
    }

    /** Nhập tất cả theo các tuỳ chọn; trả về báo cáo. */
    public function run(array $posts, bool $doPosts = true, bool $doVideos = true, bool $doProducts = false): array
    {
        $products = $doProducts ? Product::active()->get() : collect();
        $filled = [];
        foreach ($posts as $p) {
            $msg = $this->clean((string) ($p['message'] ?? ''));
            $isVideo = $this->isVideo($p);
            if ($isVideo) {
                $doVideos ? $this->video($p, $msg) : $this->report['skipped']++;
            } elseif ($doPosts && mb_strlen(preg_replace('/\s+/u', ' ', strip_tags($msg))) >= self::MIN_POST_CHARS) {
                $this->post($p, $msg);
            } else {
                $this->report['skipped']++;
            }
            if ($doProducts && ! $isVideo && ! empty($p['full_picture']) && $msg !== '') {
                $this->matchProduct($products, $p, $msg, $filled);
            }
        }

        return $this->report;
    }

    // ---------- bài viết ----------
    private function post(array $p, string $msg): void
    {
        $id = (string) $p['id'];
        if (Post::where('external_id', $id)->exists()) {
            $this->report['skipped']++;

            return;
        }
        $title = $this->title($msg);
        $this->report['notes'][] = 'Bài: '.$title;
        $this->report['posts']++;
        if ($this->dry) {
            return;
        }
        $image = $this->download($p['full_picture'] ?? null);
        $extra = '';
        foreach ($this->extraImages($p) as $src) {
            if ($f = $this->download($src)) {
                $extra .= '<p><img src="/storage/'.e($f).'" alt="'.e($title).'"></p>';
            }
        }
        Post::create([
            'category_id' => $this->category($msg), 'external_id' => $id, 'title' => $title,
            'slug' => $this->uniqueSlug($title), 'excerpt' => Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($msg))), 220, '…'),
            'content' => $this->html($this->body($msg, $title)).$extra, 'image' => $image, 'type' => 'news',
            'published_at' => isset($p['created_time']) ? \Illuminate\Support\Carbon::parse($p['created_time'])->setTimezone(config('app.timezone')) : now(),
            'is_active' => $this->publish,
        ]);
    }

    // ---------- video ----------
    private function video(array $p, string $msg): void
    {
        $url = $p['permalink_url'] ?? null;
        if (! $url || Video::where('url', $url)->exists()) {
            $this->report['skipped']++;

            return;
        }
        $title = $this->title($msg) ?: 'Video Mixiang';
        $this->report['notes'][] = 'Video: '.$title;
        $this->report['videos']++;
        if ($this->dry) {
            return;
        }
        $duration = null;
        $image = $this->download($p['full_picture'] ?? null);
        try {   // thời lượng / ảnh bìa dự phòng lấy từ trang công khai (nếu có)
            $m = app(VideoMeta::class)->fetch($url);
            $duration = $m['duration'];
            $image = $image ?: $m['image'];
        } catch (\Throwable $e) {
        }
        Video::create(['title' => ['vi' => $title], 'description' => ['vi' => Str::limit(trim(preg_replace('/\s+/u', ' ', strip_tags($msg))), 220, '…')], 'duration' => $duration, 'url' => $url, 'image' => $image,
            'sort' => (int) Video::max('sort') + 1, 'is_active' => $this->publish]);
    }

    // ---------- ảnh sản phẩm ----------
    private function matchProduct($products, array $p, string $msg, array &$filled): void
    {
        $hay = ' '.$this->fold($msg).' ';
        foreach ($products as $prod) {
            if (isset($filled[$prod->id]) || ($prod->image && ! str_starts_with($prod->image, '/images/'))) {
                continue;
            }
            $name = $this->fold($prod->name);
            if ($name === '' || ! str_contains($hay, ' '.$name.' ') && ! str_contains($hay, $name)) {
                continue;
            }
            $filled[$prod->id] = true;
            $this->report['products']++;
            $this->report['notes'][] = 'Ảnh sản phẩm "'.$prod->name.'" ← bài '.($p['permalink_url'] ?? $p['id']).' (kiểm tra lại: có thể là ảnh quảng cáo)';
            if ($this->dry) {
                continue;
            }
            if ($f = $this->download($p['full_picture'])) {
                $prod->update(['image' => $f]);
                if (! $prod->images()->exists()) {
                    ProductImage::create(['product_id' => $prod->id, 'image' => $f, 'order' => 0, 'is_primary' => true]);
                }
            }
        }
    }

    // ---------- tiện ích ----------
    private function isVideo(array $p): bool
    {
        if (str_contains((string) ($p['status_type'] ?? ''), 'video')) {
            return true;
        }
        foreach ($p['attachments']['data'] ?? [] as $a) {
            if (in_array($a['media_type'] ?? '', ['video', 'reel'], true) || in_array($a['type'] ?? '', ['video_inline', 'video_autoplay', 'video'], true)) {
                return true;
            }
        }

        return str_contains((string) ($p['permalink_url'] ?? ''), '/reel/') || str_contains((string) ($p['permalink_url'] ?? ''), '/videos/');
    }

    private function extraImages(array $p): array
    {
        $out = [];
        foreach ($p['attachments']['data'][0]['subattachments']['data'] ?? [] as $i => $s) {
            $src = $s['media']['image']['src'] ?? null;
            if ($i > 0 && $src && count($out) < 5) {   // ảnh đầu đã là ảnh bìa
                $out[] = $src;
            }
        }

        return $out;
    }

    /** Chuẩn hoá Unicode (chữ "đậm/nghiêng" kiểu toán học -> chữ thường), bỏ hashtag cuối, gộp xuống dòng. */
    private function clean(string $t): string
    {
        if (class_exists(\Normalizer::class)) {
            $t = \Normalizer::normalize($t, \Normalizer::FORM_KC) ?: $t;
        }
        $t = preg_replace('/^[ \t]*(#[\p{L}\p{N}_]+[ \t]*)+$/mu', '', str_replace("\r", '', $t));

        return trim(preg_replace("/\n{3,}/", "\n\n", $t));
    }

    /** Dòng đầu của bài làm tiêu đề; quá dài thì cắt ở hết câu đầu (nếu hợp lý) hoặc ở ranh giới từ. */
    private function title(string $msg): string
    {
        $first = trim(preg_split('/\n/u', trim($msg))[0] ?? '');
        $first = trim(preg_replace('/^[\p{So}\p{Cs}\p{Sk}\x{FE0F}\s✔✅\-–•*]+/u', '', $first));
        $first = trim(preg_replace('/(#[\p{L}\p{N}_]+\s*)+$/u', '', $first));
        if (mb_strlen($first) > 90 && preg_match('/^(.{20,100}?)[.!?:]\s/u', $first, $m)) {
            return rtrim($m[1], " .:");
        }
        if (mb_strlen($first) > 110) {
            $cut = mb_substr($first, 0, 107);

            return rtrim(preg_replace('/\s+\S*$/u', '', $cut) ?: $cut, " ,;:-–").'…';
        }

        return $first;
    }

    /** Nội dung sau khi bỏ dòng đầu nếu dòng đó đã dùng nguyên làm tiêu đề (tránh lặp tiêu đề trong thân bài). */
    private function body(string $msg, string $title): string
    {
        $lines = preg_split('/\n/u', trim($msg));
        $first = trim(preg_replace('/^[\p{So}\p{Cs}\p{Sk}\x{FE0F}\s✔✅\-–•*]+/u', '', trim($lines[0] ?? '')));
        $first = trim(preg_replace('/(#[\p{L}\p{N}_]+\s*)+$/u', '', $first));
        if (count($lines) > 1 && $first === $title) {
            return trim(implode("\n", array_slice($lines, 1)));
        }

        return $msg;
    }

    private function html(string $msg): string
    {
        $out = '';
        $list = [];
        $flush = function () use (&$out, &$list) {
            if ($list) {
                $out .= '<ul>'.implode('', array_map(fn ($li) => '<li>'.e($li).'</li>', $list)).'</ul>';
                $list = [];
            }
        };
        foreach (preg_split('/\n/u', $msg) as $line) {
            $line = trim($line);
            if ($line === '') {
                $flush();

                continue;
            }
            if (preg_match('/^[✔✅•\-–*☑️▪️✓]\s*(.+)$/u', $line, $m)) {
                $list[] = $m[1];

                continue;
            }
            $flush();
            $out .= '<p>'.e($line).'</p>';
        }
        $flush();

        return $out;
    }

    private function category(string $msg): ?int
    {
        $f = $this->fold($msg);
        $slug = match (true) {
            (bool) preg_match('/cong trinh|thi cong xong|ban giao|du an/', $f) => 'cong-trinh',
            (bool) preg_match('/ky thuat|thong so|tds|msds|dinh muc|quy trinh/', $f) => 'ky-thuat',
            (bool) preg_match('/kinh nghiem|meo|cach chon|huong dan|vi sao|tai sao/', $f) => 'kien-thuc',
            default => 'cam-nang',
        };

        return Category::where('type', 'post')->where('slug', $slug)->value('id') ?? Category::where('type', 'post')->value('id');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'bai-viet';
        $slug = $base;
        for ($i = 2; Post::withTrashed()->where('slug', $slug)->exists(); $i++) {
            $slug = $base.'-'.$i;
        }

        return $slug;
    }

    /** Không dấu, chữ thường, gộp khoảng trắng: để so khớp tên sản phẩm với nội dung bài. */
    private function fold(string $s): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', ' ', Str::lower(Str::ascii($s))));
    }

    /** Tải ảnh (chỉ https từ tên miền Facebook CDN, đúng định dạng ảnh, ≤ 8MB) về public disk. */
    private function download(?string $url): ?string
    {
        $p = $url ? parse_url($url) : null;
        if (! $p || ($p['scheme'] ?? '') !== 'https' || empty($p['host']) || ! collect(self::IMG_HOSTS)->contains(fn ($h) => $p['host'] === $h || str_ends_with($p['host'], '.'.$h))) {
            return null;
        }
        try {
            $r = Http::timeout(30)->withUserAgent('Mozilla/5.0')->get($url);
        } catch (\Throwable $e) {
            return null;
        }
        if (! $r->ok() || strlen($r->body()) > 8 * 1024 * 1024) {
            return null;
        }
        $info = @getimagesizefromstring($r->body());
        $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
        if (! $ext) {
            return null;
        }
        $path = 'photos/shares/mixiang/fb/'.substr(sha1(strtok($url, '?')), 0, 16).'.'.$ext;
        Storage::disk('public')->put($path, $r->body());
        $this->report['images']++;

        return $path;
    }
}
