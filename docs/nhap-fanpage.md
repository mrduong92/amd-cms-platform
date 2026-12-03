# Nhập nội dung fanpage Mixiang bằng Facebook Graph API

Mục đích: lấy bài đăng, video/reel và ảnh từ fanpage **Tổng Kho Sơn Mixiang Người Trung - Không Qua Trung Gian** làm dữ liệu khởi đầu cho website (bài viết blog, mục Video thi công, ảnh còn thiếu của sản phẩm).
Chỉ dùng cho **fanpage của chính Mixiang, với sự đồng ý của quản trị trang**. Lệnh không đọc tin nhắn, bình luận hay dữ liệu cá nhân.

## 1. Lấy Page access token (do quản trị fanpage làm)

1. Vào [developers.facebook.com](https://developers.facebook.com) → **My Apps → Create app** (loại *Business*). Người tạo phải là quản trị của fanpage.
2. Mở **Tools → Graph API Explorer**, chọn app vừa tạo, mục *User or Page* chọn **Get Page Access Token**, chọn fanpage Mixiang.
3. Ở *Permissions* thêm `pages_show_list` và `pages_read_engagement`, bấm **Generate Access Token** và đồng ý.
4. (Khuyến nghị) Dán token vào **Access Token Debugger** → *Extend Access Token* để lấy token sống lâu.
5. Điền vào `.env` (không commit, không gửi qua chat/email công khai):
   ```
   FB_PAGE_TOKEN=<token>
   FB_PAGE_ID=61584317206396
   ```
   rồi `php artisan config:clear`.
6. Nhập xong hãy **thu hồi token** (Settings → Business Integrations hoặc đổi mật khẩu Facebook).

Nếu Facebook báo lỗi quyền (#200/#10): kiểm tra người tạo token đúng là quản trị trang và app đang ở chế độ *Development* với người đó là Admin/Developer của app.

## 2. Chạy nhập

```bash
# Xem trước sẽ nhập gì (không ghi gì)
php artisan fb:import --dry-run --limit=100 --products

# Nhập thật: bài viết + video lưu NHÁP ẨN; bổ sung ảnh cho sản phẩm chưa có ảnh
php artisan fb:import --limit=100 --products
```

| Tuỳ chọn | Ý nghĩa |
|---|---|
| `--limit=N` | Số bài đăng tối đa đọc (mặc định 60) |
| `--since=2026-01-01` | Chỉ lấy bài từ ngày này |
| `--products` | Điền ảnh cho sản phẩm chưa có ảnh, khớp theo **tên sản phẩm** trong nội dung bài (đọc kỹ báo cáo, vì ảnh quảng cáo có chữ chèn không phải lúc nào cũng hợp) |
| `--no-posts` / `--no-videos` | Bỏ qua bài viết / video |
| `--publish` | Đăng ngay thay vì lưu nháp |
| `--dry-run` | Chỉ liệt kê |

Quy tắc nhập:
- **Bài đăng dài** (từ khoảng 140 ký tự trở lên) → bài viết blog. Dòng đầu thành tiêu đề, chữ in đậm kiểu Unicode của Facebook được đổi về chữ thường, hashtag cuối bị bỏ, gạch đầu dòng (✔ •) thành danh sách, các ảnh đính kèm được tải về. Chuyên mục tự đoán theo nội dung (Công trình / Kỹ thuật / Kiến thức / Cẩm nang), sửa lại trong CMS nếu cần.
- **Video / reel** → mục Video thi công (link gốc, ảnh bìa, thời lượng lấy nếu Facebook cho phép).
- Bài ngắn (chúc mừng, thông báo) bị bỏ qua.
- **Chạy lại không bị trùng**: bài đã nhập (mã Facebook) và video cùng link được bỏ qua.
- Bài viết và video vào ở trạng thái **ẩn**: vào CMS để đọc lại, nhờ nút **Dịch tự động** tạo bản English/中文, rồi bật hiển thị.

## 3. Sau khi nhập
- Rà từng bài: sửa tiêu đề, tóm tắt, chuyên mục, bỏ đoạn chỉ có tính quảng cáo.
- Chú ý bản quyền ảnh/nhạc/người xuất hiện trong ảnh và video.
- Nội dung mẫu cũ (bài viết, đánh giá, hỏi đáp do AMD soạn) có thể ẩn đi khi đã có bài thật: CMS → Bài viết, hoặc `MIXIANG_SEED_SAMPLES=false` khi seed lại.
