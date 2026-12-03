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
    protected array $data;
    protected string $assets;

    /** {vi,en,zh} -> [chuỗi tiếng Việt, translations dạng {"en": {$field: ..}, "zh": {$field: ..}}] */
    protected function split(array $tri, string $field = 'name'): array
    {
        return [$tri['vi'] ?? '', ['en' => [$field => $tri['en'] ?? ($tri['vi'] ?? '')], 'zh' => [$field => $tri['zh'] ?? ($tri['vi'] ?? '')]]];
    }

    protected function trans(array $fieldsTri): array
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
    protected function store(?string $path, string $folder = 'products'): ?string
    {
        if (!$path) {
            return null;
        }
        $base = basename($path);
        $dirs = ['images/banners/' => 'banners', 'images/videos/' => 'videos'];
        $dir = collect($dirs)->first(fn ($v, $k) => str_starts_with($path, $k));
        if ($dir) {
            $src = $this->assets.'/'.$dir.'/'.$base;
            if (!is_file($src)) {
                return null;
            }
            $dest = 'photos/shares/mixiang/'.$dir.'/'.$base;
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

    protected function load(): void
    {
        $this->data = json_decode(file_get_contents(__DIR__.'/mixiang-data.json'), true);
        $this->assets = __DIR__.'/mixiang-assets';
    }

    public function run(): void
    {
        $this->load();

        // ---- Tài khoản ----
        $pwAdmin = env('ADMIN_INITIAL_PASSWORD') ?: \Illuminate\Support\Str::password(14, symbols: false);
        $pwStaff = env('STAFF_INITIAL_PASSWORD') ?: \Illuminate\Support\Str::password(14, symbols: false);
        User::updateOrCreate(['email' => 'admin@mixiang.vn'], ['name' => 'Quản trị Mixiang', 'password' => $pwAdmin, 'is_admin' => true, 'role' => 'admin', 'phone' => '0393265582', 'notify_zalo' => true]);
        User::updateOrCreate(['email' => 'sale@mixiang.vn'], ['name' => 'Sale Mixiang', 'password' => $pwStaff, 'is_admin' => true, 'role' => 'staff', 'notify_zalo' => true]);

        if ($this->command) {
            $this->command->warn("Tài khoản quản trị: admin@mixiang.vn / {$pwAdmin}   |   nhân viên: sale@mixiang.vn / {$pwStaff}   (ghi lại và đổi sau khi đăng nhập)");
        }

        // ---- Cài đặt ----
        $this->settings();
        $this->pages();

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
            $preview = null;
            if (!empty($d['preview']) && is_file($pv = $this->assets.'/docs/previews/'.basename($d['preview']))) {
                $preview = 'photos/shares/mixiang/docs/previews/'.basename($d['preview']);
                Storage::disk('public')->put($preview, file_get_contents($pv));
            }
            Document::create(['type' => $d['type'], 'title' => $d['title'], 'file' => $dest, 'preview' => $preview, 'sort' => $d['sort'], 'product_id' => ($products[$d['product']] ?? null)?->id]);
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
        $this->samples();   // đánh giá, hỏi đáp, bài viết mẫu (bật/tắt bằng MIXIANG_SEED_SAMPLES)

        Cache::flush();

        $this->menus();
        \Illuminate\Support\Facades\Cache::flush();
    }

    /**
     * Nội dung MẪU để khách hình dung website khi nghiệm thu: đánh giá, hỏi đáp, bài viết (3 ngôn ngữ).
     * Chạy lại an toàn (cập nhật theo slug / tác giả / câu hỏi). MIXIANG_SEED_SAMPLES=false thì tạo ở trạng thái ẩn.
     * Nhớ thay bằng nội dung thật của Mixiang trước khi chạy chính thức.
     */
    public function samples(): void
    {
        $active = filter_var(env('MIXIANG_SEED_SAMPLES', true), FILTER_VALIDATE_BOOL);
        $extra = json_decode(file_get_contents(__DIR__.'/mixiang-samples.json'), true);
        $sections = \App\Models\Category::where('type', 'post')->get()->keyBy('slug');
        $originalCovers = ['cai-tao-phong-tam-khong-duc-pha-voi-son-gach-men' => 'son-doi-mau-gach', 'ban-giao-1200m2-san-epoxy-tu-san-phang-tai-hoai-duc' => 'son-san-epoxy-tu-san-phang', 'phan-biet-keo-pu-668-va-pu-669-khi-bom-xu-ly-nut' => 'keo-pu-668', 'cach-chon-vat-tu-chong-tham-san-thuong' => 'mang-chong-tham-ppe-3-lop'];

        foreach (array_merge($this->data['reviews'], $extra['reviews']) as $r) {
            Review::updateOrCreate(['author' => $r['author']], ['role' => $r['role'], 'content' => $r['content'], 'rating' => $r['rating'], 'sort' => $r['sort'], 'is_active' => $active]);
        }
        foreach (array_merge($this->data['faqs'] ?? [], $extra['faqs']) as $f) {
            $faq = \App\Models\Faq::all()->first(fn ($x) => ($x->question['vi'] ?? null) === $f['question']['vi']) ?? new \App\Models\Faq;
            $faq->fill(['question' => $f['question'], 'answer' => $f['answer'], 'sort' => $f['sort'], 'is_active' => $active])->save();
        }
        foreach (array_merge($this->data['posts'], $extra['posts']) as $i => $p) {
            $tr = $this->trans(['title' => $p['title'], 'excerpt' => $p['excerpt'], 'content' => $p['content']]);
            $cover = $p['cover_product'] ?? ($originalCovers[$p['slug']] ?? null);   // ảnh bìa lấy từ sản phẩm liên quan
            $image = $cover ? (\App\Models\Product::where('slug', $cover)->value('image') ?: $this->store($p['image'] ?? null)) : $this->store($p['image'] ?? null);
            Post::updateOrCreate(['slug' => $p['slug']], ['category_id' => $sections[$p['section']]->id ?? null, 'title' => $p['title']['vi'], 'excerpt' => $p['excerpt']['vi'], 'content' => $p['content']['vi'],
                'image' => $image, 'type' => 'news', 'published_at' => $p['published_at'], 'is_active' => $active, 'translations' => $tr]);
        }
        \Illuminate\Support\Facades\Cache::flush();
    }

    private function settings(): void
    {
        $this->call(SettingSeeder::class);   // giữ nguyên bộ khóa cài đặt của CMS, rồi ghi đè giá trị cho Mixiang

        $values = [
            'site_name' => 'Mixiang', 'site_description' => 'Nhà máy sản xuất và phân phối sơn, vật tư chống thấm cho đại lý, nhà thầu.',
            'company_name' => 'CÔNG TY TNHH THƯƠNG MẠI MIXIANG', 'contact_phone' => '0393 265 582', 'contact_hotline' => '0393 265 582',
            'contact_email' => 'tongkhosonmixiang@gmail.com', 'contact_address' => 'LK1-C05 KĐT Splendora An Khánh, Sơn Đồng, Hà Nội',
            'contact_warehouse_address' => 'LK1-C05 KĐT Splendora An Khánh, Sơn Đồng, Hà Nội', 'contact_working_hours' => '08:00 – 21:00',
            'social_facebook' => 'https://www.facebook.com/profile.php?id=61584317206396',
            'footer_copyright' => '© '.date('Y').' CÔNG TY TNHH THƯƠNG MẠI MIXIANG.',
            // giá trị mặc định cũ của CMS gốc (NMT AUTO): thay bằng nội dung Mixiang / để trống
            'footer_about' => 'Mixiang sản xuất và phân phối sơn, vật tư chống thấm cho đại lý, cửa hàng vật liệu xây dựng và nhà thầu.',
            'seo_meta_title' => 'Mixiang — Sơn & vật tư chống thấm giá phân phối đại lý',
            'seo_meta_description' => 'Nhà máy sản xuất và phân phối sơn chống thấm, sơn sàn Epoxy, vật tư bơm keo, màng và lưới chống thấm. Báo giá theo đơn, kho tại Hà Nội.',
            'seo_meta_keywords' => 'sơn chống thấm, vật tư chống thấm, sơn sàn epoxy, keo chống thấm, màng chống thấm, Mixiang',
            'social_tiktok' => '', 'social_youtube' => '',
        ];
        // Logo khách gửi (biểu tượng tròn): hiện cạnh chữ MIXIANG ở header/footer, trang đăng nhập, trang lỗi
        $logo = $this->assets.'/brand/logo-mixiang-emblem.png';
        if (is_file($logo)) {
            Storage::disk('public')->put('photos/shares/mixiang/brand/logo-mixiang.png', file_get_contents($logo));
            $values['site_logo'] = 'photos/shares/mixiang/brand/logo-mixiang.png';
        }
        foreach ($values as $k => $v) {
            Setting::set($k, $v);
        }
        // Khóa của CMS gốc không dùng ở website Mixiang: xóa để không gây rối ở màn Cài đặt
        Setting::whereIn('key', ['home_services_title', 'home_products_title', 'home_news_title', 'home_news_description', 'home_partners_title', 'home_social_title', 'fanpage_embed', 'contact_map_embed', 'social_messenger', 'social_instagram', 'recaptcha_site_key', 'recaptcha_secret_key', 'notification_email'])->delete();
        $new = [
            // [key, value mặc định, kiểu, nhóm, nhãn, thứ tự, mô tả]
            // --- Chung ---
            ['site_name', 'Mixiang', 'text', 'general', 'Tên website', 1],
            ['site_description', 'Nhà máy sản xuất và phân phối sơn, vật tư chống thấm cho đại lý, nhà thầu.', 'textarea', 'general', 'Mô tả ngắn website', 2],
            ['company_name', 'CÔNG TY TNHH THƯƠNG MẠI MIXIANG', 'text', 'general', 'Tên công ty', 3],
            ['company_tax_code', '0111293471', 'text', 'general', 'Mã số thuế', 4],
            ['company_legal_rep', '', 'text', 'general', 'Người đại diện theo pháp luật', 5, 'Không bắt buộc. Hiện ở dòng pháp lý cuối footer.'],
            ['company_license', '', 'text', 'general', 'Giấy chứng nhận đăng ký kinh doanh', 6, 'Không bắt buộc. VD: "GCN ĐKKD số 0111293471 do Sở KH&ĐT Hà Nội cấp ngày 01/01/2024".'],
            ['site_domain', 'mixiangpaint.com', 'text', 'general', 'Tên miền', 7],
            ['default_locale', 'vi', 'select', 'general', 'Ngôn ngữ mặc định của website', 8, 'Ngôn ngữ hiển thị cho khách lần đầu vào (khách vẫn tự đổi được ở nút ngôn ngữ).'],
            ['products_per_page', '12', 'number', 'general', 'Số sản phẩm mỗi trang (danh sách sản phẩm)', 9],
            ['posts_per_page', '6', 'number', 'general', 'Số bài viết mỗi trang (blog)', 10],
            // --- Giao diện ---
            ['site_logo', is_file($this->assets.'/brand/logo-mixiang-emblem.png') ? 'photos/shares/mixiang/brand/logo-mixiang.png' : '', 'image', 'appearance', 'Logo vuông / tròn', 1, 'Hiện cạnh chữ MIXIANG ở header và footer khi chưa có logo header. Để trống = vòng tròn chữ "M".'],
            ['header_logo', '', 'image', 'appearance', 'Logo header (ảnh ngang)', 2, 'Thay cho cụm "vòng tròn M + chữ MIXIANG" ở header. Nên dùng PNG/SVG nền trong suốt, cao khoảng 44–60px.'],
            ['footer_logo', '', 'image', 'appearance', 'Logo footer', 3, 'Để trống = dùng logo header (hoặc logo vuông). Footer nền xanh đậm nên chọn logo màu sáng.'],
            ['site_favicon', '', 'image', 'appearance', 'Favicon (biểu tượng tab trình duyệt)', 4, 'Ảnh vuông, tối thiểu 64×64px.'],
            ['page_head_image', '', 'image', 'appearance', 'Ảnh nền dải tiêu đề các trang trong', 5, 'Tùy chọn: ảnh ngang sáng (khoảng 1600×400). Website tự phủ lớp màu nhạt để chữ dễ đọc.'],
            ['about_image', $this->store('images/banners/about.jpg'), 'image', 'appearance', 'Ảnh khối "Về Mixiang" (trang chủ)', 6],
            // --- Liên hệ ---
            ['contact_hotlines_extra', '0862 659 978|0398 293 881', 'text', 'contact', 'Hotline phụ (cách nhau dấu |)', 20],
            ['contact_zalo_phone', '', 'text', 'contact', 'Số Zalo (để trống = dùng hotline)', 21],
            ['contact_map_url', '', 'text', 'contact', 'Link nút "Mở Google Maps" (không bắt buộc)', 22, 'Bản đồ trên website tự dựng từ địa chỉ kho. Ô này chỉ dùng cho nút "Mở Google Maps" ở footer: để trống = tự tạo link từ địa chỉ kho; muốn ghim đúng điểm thì dán link chia sẻ của Google Maps.'],
            // --- Mạng xã hội ---
            ['social_zalo_oa_id', '', 'text', 'social', 'Mã Zalo OA (nếu có)', 20, 'Có thì nút Zalo trỏ tới trang OA: https://zalo.me/<mã>.'],
            ['social_whatsapp', '', 'text', 'social', 'WhatsApp (số điện thoại quốc tế)', 21, 'VD: 84393265582 (không dấu + hoặc khoảng trắng). Hiện ở footer cho khách nước ngoài.'],
            ['social_wechat', '', 'text', 'social', 'WeChat ID', 22, 'Hiện ở footer cho khách Trung Quốc.'],
            // --- SEO & theo dõi ---
            ['google_site_verification', '', 'text', 'seo', 'Mã xác minh Google Search Console', 20, 'Chỉ dán phần mã trong content="…" của thẻ meta google-site-verification.'],
            ['ga4_id', '', 'text', 'seo', 'Google Analytics 4 (Measurement ID)', 21, 'VD: G-XXXXXXXXXX. Để trống = không gắn.'],
            ['fb_pixel_id', '', 'text', 'seo', 'Facebook Pixel ID', 22, 'Chỉ gồm chữ số. Để trống = không gắn.'],
            ['gtm_id', '', 'text', 'seo', 'Google Tag Manager (Container ID)', 25, 'VD: GTM-XXXXXXX. Nếu dùng GTM để gắn GA4/Pixel thì để trống ô GA4 và Pixel bên dưới cho khỏi đếm trùng.'],
            ['google_ads_id', '', 'text', 'seo', 'Google Ads (ID chuyển đổi)', 26, 'VD: AW-123456789. Để trống = không gắn.'],
            ['google_ads_lead_label', '', 'text', 'seo', 'Google Ads — nhãn chuyển đổi khi khách gửi yêu cầu', 27, 'Phần sau dấu "/" của "send_to" trong đoạn mã chuyển đổi Google Ads. Chỉ cần khi chạy quảng cáo Google.'],
            ['tiktok_pixel_id', '', 'text', 'seo', 'TikTok Pixel ID', 28, 'VD: C1ABCDEF2GHIJKLMNO. Để trống = không gắn.'],
            ['clarity_id', '', 'text', 'seo', 'Microsoft Clarity (Project ID)', 29, 'Xem video ghi lại cách khách dùng website (miễn phí). VD: abcd1234ef. Để trống = không gắn.'],
            ['custom_head_code', '', 'code', 'seo', 'Mã tùy chỉnh trong <head>', 23, 'Dán nguyên đoạn mã (Google Tag Manager, Zalo/Facebook chat plugin…). Chỉ quản trị cấp cao được sửa; mã sai có thể làm hỏng giao diện.'],
            ['custom_body_code', '', 'code', 'seo', 'Mã tùy chỉnh cuối <body>', 24, 'Ví dụ thẻ noscript của Google Tag Manager hoặc widget chat.'],
            // --- Chống spam ---
            ['captcha_provider', 'none', 'select', 'security', 'Dịch vụ CAPTCHA', 1, 'Bật để chặn bot gửi form báo giá / đăng ký đại lý. Khách thật không phải bấm gì (chạy ẩn). Cần nhập Site key và Secret key bên dưới.'],
            ['captcha_site_key', '', 'text', 'security', 'Site key (công khai)', 2, 'Turnstile: Cloudflare Dashboard → Turnstile → Add widget (chế độ Managed). reCAPTCHA: Google reCAPTCHA Admin → tạo khóa loại v3.'],
            ['captcha_secret_key', '', 'text', 'security', 'Secret key (bí mật)', 3, 'Chỉ dùng ở máy chủ để xác minh. Không chia sẻ cho người ngoài.'],
        ];
        foreach ($new as $row) {
            [$key, $value, $type, $group, $label, $order] = $row;
            $attrs = ['value' => $value, 'type' => $type, 'group' => $group, 'label' => $label, 'order' => $order];
            if (isset($row[6])) {
                $attrs['description'] = $row[6];
            }
            Setting::updateOrCreate(['key' => $key], $attrs);
            Cache::forget("setting_{$key}");
        }
        Cache::flush();   // migrate:fresh không xóa cache: tránh hiện giá trị cài đặt cũ
    }

    /** Trang tĩnh mà menu trỏ tới (sửa ở Quản trị → Trang tĩnh; template "about" / "contact" quyết định khối hiển thị kèm). */
    private function pages(): void
    {
        $pages = [
            ['slug' => \App\Http\Controllers\Frontend\PageController::ABOUT, 'template' => 'about',
                'title' => ['vi' => 'Về Mixiang', 'en' => 'About Mixiang', 'zh' => '关于 Mixiang'],
                'content' => [
                    'vi' => '<p>Công ty TNHH Thương mại Mixiang sản xuất và phân phối sơn chống thấm, sơn sàn Epoxy, vật tư bơm keo, màng và lưới chống thấm cho đại lý, cửa hàng vật liệu xây dựng và nhà thầu.</p><h2>Cung ứng sỉ toàn cầu</h2><p>Mixiang trực tiếp cung cấp đơn hàng số lượng lớn cho đại lý, nhà thầu trong nước và nhà phân phối nước ngoài, hỗ trợ xuất khẩu và gia công nhãn riêng (OEM).</p><h2>Xuất khẩu &amp; OEM</h2><p>Hỗ trợ đơn hàng container FOB/CIF, bao bì in nhãn riêng và tài liệu kỹ thuật đi kèm (TDS, MSDS, COA).</p>',
                    'en' => '<p>Mixiang Trading Co., Ltd. manufactures and distributes waterproofing paint, Epoxy floor paint, grouting supplies, membranes and mesh for dealers, building-materials stores and contractors.</p><h2>Global wholesale supply</h2><p>Mixiang directly supplies large orders to dealers and contractors at home and distributors abroad, with export and private-label (OEM) support.</p><h2>Export &amp; OEM</h2><p>Container orders FOB/CIF, private-label packaging and accompanying technical documents (TDS, MSDS, COA).</p>',
                    'zh' => '<p>Mixiang 贸易有限公司生产并分销防水涂料、环氧地坪漆、灌浆材料、防水卷材和网布，服务经销商、建材店和承包商。</p><h2>全球批发供应</h2><p>Mixiang 直接向国内经销商、承包商及海外分销商供应大宗订单，支持出口和自有品牌（OEM）加工。</p><h2>出口与 OEM</h2><p>支持 FOB/CIF 整柜订单、自有品牌包装及随附技术文件（TDS、MSDS、COA）。</p>'],
                'meta' => 'Giới thiệu Mixiang: nhà máy sản xuất và phân phối sơn, vật tư chống thấm cho đại lý, nhà thầu; hỗ trợ xuất khẩu và OEM.'],
            ['slug' => \App\Http\Controllers\Frontend\PageController::CONTACT, 'template' => 'contact',
                'title' => ['vi' => 'Liên hệ', 'en' => 'Contact', 'zh' => '联系我们'],
                'content' => [
                    'vi' => '<p>Gọi hotline hoặc để lại số điện thoại ở form bên dưới — nhân viên Mixiang sẽ gọi lại báo giá theo số lượng và khu vực.</p>',
                    'en' => '<p>Call the hotline or leave your phone number in the form below — Mixiang staff will call back with a quote by quantity and region.</p>',
                    'zh' => '<p>请致电热线，或在下方表单留下电话号码——Mixiang 工作人员将按数量和地区回电报价。</p>'],
                'meta' => 'Liên hệ Mixiang: hotline, email, địa chỉ kho Hà Nội và form nhận báo giá.'],
        ];
        foreach ($pages as $pg) {
            $tr = ['en' => ['title' => $pg['title']['en'], 'content' => $pg['content']['en']], 'zh' => ['title' => $pg['title']['zh'], 'content' => $pg['content']['zh']]];
            \App\Models\Page::updateOrCreate(['slug' => $pg['slug']], ['title' => $pg['title']['vi'], 'content' => $pg['content']['vi'], 'template' => $pg['template'],
                'meta_description' => $pg['meta'], 'is_active' => true, 'translations' => $tr]);
        }
    }

    /** Menu header/footer mặc định (sửa ở Quản trị → Menu). */
    private function menus(): void
    {
        \App\Models\Menu::query()->delete();
        $pageId = fn (string $slug) => \App\Models\Page::where('slug', $slug)->value('id');
        $add = function (string $loc, string $name, string $type, ?string $url = null, $id = null, $parent = null, int $order = 0) {
            return \App\Models\Menu::create(['name' => $name, 'location' => $loc, 'link_type' => $type, 'url' => $url, 'linkable_type' => $id ? match ($type) { 'page' => \App\Models\Page::class, 'product_category' => Category::class, default => null } : null,
                'linkable_id' => $id, 'parent_id' => $parent, 'order' => $order, 'target' => '_self', 'is_active' => true]);
        };
        $o = 0;
        $add('header', 'Trang chủ', 'home', '/', null, null, ++$o);
        $sp = $add('header', 'Sản phẩm', 'custom', '/san-pham', null, null, ++$o);
        foreach (Category::where('type', 'product')->orderBy('order')->get() as $k => $c) {
            $add('header', $c->name, 'product_category', null, $c->id, $sp->id, $k + 1);
        }
        $add('header', 'Tư vấn theo vấn đề', 'custom', '/tu-van', null, null, ++$o);
        $add('header', 'Đại lý', 'custom', '/#dai-ly', null, null, ++$o);
        $add('header', 'Tài liệu', 'custom', '/tai-lieu', null, null, ++$o);
        $add('header', 'Cẩm nang', 'custom', '/tin-tuc', null, null, ++$o);
        $add('header', 'Về Mixiang', 'page', null, $pageId(\App\Http\Controllers\Frontend\PageController::ABOUT), null, ++$o);
        $add('header', 'Liên hệ', 'page', null, $pageId(\App\Http\Controllers\Frontend\PageController::CONTACT), null, ++$o);

        $o = 0;
        $add('footer', 'Về Mixiang', 'page', null, $pageId(\App\Http\Controllers\Frontend\PageController::ABOUT), null, ++$o);
        $add('footer', 'Liên hệ', 'page', null, $pageId(\App\Http\Controllers\Frontend\PageController::CONTACT), null, ++$o);
        $add('footer', 'Chính sách đại lý & sỉ', 'custom', '/#dai-ly', null, null, ++$o);
        $add('footer', 'Hỏi đáp', 'custom', '/#hoi-dap', null, null, ++$o);
        $add('footer', 'Catalog & MSDS', 'custom', '/tai-lieu', null, null, ++$o);
        $add('footer', 'Chứng chỉ', 'custom', '/#chung-chi', null, null, ++$o);
    }
}
