# Hướng dẫn sử dụng trang quản trị Mixiang

> Bản có ảnh minh họa: mở `docs/huong-dan/index.html` bằng trình duyệt, hoặc xem ngay trong CMS ở **Hệ thống → Hướng dẫn sử dụng** (`/admin/huong-dan`).

Dành cho Giám đốc và nhân viên Mixiang. Không cần biết lập trình.
Địa chỉ trang quản trị: **tên-miền/admin** (ví dụ `mixiangpaint.com/admin`). Đăng nhập tại `tên-miền/login`.

## 1. Đăng nhập

1. Mở `/login`, nhập email và mật khẩu do quản trị cấp.
2. Có 2 vai trò:
   - **Quản trị:** làm được mọi việc, kể cả **Cài đặt** và **Người dùng & Zalo**.
   - **Nhân viên:** xử lý yêu cầu khách và sửa nội dung website; không vào được *Cài đặt* và *Người dùng*.
3. Quên mật khẩu: nhờ quản trị đặt lại ở mục **Người dùng & Zalo**.
4. Bấm tên của bạn ở góc trên bên phải → **Đăng xuất** khi dùng xong, nhất là trên máy dùng chung.

> **Lưu ý khi bàn giao:** đổi ngay mật khẩu mặc định của mọi tài khoản.

## 2. Xử lý yêu cầu của khách (việc hằng ngày)

Menu **Yêu cầu báo giá**. Con số đỏ là số yêu cầu mới chưa gọi lại (cũng hiện ở biểu tượng chuông phía trên).

Mỗi khi khách bấm "Gửi yêu cầu báo giá" hoặc đăng ký đại lý, hệ thống:
1. Lưu yêu cầu vào danh sách này.
2. Gửi tin Zalo cho những người đã bật "Nhận thông báo Zalo" (mục 11).

**Cách làm:**
1. Mở yêu cầu → xem **số điện thoại**, tên, ghi chú và **các sản phẩm khách đã chọn** (kèm quy cách, số lượng).
2. Bấm số điện thoại để gọi, hoặc "Mở Zalo".
3. Ở khung **Xử lý** bên phải: chọn **Trạng thái** (Mới → Đã gọi lại → Đã báo giá → Chốt đơn / Không chốt), chọn **Nhân viên phụ trách**, viết **Ghi chú nội bộ** (khách không thấy), bấm **Lưu**.

Dùng ô lọc phía trên danh sách để tìm theo số điện thoại, tên, trạng thái hoặc nguồn (Danh sách báo giá / Đăng ký đại lý).

## 3. Sản phẩm

Menu **Sản phẩm** → **Thêm sản phẩm** (hoặc biểu tượng bút ở từng dòng).

| Ô | Cách điền |
|---|---|
| Tên sản phẩm, Mô tả ngắn, Mô tả chi tiết | Nhập **tiếng Việt** ở phần chính. Mô tả chi tiết dùng trình soạn thảo (mục 8.1). |
| Quy cách & hướng dẫn thi công | **Quy cách** cách nhau bằng dấu chấm phẩy `;`, ví dụ `5kg;20kg;25kg` — khách chọn các quy cách này khi thêm vào báo giá. **Hướng dẫn thi công**: mỗi bước một dòng. |
| Thông số kỹ thuật | Thêm từng dòng "Tên thông số / Giá trị". |
| Danh mục | Chọn nhóm (Sơn & keo chống thấm, Vật tư bơm keo, Màng & lưới). |
| Tags | Gõ tag rồi Enter. Tag đã đánh dấu **tình huống tư vấn** (mục 6) sẽ gợi ý sản phẩm này ở "Bạn đang gặp vấn đề gì?". |
| Sản phẩm nổi bật | Bật để đưa vào "bánh xe" trang chủ; kéo thả thứ tự ở danh sách sản phẩm → lọc "nổi bật". Nên để 6–10 sản phẩm. |
| Kích hoạt | Tắt để ẩn sản phẩm khỏi website (không mất dữ liệu). |
| Ảnh đại diện | Bấm **Chọn ảnh** → mở File Manager, tải ảnh lên hoặc chọn ảnh có sẵn. Ảnh nền trắng, rõ nét, tối thiểu 600px. |
| Ảnh tách nền (PNG) | Ảnh sản phẩm **nền trong suốt**, dùng cho "bánh xe" Sản phẩm nổi bật. |
| Thư viện ảnh | Chọn **nhiều ảnh**; hiện thành dải ảnh nhỏ trong cửa sổ chi tiết sản phẩm. |
| **Bản dịch (English / 中文)** | Khung ở cuối form: nhập tên, mô tả, hướng dẫn, thông số bằng tiếng Anh/Trung, hoặc bấm **Dịch tự động từ tiếng Việt** (mục 10). Ô nào để trống thì website dùng tiếng Việt. |

Cột **Giá** trong form không dùng: **website không hiển thị giá**, giá do nhân viên báo khi gọi lại khách.

## 4. Danh mục (nhóm sản phẩm, chuyên mục bài viết)

Menu **Danh mục**. Loại *product* = nhóm sản phẩm (hiện ở trang chủ, kèm **ảnh đại diện**); loại *post* = chuyên mục bài viết (Kiến thức, Công trình, Kỹ thuật, Cẩm nang…). Có khung **Bản dịch** cho tên.

## 5. Banner, Video, Đánh giá

- **Banner đầu trang chủ:** quản lý trong **Nội dung trang chủ → Đầu trang (banner) → Slide banner** (thêm/bớt/đổi thứ tự bằng nút; mỗi slide có ảnh, dòng nhỏ, tiêu đề, mô tả, 3 ngôn ngữ). Nên có 3 slide.
- **Video thi công** (Trang chủ & menu → Nội dung trang chủ → *Mục Video thi công*): tiêu đề, thời lượng (ví dụ `02:45`), link video (Facebook/YouTube), ảnh bìa; mỗi trường có 3 ô Tiếng Việt / English / 中文.
- **Đánh giá khách hàng** (… → *Mục Đánh giá khách hàng*): tên, chức danh/nơi ở, nội dung, số sao 1–5. Chỉ đăng đánh giá thật.
- **Hỏi đáp (FAQ)** (… → *Mục Hỏi đáp*): câu hỏi và câu trả lời (3 ngôn ngữ), thứ tự (nút ↑ ↓), bật/tắt hiển thị. Hiện ở mục "Câu hỏi thường gặp" trên trang chủ và tự sinh dữ liệu cấu trúc FAQ cho Google. Tiêu đề mục sửa ở **Nội dung trang chủ → Hỏi đáp (FAQ)**. Chỉ ghi nội dung đúng với chính sách thật của Mixiang.

## 6. Tags và tình huống tư vấn ("Bạn đang gặp vấn đề gì?")

Menu **Tags & tình huống tư vấn**.
- Muốn một tag hiện thành **tình huống tư vấn** trên trang chủ: bật **"Là tình huống tư vấn"**, điền **icon** (tên icon tại fonts.google.com/icons, ví dụ `roofing`), mô tả ngắn, thứ tự, và bản dịch.
- Sau đó vào từng sản phẩm phù hợp và gắn tag đó.
- Muốn ẩn: bỏ tick "Hiển thị".

## 7. Nội dung trang chủ (chính sách đại lý, Về Mixiang…)

Menu **Nội dung trang chủ**. Sửa các đoạn chữ cố định:
- **Dải 3 điểm mạnh** dưới banner.
- **Đại lý:** tiêu đề, quyền lợi (chiết khấu, đơn tối thiểu, công nợ, hỗ trợ…), quy trình 4 bước.
- **Về Mixiang:** đoạn giới thiệu và 4 số liệu.

Mỗi mục có 3 ô (Tiếng Việt / English / 中文). **Để trống** thì website dùng chữ mặc định (hiện mờ trong ô). Các chỗ ghi `[Mixiang bổ sung …]` là chỗ cần điền thông tin thật. Bấm **Lưu nội dung** ở cuối trang.

## 8. Bài viết (Blog)

Menu **Bài viết / Blog** → Thêm bài viết.
- Nhập **tiêu đề, tóm tắt, nội dung** bằng tiếng Việt; bản English/中文 ở khung **Bản dịch**.
- **Nội dung** soạn trong trình soạn thảo (mục 8.1). Chọn đoạn chữ rồi chọn **Heading 2 / Heading 3** ở ô định dạng; **mục lục bài viết được tạo tự động** từ các tiêu đề này.
- Chọn **Danh mục** (chuyên mục), ngày đăng, ảnh đại diện và các ô SEO (Meta title, Meta description).

### 8.1. Dùng trình soạn thảo

- Thanh công cụ: định dạng đoạn/tiêu đề, **đậm**, *nghiêng*, danh sách, liên kết, **chèn ảnh** (từ File Manager), bảng.
- Dán nội dung từ Word/web: nếu chữ bị lệch kiểu, chọn lại và bấm *Xóa định dạng*.
- Vì lý do an toàn, hệ thống tự loại bỏ mã lạ (script, iframe, liên kết `javascript:`…) khi lưu.

## 9. Tài liệu (catalogue, MSDS, chứng chỉ, bảng giá đại lý)

Menu **Tài liệu (catalog, MSDS…)**. Bấm **Chọn file** (File Manager) và chọn **Loại**:

| Loại | Hiển thị ở đâu |
|---|---|
| Catalogue | Nút "Tải catalog" ở mục Tài liệu kỹ thuật |
| MSDS | Gắn với **một sản phẩm** (ô "Gắn với sản phẩm"); khách chọn sản phẩm rồi tải |
| TDS | Trang Tài liệu và cửa sổ chi tiết sản phẩm (gắn sản phẩm) |
| Chứng chỉ | Dải "Chứng chỉ & hồ sơ chất lượng": **ảnh scan JPG/PNG khổ A4 dọc** (khách bấm để xem lớn); file PDF cũng được, sẽ mở ở thẻ mới |
| Bảng giá đại lý | Chỉ hiện **sau khi khách đăng ký đại lý** (nhập số điện thoại) |

File Manager chỉ nhận ảnh và PDF; các file có thể chạy mã (.php, .html…) bị chặn.

## 10. Dịch tự động (Việt → Anh, Trung)

- Có nút **Dịch tự động từ tiếng Việt** trong khung Bản dịch (sản phẩm, danh mục, bài viết, banner, tag) và trong Nội dung trang chủ, Video, Đánh giá. Nhập tiếng Việt, bấm nút, hệ thống điền ô English và 中文. **Luôn đọc lại và sửa tay** nếu cần.
- Hạn mức **500.000 ký tự mỗi tháng**; số đã dùng hiện ở trang **Nội dung trang chủ**. Hết hạn mức, bạn vẫn nhập tay được.
- Nếu hiện "Chưa cấu hình khóa dịch": nhờ AMD gắn khóa dịch vụ dịch (một lần, biến `GOOGLE_TRANSLATE_KEY`).

## 11. Người dùng và nhận thông báo Zalo (chỉ quản trị)

Menu **Người dùng & Zalo**: thêm nhân viên (tên, email, mật khẩu, vai trò), đổi mật khẩu, xóa.

**Để một người nhận tin Zalo khi có yêu cầu mới:**
1. Mở người dùng đó, bật **Nhận thông báo Zalo**, lưu.
2. Ở khung **Liên kết Zalo**, bấm **Tạo mã Zalo** → hiện mã dạng `/noti ABCD1234` (hạn dùng vài ngày).
3. Người đó mở Zalo, tìm **bot Zalo của Mixiang**, nhắn đúng nội dung `/noti ABCD1234`.
4. Bot trả lời đã liên kết → từ đó người này nhận tin mỗi khi có yêu cầu mới. Muốn đổi người: bấm **Gỡ Zalo**.

Menu **Nhật ký Zalo** ghi lại mọi tin đã gửi và trạng thái (`sent` đã gửi, `failed` lỗi kèm lý do, `dry-run` chế độ thử chưa gửi thật).

## 12. Cài đặt (chỉ quản trị)

Menu **Cài đặt** chia theo nhóm: tên công ty, MST, **hotline** (nút Gọi và số hiển thị khắp website), hotline phụ (cách nhau dấu `|`), email, địa chỉ kho, số Zalo, link Fanpage, link Google Maps, tên miền, SEO, chân trang. Đổi xong bấm **Lưu**. Nếu website chưa đổi, bấm biểu tượng xóa cache ở thanh trên.

## 13. Việc nên làm định kỳ

- Mỗi ngày: xử lý yêu cầu mới; kiểm tra Nhật ký Zalo nếu nghi ngờ không nhận tin.
- Khi có sản phẩm/quy cách mới: thêm hoặc sửa ở **Sản phẩm** và cập nhật bảng giá đại lý ở **Tài liệu**.
- Mỗi tuần/tháng: đăng bài mới ở **Bài viết**, thay banner theo chương trình.
- Sao lưu dữ liệu: nhờ AMD cài sao lưu tự động (cơ sở dữ liệu và thư mục `storage/app/public`).

## 14. Gặp sự cố?

| Hiện tượng | Cách xử lý |
|---|---|
| Tải ảnh/file báo lỗi | Kiểm tra định dạng (ảnh JPG/PNG/WEBP, tài liệu PDF) và dung lượng. |
| Sửa xong website chưa đổi | Bấm xóa cache (biểu tượng mũi tên vòng ở thanh trên) rồi tải lại trang bằng Ctrl+F5. |
| Không nhận được tin Zalo | Xem **Nhật ký Zalo**, làm lại bước liên kết ở mục 11. |
| Vẫn lỗi | Liên hệ AMD AI Solutions: 033 588 9293 · amdnewtech68@gmail.com |

## Trang tĩnh, footer, Fanpage và bản đồ

- **Menu "Về Mixiang" và "Liên hệ"** trỏ tới hai trang trong **Trang tĩnh** có slug `ve-mixiang` và `lien-he`. Sửa nội dung (3 ngôn ngữ) ngay trong trang đó; **không đổi slug** vì menu dùng slug để tìm trang. Template "Giới thiệu" tự thêm bảng thông tin công ty; template "Liên hệ" tự thêm thông tin liên hệ, bản đồ và form nhận báo giá.
- **Footer** lấy từ **Cài đặt**: hàng trên cùng là thông tin công ty (tên, đoạn giới thiệu ở mục Footer, hotline chính và hotline phụ nhiều số cách nhau dấu `|` — mỗi số một dòng bấm gọi được, email, Zalo, địa chỉ, kho, giờ làm việc); hàng dưới gồm Danh mục, Chính sách & Hỗ trợ, Fanpage và Bản đồ; MST nằm ở dòng bản quyền cuối trang.
- **Fanpage:** nhập link trang ở Cài đặt → Mạng xã hội → Facebook, **dạng `https://www.facebook.com/profile.php?id=...` hoặc `https://www.facebook.com/<tên trang>`** (link dạng `/share/...` không nhúng được). Khung Page plugin tự dựng từ link này.
- **Bản đồ:** tự dựng từ **Địa chỉ kho hàng** (Cài đặt → Liên hệ), không cần dán mã nhúng. Nút "Mở Google Maps" ở footer tự tạo link từ địa chỉ kho; muốn ghim đúng điểm thì dán link chia sẻ của Google Maps vào ô "Link nút Mở Google Maps".
- **Video thi công:** bấm vào thẻ video sẽ mở cửa sổ phát ngay trên trang (link YouTube, Vimeo, Facebook video/reel hoặc file `.mp4`; reel và YouTube Shorts phát khung dọc). Ở form video, dán link rồi bấm **"Lấy thông tin tự động"**: hệ thống điền thời lượng và tải ảnh bìa (YouTube/Vimeo còn lấy cả tiêu đề; Facebook chỉ gợi ý tiêu đề từ dòng đầu chú thích, cần chỉnh lại). Nếu quên, hệ thống cũng thử lấy khi bấm Lưu. Video riêng tư hoặc bị giới hạn thì Facebook không trả thông tin — khi đó tự chọn ảnh bìa và nhập thời lượng (không bắt buộc).
- **Chứng chỉ:** menu **Sản phẩm → Chứng chỉ**. Tải nhiều ảnh scan/PDF cùng lúc (tối đa 30 file, mỗi file 12MB), rồi bấm "Sửa" để đặt tên chuẩn 3 ngôn ngữ và thứ tự. Chứng chỉ hiện ở khối "Chứng chỉ & hồ sơ chất lượng" trên trang chủ. Với file **PDF**, chọn thêm **ảnh xem trước** (ảnh chụp trang giấy chứng nhận) ở form Sửa: trang chủ hiện ảnh đó kèm nhãn PDF, khách bấm vào ảnh sẽ xem lớn và có nút "Mở PDF đầy đủ". Không có ảnh xem trước thì hiện biểu tượng PDF.
- **Đơn tối thiểu (MOQ), chiết khấu, điều kiện công nợ:** Nội dung trang chủ → nhóm "Đại lý — tiêu đề và chính sách" → các ô "Quyền lợi 2/3/5". Các mô tả dưới tiêu đề mục, khối Catalog/MSDS/Chứng chỉ và nhãn dưới banner cũng sửa tại Nội dung trang chủ. Ảnh khối "Về Mixiang": Nội dung trang chủ → Mục Về Mixiang → ô ảnh.
- **Trang chi tiết sản phẩm:** gallery lấy ảnh chính + ảnh phụ của sản phẩm (có nút phóng to, mũi tên, vuốt trên điện thoại). Ô "Quy cách" lấy từ trường quy cách; "Thông số sản phẩm" lấy từ bảng thông số; **mỗi dòng của ô "Hướng dẫn thi công" thành một bước** (đánh số tự động). Hai ô "Giá" và "Giao hàng" và dải 4 điểm mạnh dưới gallery sửa ở Nội dung trang chủ → nhóm "Trang chi tiết sản phẩm". Nút "Nhận báo giá sỉ" thêm sản phẩm với quy cách và số lượng đã chọn rồi mở danh sách báo giá; nút Zalo dùng số Zalo ở Cài đặt (để trống = dùng hotline).

## Bản đồ: khối trên website → sửa ở đâu

| Trên website | Sửa ở menu CMS |
|---|---|
| Thanh trên cùng, chữ trên banner, nhãn, các mô tả dưới tiêu đề, khối Đại lý / Quy trình / Về Mixiang / Chứng chỉ, form báo giá | **Trang chủ & menu → Nội dung trang chủ** |
| Ảnh + chữ banner (slide) | Trang chủ & menu → Nội dung trang chủ → Đầu trang (banner) |
| Menu trên cùng (header) và cột "Chính sách & Hỗ trợ" ở footer | **Trang chủ & menu → Menu header / footer** (kéo thả, tối đa 3 cấp; có sẵn mục "Trang hệ thống") |
| Video thi công, Đánh giá, Hỏi đáp | Trang chủ & menu → Nội dung trang chủ → các khối Video / Đánh giá / Hỏi đáp |
| Sản phẩm (kể cả "Nổi bật" ở vòng Orbit), nhóm sản phẩm, tình huống tư vấn | Sản phẩm → Danh sách sản phẩm / Danh mục / Tags & tình huống tư vấn |
| Catalogue, bảng giá đại lý, MSDS, TDS | Sản phẩm → Tài liệu & MSDS |
| Chứng chỉ & hồ sơ chất lượng | Sản phẩm → Chứng chỉ |
| Blog, Về Mixiang, Liên hệ | Bài viết & trang → Bài viết / Trang tĩnh |
| Logo, favicon, tên website, SEO (tiêu đề, mô tả, từ khóa, ảnh chia sẻ), hotline, địa chỉ, giờ làm việc, MST, Fanpage, Zalo, bản đồ, mạng xã hội, bản quyền | **Hệ thống → Cài đặt** |
| Khách để lại số điện thoại / đăng ký đại lý | Khách hàng → Yêu cầu báo giá (lọc theo nguồn); thông báo Zalo xem ở Nhật ký Zalo |

Ghi chú:
- **Menu** nếu để trống toàn bộ thì website tự dùng menu mặc định. Liên kết nội bộ nhập dạng `/tu-van`, `/tai-lieu`, `/tin-tuc`, `/#dai-ly`; mục gắn với danh mục/trang/bài viết tự lấy tên theo ngôn ngữ đang xem.
- **Logo:** ảnh vuông hoặc tròn hiển thị cạnh chữ MIXIANG ở header và footer; để trống = hiện chữ "M".
- Mạng xã hội (YouTube, TikTok, WhatsApp, WeChat) chỉ hiện ở footer khi có nhập. Fanpage Facebook lấy từ ô Facebook.

## Bố cục màn hình quản trị và ngôn ngữ

- **Công tắc VI / EN / 中文** ở thanh trên cùng đổi ngôn ngữ của **cả trang quản trị**: nhãn, nút, gợi ý (dịch từ `lang/en.json` và `lang/zh.json`) và nội dung đang soạn. Mỗi trường nội dung chỉ có **một ô**: chọn EN thì mọi ô tên, mô tả, nội dung (kể cả trình soạn thảo và thông số sản phẩm) chuyển sang bản English; chọn 中文 thì sang bản tiếng Trung. Các ô không dịch (giá, ảnh, bật/tắt…) giữ nguyên. Ô để trống thì website dùng tiếng Việt. Ở các trang danh sách, tên sản phẩm, danh mục, bài viết… cũng hiển thị theo ngôn ngữ đã chọn.
- Khi đang ở EN hoặc 中文, thanh xanh phía trên có nút **"Dịch tự động từ tiếng Việt"**: dịch cả trang một lần, chỉ điền các ô đang trống (không ghi đè phần đã soạn tay). Nên đọc lại bản dịch trước khi lưu.
- Trang **Hướng dẫn sử dụng** này luôn bằng tiếng Việt. Muốn thêm chữ mới vào giao diện quản trị, thêm cặp "câu tiếng Việt → bản dịch" vào `lang/en.json` và `lang/zh.json` (cùng file với website; chuỗi chưa có bản dịch được ghi vào `storage/logs/untranslated-<ngôn ngữ>.txt` khi bật debug).
- Mọi form Thêm/Sửa dùng cùng một khuôn như WordPress: **cột trái** là nội dung (kể cả các khối phụ như Liên kết Zalo), **cột phải** bắt đầu bằng hộp **Xuất bản** (ngày tạo/cập nhật, nút Hủy và nút Lưu/Cập nhật) rồi các thiết lập hiển thị. Cột phải dính theo khi cuộn trang nên nút Lưu luôn trong tầm nhìn.
- Mọi ô ảnh/tệp (kể cả ảnh đại diện người dùng và các ảnh trong Cài đặt) đều mở **File Manager** để chọn hoặc tải lên.

## Cài đặt

Các nhóm: **Chung** (tên website/công ty, MST, người đại diện, giấy phép ĐKKD, tên miền, ngôn ngữ mặc định, số mục mỗi trang), **Giao diện** (logo vuông, **logo header**, logo footer, favicon, ảnh nền dải tiêu đề các trang trong, ảnh khối Về Mixiang), **Liên hệ**, **Mạng xã hội** (thêm WhatsApp, WeChat, Zalo OA), **SEO & theo dõi** (SEO mặc định, ảnh chia sẻ, mã xác minh Search Console, Google Analytics 4, Facebook Pixel, mã tùy chỉnh trong `<head>` và cuối `<body>`) và **Footer**. Chỉ tài khoản "Quản trị" thấy mục Cài đặt; mã tùy chỉnh được chèn nguyên văn vào website nên chỉ dán mã từ nguồn đáng tin.

## Danh mục và dịch tự động

- **Danh mục** là mục riêng ngay dưới Dashboard vì dùng chung cho hai nơi, phân biệt bằng **Loại**: *Nhóm sản phẩm* (hiện ở menu Sản phẩm, trang chủ, lọc sản phẩm) và *Chuyên mục bài viết* (hiện ở blog). Form sản phẩm chỉ cho chọn nhóm sản phẩm; form bài viết chỉ cho chọn chuyên mục bài viết.
- **Dịch tự động** dùng Google Cloud Translation. Để bật: tạo khóa API (Cloud Translation API v2, nhớ bật thanh toán), điền vào `.env` dòng `GOOGLE_TRANSLATE_KEY=<khóa>` rồi chạy `php artisan config:clear`. Hệ thống chỉ dịch ngôn ngữ đang chọn, chỉ điền ô trống và giới hạn 500.000 ký tự mỗi tháng (số đã dùng hiện ở màn Nội dung trang chủ). Chưa có khóa thì nút báo rõ và bạn nhập tay bản EN/中文.

### Lấy GOOGLE_TRANSLATE_KEY (Cloud Translation Basic v2)

1. Vào [Google Cloud Console](https://console.cloud.google.com), chọn hoặc tạo một **project**, và gắn **tài khoản thanh toán** cho project (bắt buộc kể cả khi dùng gói miễn phí).
2. **APIs & Services → Library**, tìm **Cloud Translation API** rồi bấm **Enable**.
3. **APIs & Services → Credentials → Create credentials → API key**.
4. Bấm vào khóa vừa tạo để **giới hạn**: *API restrictions* chọn chỉ **Cloud Translation API**; *Application restrictions* chọn **IP addresses** và nhập IP máy chủ website (khóa chỉ được gọi từ máy chủ, không dùng ở trình duyệt).
5. Điền vào `.env`: `GOOGLE_TRANSLATE_KEY=<khóa>` rồi chạy `php artisan config:clear`. Không đưa khóa vào git.
6. Kiểm tra nhanh: `curl "https://translation.googleapis.com/language/translate/v2?key=<khóa>&q=xin%20chao&source=vi&target=en"`.
7. Phòng chi phí ngoài ý muốn: **Billing → Budgets & alerts** đặt ngân sách nhỏ kèm email cảnh báo; **APIs & Services → Cloud Translation API → Quotas** đặt hạn mức ký tự mỗi ngày.

Gói Basic v2 hỗ trợ API key (Advanced v3 thì không). Theo trang giá của Google, 500.000 ký tự đầu mỗi tháng miễn phí, vượt mức tính khoảng 20 USD cho mỗi triệu ký tự; hệ thống cũng tự chặn ở 500.000 ký tự/tháng.

## Chống spam (CAPTCHA) cho form báo giá / đăng ký đại lý

Vào **Hệ thống → Cài đặt chung → Chống spam**:

1. **Dịch vụ CAPTCHA:** chọn *Cloudflare Turnstile* (khuyến nghị, miễn phí) hoặc *Google reCAPTCHA v3*. Chọn *Tắt* thì không kiểm tra.
2. **Turnstile:** vào dash.cloudflare.com → *Turnstile* → *Add widget* → nhập tên miền website, chế độ **Managed** → lấy *Site key* và *Secret key*.
   **reCAPTCHA v3:** vào google.com/recaptcha/admin → tạo khóa loại **v3** (thêm tên miền) → lấy *Site key* và *Secret key*.
3. Dán hai khóa vào ô tương ứng rồi **Lưu**. Cả hai khóa phải có thì mới bật.

Khách thật không phải bấm gì (CAPTCHA chạy ẩn; Turnstile chỉ hiện ô xác nhận khi nghi ngờ). Ngoài ra form còn có ô bẫy bot ẩn và giới hạn 20 lượt gửi/phút/IP. Nếu dịch vụ CAPTCHA tạm thời không truy cập được, website vẫn nhận yêu cầu (có ghi log) để không mất khách.

## SEO và theo dõi (tracking)

**SEO (tự động, không cần cấu hình):**
- Mỗi trang có thẻ `canonical` và `hreflang` cho 3 ngôn ngữ. Tiếng Việt là địa chỉ gốc, bản English/中文 là `?lang=en` / `?lang=zh`, nên Google lập chỉ mục được cả ba bản.
- `sitemap.xml` tự cập nhật (trang chủ, nhóm và chi tiết sản phẩm, bài viết, trang tĩnh, kèm bản ngôn ngữ); `robots.txt` trỏ tới sitemap và chặn `/admin`, `/bao-gia`, kết quả tìm kiếm.
- Dữ liệu có cấu trúc: Tổ chức + Website (mọi trang), Bài viết, Sản phẩm, Hỏi đáp. Sau khi lên tên miền thật, gửi `https://<tên-miền>/sitemap.xml` vào Google Search Console (mã xác minh dán ở Cài đặt → SEO).
- Từng bài viết/trang/sản phẩm có ô Meta title và Meta description riêng; nên điền cho bài quan trọng.

**Mã theo dõi (Cài đặt → SEO & theo dõi):** Google Analytics 4, Google Tag Manager, Google Ads (ID + nhãn chuyển đổi), Facebook Pixel, TikTok Pixel, Microsoft Clarity. Chỉ ô nào có mã mới gắn. Khi khách gửi yêu cầu thành công, website bắn sự kiện chuyển đổi `generate_lead` (GA4/GTM), chuyển đổi Google Ads, `Lead` (Facebook), `SubmitForm` (TikTok). Dùng GTM thì để trống GA4/Pixel để khỏi đếm trùng.

**Nguồn khách:** website lưu UTM (`utm_source`, `utm_medium`, `utm_campaign`…), `gclid`, `fbclid`, trang giới thiệu của lần đầu và lần gần nhất khách vào, rồi gửi kèm yêu cầu. Ở **Yêu cầu báo giá**, mỗi yêu cầu có cột **Kênh** (Google Ads, Facebook Ads, Google tìm kiếm, Zalo, Truy cập trực tiếp…), lọc được theo kênh, và trang chi tiết có đủ thông số. Tin Zalo báo nhân viên cũng ghi kênh và chiến dịch. Gắn UTM vào link quảng cáo, ví dụ `https://<tên-miền>/?utm_source=facebook&utm_medium=cpc&utm_campaign=son-san-epoxy`.
