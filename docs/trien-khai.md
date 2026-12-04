# Hướng dẫn triển khai website Mixiang lên máy chủ thật

Dành cho người cài đặt hệ thống (AMD hoặc đơn vị vận hành). Người dùng cuối xem `docs/huong-dan/index.html` (cũng mở được trong CMS ở `/admin/huong-dan`).

## 1. Yêu cầu

- PHP **8.3** (extensions: mbstring, intl, gd, curl, zip, bcmath, pdo_mysql, fileinfo, xml), Composer 2.
- MySQL **8** (utf8mb4), Nginx (hoặc Apache) trỏ vào thư mục `public/`.
- Tên miền (`mixiangpaint.com`) và chứng chỉ HTTPS (Let's Encrypt). **Bắt buộc HTTPS**: cookie đăng nhập, webhook Zalo, reCAPTCHA/Turnstile đều cần.
- Không cần Node.js: CSS giao diện khách đã build sẵn ở `public/css/site.css` (xem mục 8).
- Mẫu cấu hình Nginx: `docker/nginx/conf.d/app.conf` (đặt `client_max_body_size` ≥ 50M để tải PDF chứng chỉ/catalog).
- Nếu Nginx có khối `location ~* \.(jpg|png|…)$ { try_files $uri =404; }` cho tệp tĩnh, phải thêm **trước** nó: `location ^~ /admin/huong-dan/img/ { try_files $uri /index.php?$query_string; }`. Ảnh trong *Hướng dẫn sử dụng* của CMS do Laravel phục vụ (không có tệp thật trong `public/`), thiếu dòng này ảnh sẽ báo lỗi 404.

## 2. Cài đặt lần đầu

```bash
git clone <repo> /var/www/mixiang && cd /var/www/mixiang
git checkout mixiang-design-v2            # hoặc nhánh/tag bàn giao
composer install --no-dev --optimize-autoloader

cp .env.production.example .env           # rồi điền .env (mục 3)
php artisan key:generate
```

### 2.1 Tài liệu PDF của khách (không nằm trong git)
Các file PDF (catalogue, MSDS, TDS, bảng giá đại lý, chứng chỉ) **bị `.gitignore`**, phải copy tay vào
`database/seeders/mixiang-assets/docs/` **trước khi** chạy seed (tên file xem trong thư mục `previews` và `MixiangSeeder.php`).
Thiếu file nào thì seed bỏ qua tài liệu đó; sau này vẫn tải lên được ở CMS → *Sản phẩm → Tài liệu & MSDS*.

### 2.2 Tạo cơ sở dữ liệu và dữ liệu ban đầu
```bash
php artisan migrate --force
php artisan db:seed --force
```
Seed in ra màn hình **mật khẩu ngẫu nhiên** của `admin@mixiang.vn` và `sale@mixiang.vn`: ghi lại ngay, đăng nhập rồi đổi.
(Muốn tự đặt: điền `ADMIN_INITIAL_PASSWORD`, `STAFF_INITIAL_PASSWORD` trong `.env` trước khi seed.)
Nội dung mẫu (đánh giá, bài viết, hỏi đáp) mặc định **hiển thị** để khách hình dung website khi nghiệm thu; khi chạy chính thức đặt `MIXIANG_SEED_SAMPLES=false` (tạo ở trạng thái ẩn) hoặc ẩn/xoá trong CMS rồi thay bằng nội dung thật. Nạp lại riêng phần mẫu: `php artisan db:seed --class=MixiangSampleContentSeeder`. Có thể nhập bài/video thật từ fanpage: xem `docs/nhap-fanpage.md`.

### 2.3 Quyền thư mục và liên kết lưu trữ
```bash
php artisan storage:link
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache
php artisan config:cache && php artisan view:cache
```
> Không chạy `route:cache` (một số route dùng closure).

## 3. Điền `.env`

| Khóa | Giá trị |
|---|---|
| `APP_ENV` / `APP_DEBUG` / `APP_URL` | `production` / `false` / `https://mixiangpaint.com` |
| `DB_*` | thông tin MySQL |
| `SESSION_SECURE_COOKIE` | `true` |
| `TINYMCE_KEY` | khóa Tiny Cloud; thêm tên miền vào *Approved Domains* trên tài khoản Tiny |
| `GOOGLE_TRANSLATE_KEY` | khóa Cloud Translation v2 (hạn chế theo API và IP máy chủ) — chi tiết trong `docs/huong-dan-quan-tri.md` |
| `ZALO_BOT_TOKEN`, `ZALO_BOT_WEBHOOK_SECRET`, `ZALO_DRY_RUN=false` | xem mục 5 |

Sau khi sửa `.env`: `php artisan config:clear && php artisan config:cache`.

## 4. Cấu hình trong CMS (đăng nhập `/login`)
Vào **Hệ thống → Cài đặt chung** và điền: logo, favicon, ảnh chia sẻ (OG), hotline, email, địa chỉ kho, giờ làm việc, link Facebook, số Zalo/Zalo OA, người đại diện, giấy phép ĐKKD; mã theo dõi (GA4/GTM/Pixel…) và **Chống spam** (Cloudflare Turnstile hoặc reCAPTCHA v3). Sau đó:
1. Gửi `https://<tên-miền>/sitemap.xml` vào Google Search Console (mã xác minh dán ở Cài đặt → SEO).
2. Thay ảnh sản phẩm, tài liệu, nội dung chính sách đại lý còn ghi `[Mixiang bổ sung …]` (CMS → *Nội dung trang chủ*).
3. Bật lại đánh giá, bài viết, hỏi đáp thật khi đã có nội dung được duyệt.

## 5. Thông báo Zalo
1. Tạo bot ở bot.zaloplatforms.com, lấy token → `ZALO_BOT_TOKEN`.
2. Đặt `ZALO_BOT_WEBHOOK_SECRET` rồi cài webhook của bot về `https://<tên-miền>/zalo/webhook`, kèm header bí mật cùng giá trị đó.
3. CMS → *Người dùng & Zalo*: từng người bấm **Tạo mã Zalo**, nhắn `/noti <mã>` cho bot.
4. Thử gửi một yêu cầu trên website và xem **Nhật ký Zalo** (`sent` là thành công).
Máy local không có HTTPS thì dùng polling: `php artisan zalo:poll` (không dùng cùng lúc với webhook).

## 6. Sao lưu
- Cơ sở dữ liệu: `mysqldump --single-transaction mixiang | gzip > mixiang-$(date +%F).sql.gz` (cron hằng ngày, giữ ≥ 14 bản).
- Tệp tải lên: thư mục `storage/app/public` (ảnh, PDF) — `rsync` hoặc snapshot hằng ngày.
- Lưu `.env` ở nơi an toàn riêng (không để chung bản sao lưu công khai).

## 7. Cập nhật phiên bản
> Nếu đồng bộ bằng `rsync`, nhớ loại trừ `.env`, `vendor`, `node_modules`, `storage/` **và `public/storage`** (đó là symlink; chép từ máy dev sẽ làm hỏng liên kết trên server). Sửa lại bằng `rm public/storage && php artisan storage:link`.

```bash
git pull && composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear && php artisan config:cache && php artisan view:cache
```
(Bảo trì: `php artisan down` / `php artisan up`.)

## 8. Build lại CSS giao diện khách (chỉ khi sửa class Tailwind)
Cần Node 18+: `npm ci && npm run build:site` → ghi `public/css/site.css` (đã commit sẵn). Cấu hình ở `tailwind.site.config.js`. Giao diện quản trị dùng thư viện riêng (AdminLTE), không cần build.

## 9. Danh sách kiểm tra trước khi bàn giao
- [ ] `APP_DEBUG=false`, HTTPS chạy, `https://<tên-miền>/robots.txt` và `/sitemap.xml` mở được.
- [ ] Đã đổi mật khẩu hai tài khoản mặc định; chỉ người của Mixiang còn gắn Zalo và bật thông báo.
- [ ] Gửi thử form báo giá và form đại lý: yêu cầu vào CMS, Zalo báo về (xoá yêu cầu thử sau đó).
- [ ] Điền đủ Cài đặt (mục 4), có logo, favicon, ảnh chia sẻ.
- [ ] Sản phẩm đủ ảnh/tài liệu; không còn chữ `[Mixiang bổ sung …]` trên trang chủ.
- [ ] Đã bật CAPTCHA và thử gửi form với khóa thật.
- [ ] Có lịch sao lưu tự động và đã thử khôi phục một lần.
- [ ] Mã nguồn (repo) và dữ liệu đã bàn giao cho Mixiang.
