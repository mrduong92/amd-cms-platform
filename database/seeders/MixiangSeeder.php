<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Document;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSpec;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Tag;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Dữ liệu mẫu website Mixiang (19 sản phẩm, 3 ngôn ngữ). Nguồn: mixiang-data.json.
 * Ảnh sản phẩm / gallery được copy từ database/seeders/mixiang-assets vào storage (đường dẫn kiểu lfm: photos/shares/...).
 * File PDF để trong mixiang-assets/docs (không commit); thiếu file nào thì bỏ qua tài liệu đó.
 */
class MixiangSeeder extends Seeder
{
    private array $data;
    private string $assets;

    /** {vi,en,zh} -> [chuỗi tiếng Việt, translations dạng {"en": {$field: ..}, "zh": {$field: ..}}] */
    private function split(array $tri, string $field = 'name'): array
    {
        return [$tri['vi'] ?? '', ['en' => [$field => $tri['en'] ?? ($tri['vi'] ?? '')], 'zh' => [$field => $tri['zh'] ?? ($tri['vi'] ?? '')]]];
    }

    private function trans(array $fieldsTri): array
    {
        $out = ['en' => [], 'zh' => []];
        foreach ($fieldsTri as $field => $tri) {
            foreach (['en', 'zh'] as $l) {
                if (!empty($tri[$l])) {
                    $out[$l][$field] = $tri[$l];
                }
            }
        }

        return $out;
    }

    /** Ảnh seed: ảnh minh họa tĩnh (/images/mixiang/*) dùng thẳng; ảnh sản phẩm copy vào storage. */
    private function store(?string $path, string $folder = 'products'): ?string
    {
        if (!$path) {
            return null;
        }
        $base = basename($path);
        if (str_starts_with($path, 'images/banners/')) {
            $src = $this->assets.'/banners/'.$base;
            if (!is_file($src)) {
                return null;
            }
            $dest = 'photos/shares/mixiang/banners/'.$base;
            Storage::disk('public')->put($dest, file_get_contents($src));

            return $dest;
        }
        if (str_starts_with($path, 'images/site/')) {
            return '/images/mixiang/'.$base;
        }
        $src = $this->assets.'/'.(str_starts_with($path, 'images/gallery/') ? 'gallery' : 'products').'/'.$base;
        if (!is_file($src)) {
            return null;
        }
        $dest = 'photos/shares/mixiang/'.$folder.'/'.$base;
        Storage::disk('public')->put($dest, file_get_contents($src));

        return $dest;
    }

    public function run(): void
    {
        $this->data = json_decode(file_get_contents(__DIR__.'/mixiang-data.json'), true);
        $this->assets = __DIR__.'/mixiang-assets';

        // ---- Tài khoản ----
        User::updateOrCreate(['email' => 'admin@mixiang.vn'], ['name' => 'Quản trị Mixiang', 'password' => 'admin123', 'is_admin' => true, 'role' => 'admin', 'phone' => '0393265582', 'notify_zalo' => true]);
        User::updateOrCreate(['email' => 'sale@mixiang.vn'], ['name' => 'Sale Mixiang', 'password' => 'sale123', 'is_admin' => true, 'role' => 'staff', 'notify_zalo' => true]);

        // ---- Cài đặt ----
        $this->settings();

        // ---- Nhóm sản phẩm + chuyên mục bài viết ----
        $cats = [];
        foreach ($this->data['categories'] as $c) {
            [$vi, $tr] = $this->split($c['name']);
            $cats[$c['slug']] = Category::create(['name' => $vi, 'slug' => $c['slug'], 'type' => 'product', 'order' => $c['sort'], 'is_active' => true,
                'image' => $c['slug'] === 'son-keo-chong-tham' || $c['slug'] === 'son' ? '/images/mixiang/cat-sonkeo.png' : $this->store($c['image']), 'translations' => $tr]);
        }
        $sections = [];
        $i = 0;
        foreach ($this->data['post_sections'] as $key => $tri) {
            [$vi, $tr] = $this->split($tri);
            $sections[$key] = Category::create(['name' => $vi, 'slug' => $key, 'type' => 'post', 'order' => ++$i, 'is_active' => true, 'translations' => $tr]);
        }

        // ---- Tình huống tư vấn = tag đánh dấu is_problem ----
        $tags = [];
        foreach ($this->data['problems'] as $p) {
            [$vi, $tr] = $this->split($p['title']);
            $tr['en']['hint'] = $p['hint']['en'] ?? ''; $tr['zh']['hint'] = $p['hint']['zh'] ?? '';
            $tags[$p['key']] = Tag::create(['name' => $vi, 'slug' => $p['key'], 'is_problem' => true, 'icon' => $p['icon'], 'hint' => $p['hint']['vi'] ?? '', 'sort' => $p['sort'], 'translations' => $tr]);
        }

        // ---- 19 sản phẩm ----
        $products = [];
        foreach ($this->data['products'] as $p) {
            $tr = $this->trans(['name' => $p['name'], 'short_description' => $p['excerpt'], 'description' => $p['description'], 'guide' => $p['guide'], 'specs' => $p['specs']]);
            $prod = Product::create([
                'category_id' => $cats[$p['category']]->id, 'name' => $p['name']['vi'], 'slug' => $p['slug'], 'sizes' => $p['sizes'],
                'short_description' => $p['excerpt']['vi'], 'description' => $p['description']['vi'], 'guide' => $p['guide']['vi'],
                'image' => $this->store($p['image']), 'thumb' => $this->store($p['thumb']),
                'is_featured' => $p['featured_order'] !== null, 'featured_order' => $p['featured_order'] ?? 0, 'order' => $p['sort'], 'is_active' => true,
                'translations' => $tr,
            ]);
            foreach (preg_split('/\R/', $p['specs']['vi']) as $n => $line) {
                if (preg_match('/^(.+?)\s*:\s*(.*)$/u', $line, $m)) {
                    ProductSpec::create(['product_id' => $prod->id, 'spec_name' => trim($m[1]), 'spec_value' => trim($m[2]), 'order' => $n]);
                }
            }
            foreach ($p['gallery'] as $n => $g) {
                if ($path = $this->store($g, 'gallery')) {
                    ProductImage::create(['product_id' => $prod->id, 'image' => $path, 'order' => $n, 'is_primary' => false]);
                }
            }
            $prod->tags()->sync(collect($p['problems'])->map(fn ($k) => $tags[$k]->id)->all());
            $products[$p['slug']] = $prod;
        }

        // ---- Tài liệu ----
        foreach ($this->data['documents'] as $d) {
            $src = $this->assets.'/docs/'.basename($d['file']);
            if (!is_file($src)) {
                continue;
            }
            $dest = 'photos/shares/mixiang/docs/'.basename($d['file']);
            Storage::disk('public')->put($dest, file_get_contents($src));
            [$vi] = $this->split($d['title']);
            Document::create(['type' => $d['type'], 'title' => $d['title'], 'file' => $dest, 'sort' => $d['sort'], 'product_id' => ($products[$d['product']] ?? null)?->id]);
        }

        // ---- Banner (slider), video, đánh giá, bài viết ----
        foreach ($this->data['banners'] as $b) {
            [$vi, $tr] = $this->split($b['title'], 'title');
            $tr['en']['subtitle'] = $b['eyebrow']['en'] ?? ''; $tr['zh']['subtitle'] = $b['eyebrow']['zh'] ?? '';
            $tr['en']['description'] = $b['description']['en'] ?? ''; $tr['zh']['description'] = $b['description']['zh'] ?? '';
            Slider::create(['title' => $vi, 'subtitle' => $b['eyebrow']['vi'], 'description' => $b['description']['vi'], 'image' => $this->store($b['image']), 'order' => $b['sort'], 'is_active' => true, 'translations' => $tr]);
        }
        foreach ($this->data['videos'] as $v) {
            Video::create(['title' => $v['title'], 'description' => $v['description'], 'duration' => $v['duration'], 'url' => $v['url'], 'image' => $this->store($v['image']), 'sort' => $v['sort']]);
        }
        foreach ($this->data['reviews'] as $r) {
            Review::create(['author' => $r['author'], 'role' => $r['role'], 'content' => $r['content'], 'rating' => $r['rating'], 'sort' => $r['sort']]);
        }
        foreach ($this->data['faqs'] ?? [] as $f) {
            \App\Models\Faq::create(['question' => $f['question'], 'answer' => $f['answer'], 'sort' => $f['sort']]);
        }
        foreach ($this->data['posts'] as $p) {
            $tr = $this->trans(['title' => $p['title'], 'excerpt' => $p['excerpt'], 'content' => $p['content']]);
            Post::create(['category_id' => $sections[$p['section']]->id ?? null, 'title' => $p['title']['vi'], 'slug' => $p['slug'], 'excerpt' => $p['excerpt']['vi'], 'content' => $p['content']['vi'],
                'image' => $this->store($p['image']), 'type' => 'news', 'published_at' => $p['published_at'], 'is_active' => true, 'translations' => $tr]);
        }

        Cache::flush();
    }

    private function settings(): void
    {
        $this->call(SettingSeeder::class);   // giữ nguyên bộ khóa cài đặt của CMS, rồi ghi đè giá trị cho Mixiang

        $values = [
            'site_name' => 'Mixiang', 'site_description' => 'Nhà máy sản xuất và phân phối sơn, vật tư chống thấm cho đại lý, nhà thầu.',
            'company_name' => 'CÔNG TY TNHH THƯƠNG MẠI MIXIANG', 'contact_phone' => '0393 265 582', 'contact_hotline' => '0393 265 582',
            'contact_email' => 'contact@mixiang.vn', 'contact_address' => 'LK1-C05 KĐT Splendora An Khánh, Sơn Đồng, Hà Nội',
            'contact_warehouse_address' => 'LK1-C05 KĐT Splendora An Khánh, Sơn Đồng, Hà Nội', 'contact_working_hours' => '08:00 – 21:00',
            'social_facebook' => 'https://www.facebook.com/share/1CuXexnTev/?mibextid=wwXIfr',
            'footer_copyright' => '© '.date('Y').' CÔNG TY TNHH THƯƠNG MẠI MIXIANG.',
        ];
        foreach ($values as $k => $v) {
            Setting::set($k, $v);
        }
        $new = [
            ['company_tax_code', '0111293471', 'text', 'general', 'Mã số thuế', 20],
            ['site_domain', 'mixiangpaint.com', 'text', 'general', 'Tên miền', 21],
            ['contact_hotlines_extra', '0862 659 978|0398 293 881', 'text', 'contact', 'Hotline phụ (cách nhau dấu |)', 20],
            ['contact_zalo_phone', '', 'text', 'contact', 'Số Zalo (để trống = dùng hotline)', 21],
            ['contact_map_url', 'https://maps.google.com/?q=KDT+Splendora+An+Khanh+Hoai+Duc+Ha+Noi', 'text', 'contact', 'Link Google Maps', 22],
        ];
        foreach ($new as [$key, $value, $type, $group, $label, $order]) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => $type, 'group' => $group, 'label' => $label, 'order' => $order]);
            Cache::forget("setting_{$key}");
        }
    }
}
