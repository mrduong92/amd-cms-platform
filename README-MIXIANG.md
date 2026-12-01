# Mixiang trên nền amd-cms-platform

Nhánh `mixiang` của `amd-cms-platform` (Laravel 12, AdminLTE 4, MySQL, Docker): website giới thiệu sản phẩm, thu số điện thoại và báo Zalo cho Mixiang.
Frontend thay hoàn toàn bằng giao diện Mixiang (`resources/views/frontend`, Tailwind CDN); phần CMS dùng lại module sẵn có (sản phẩm, danh mục, tag, bài viết, slider, trang tĩnh, media/File Manager, TinyMCE, cài đặt, người dùng) và bổ sung phần dưới đây.

## Chạy thử
```bash
cp .env.example .env            # APP_URL=http://localhost:8001, DB_HOST=db, DB_DATABASE=nmtauto, DB_USERNAME=nmtauto, DB_PASSWORD=secret
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan storage:link
docker compose exec app php artisan migrate:fresh --seed
docker compose run --rm node sh -c "npm install && npm run build"   # chỉ cần cho trang /login
```
- Website: http://localhost:8001 · Quản trị: http://localhost:8001/admin (đăng nhập `/login`)
- `admin@mixiang.vn` / `admin123` (quản trị) · `sale@mixiang.vn` / `sale123` (nhân viên) — **đổi mật khẩu trước khi chạy thật**.
- PDF của khách (catalogue, MSDS, TDS, bảng giá) không commit: copy vào `database/seeders/mixiang-assets/docs/` trước khi seed.
- Trên Linux nếu uid máy khác uid trong container (1000): chạy lệnh bằng `docker compose exec -u $(id -u) -e HOME=/tmp app …` và `chmod -R a+rwX storage bootstrap/cache`.

## Đã thêm so với base
| Phần | Ở đâu |
|---|---|
| 19 sản phẩm, 3 ngôn ngữ (vi gốc; EN/中文 trong cột `translations`) | `HasTranslations`, `Model::TRANSLATABLE`, partial `admin/partials/translations`, `database/seeders/MixiangSeeder` + `mixiang-data.json` |
| Quy cách (`sizes`), ảnh tách nền (`thumb`), hướng dẫn thi công (`guide`) | cột mới của `products`, form sản phẩm |
| Tình huống tư vấn = tag `is_problem` (icon, mô tả, thứ tự) | `tags`, `/admin/tags` |
| Yêu cầu báo giá / đăng ký đại lý + thông báo Zalo | `quote_requests`, `QuoteController@lead` (`POST /api/lead`), `ZaloNotifier`, `ZaloBot`, `/admin/quote-requests`, `/admin/zalo-logs`, liên kết Zalo ở `/admin/users` |
| Tài liệu, video, đánh giá | `documents`, `videos`, `reviews` + `/admin/documents|videos|reviews` |
| Chữ cố định trang chủ sửa được | `/admin/content`, `config/mixiang.php` → `content`, helper `ct()` |
| Dịch giao diện EN/中文 | `TranslateHtml` + `lang/en.json`, `lang/zh.json` (chuỗi thiếu ghi vào `storage/logs/untranslated-*.txt` khi APP_DEBUG) |
| Dịch tự động nội dung (hạn mức 500.000 ký tự/tháng) | `TranslateController` (cần `GOOGLE_TRANSLATE_KEY`) |
| Phân quyền: `users.role` admin/staff (Cài đặt, Người dùng chỉ admin) | middleware `super` |
| Làm sạch HTML từ trình soạn thảo | `App\Support\HtmlSanitizer` |
| Hướng dẫn sử dụng tiếng Việt | `docs/huong-dan-quan-tri.md` → `/admin/huong-dan` |

## Còn lại / cần khách cung cấp
- Nội dung đại lý (chiết khấu, MOQ, công nợ), ảnh chứng chỉ, ảnh cho vài sản phẩm; Zalo OA/Bot và danh sách nhân viên nhận tin.
- Module NMT AUTO cũ (Dịch vụ, Đối tác, Mạng xã hội, Menu, Liên hệ) vẫn còn trong code nhưng đã ẩn khỏi menu và không dùng ở frontend.
- TinyMCE trong layout admin đang dùng API key Tiny Cloud của base; nên thay bằng key riêng của dự án.

## Thêm tài liệu PDF vào dữ liệu mẫu
File PDF không đưa vào git. Copy PDF vào `database/seeders/mixiang-assets/docs/`, khai báo trong `mixiang-data.json` (mục `documents`: loại, tiêu đề 3 ngôn ngữ, `file`, sản phẩm gắn kèm) rồi seed. Với chứng chỉ/TDS nên tạo ảnh xem trước JPG vào `docs/previews/` (ví dụ `pdftoppm -r 110 -jpeg -f 1 -l 1 -singlefile file.pdf previews/ten`) và khai báo `preview`.

