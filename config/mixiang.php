<?php

return [
    'locales' => ['vi' => 'VI', 'en' => 'EN', 'zh' => '中文'],

    // "Tư vấn theo vấn đề": khách chọn tình huống -> gợi ý vật tư
    'problems' => [
        'san-thuong' => ['vi' => 'Thấm sân thượng, mái', 'en' => 'Leaking roof or terrace', 'zh' => '屋顶露台渗漏', 'icon' => 'roofing',
            'hint' => ['vi' => 'Mặt bê tông thấm khi mưa', 'en' => 'Concrete leaking when it rains', 'zh' => '下雨时混凝土面渗水']],
        'nut' => ['vi' => 'Tường nứt, thấm ngầm', 'en' => 'Cracked walls, hidden seepage', 'zh' => '墙体开裂、暗渗', 'icon' => 'build',
            'hint' => ['vi' => 'Vết nứt, rò rỉ cần xử lý', 'en' => 'Cracks and leaks to be treated', 'zh' => '需要处理的裂缝和渗漏']],
        'mang' => ['vi' => 'Dán màng chống thấm', 'en' => 'Laying waterproof membrane', 'zh' => '铺贴防水卷材', 'icon' => 'layers',
            'hint' => ['vi' => 'Sân thượng, sàn vệ sinh', 'en' => 'Terraces, bathroom floors', 'zh' => '露台、卫生间地面']],
        'san-xuong' => ['vi' => 'Sàn xưởng cần phủ', 'en' => 'Factory floor coating', 'zh' => '厂房地坪涂装', 'icon' => 'warehouse',
            'hint' => ['vi' => 'Sàn bê tông nhà xưởng, kho', 'en' => 'Concrete floors of factories and warehouses', 'zh' => '厂房、仓库混凝土地面']],
        'nong' => ['vi' => 'Mái, tường hắt nóng', 'en' => 'Hot roofs and walls', 'zh' => '屋顶墙面隔热', 'icon' => 'wb_sunny',
            'hint' => ['vi' => 'Giảm hấp thụ nhiệt', 'en' => 'Reduce heat absorption', 'zh' => '减少吸热']],
        'gach' => ['vi' => 'Gạch cũ muốn đổi màu', 'en' => 'Old tiles to recolour', 'zh' => '旧瓷砖换色', 'icon' => 'palette',
            'hint' => ['vi' => 'Làm mới không cần đục gạch', 'en' => 'Refresh without removing tiles', 'zh' => '无需拆砖即可翻新']],
        'ri-set' => ['vi' => 'Rỉ sét, sắt thép', 'en' => 'Rusted steel', 'zh' => '钢铁锈蚀', 'icon' => 'handyman',
            'hint' => ['vi' => 'Cửa, khung, mái tôn bị rỉ', 'en' => 'Rusted doors, frames and metal roofs', 'zh' => '门、框架、铁皮屋顶生锈']],
        'kinh' => ['vi' => 'Kính cần che mờ', 'en' => 'Glass to be frosted', 'zh' => '玻璃需磨砂', 'icon' => 'window',
            'hint' => ['vi' => 'Vách kính, cửa sổ', 'en' => 'Glass partitions and windows', 'zh' => '玻璃隔断、窗户']],
    ],


    // Khối chữ trên trang chủ mà Mixiang tự sửa ở /admin/content. Để trống ô nào thì dùng chữ mặc định bên dưới.
    // Mỗi mục: [nhãn, chữ mặc định (tiếng Việt), kiểu: line|text]. ":n" = số sản phẩm.
    'content' => [
        'Dải 3 điểm mạnh (dưới banner)' => [
            'usp.1' => ['Điểm 1', 'Giá phân phối đại lý', 'line'],
            'usp.2' => ['Điểm 2 (":n" là số sản phẩm)', ':n sản phẩm, đủ quy cách', 'line'],
            'usp.3' => ['Điểm 3', 'Đã gồm VAT · chưa gồm vận chuyển', 'line'],
        ],
        'Đại lý — tiêu đề và chính sách' => [
            'dealer.eyebrow' => ['Dòng nhỏ phía trên', 'Dành cho đại lý, cửa hàng VLXD, nhà thầu', 'line'],
            'dealer.title' => ['Tiêu đề', 'Trở thành đại lý Mixiang', 'line'],
            'dealer.intro' => ['Đoạn giới thiệu', 'Nhập hàng theo giá phân phối đại lý cho cả 3 nhóm: sơn & keo chống thấm, vật tư bơm keo, màng & lưới. Giá đã gồm VAT, chưa gồm vận chuyển.', 'text'],
            'dealer.b1.t' => ['Quyền lợi 1 — tiêu đề', 'Giá phân phối đại lý', 'line'],
            'dealer.b1.d' => ['Quyền lợi 1 — nội dung', 'Bảng giá riêng cho đại lý, đã gồm VAT.', 'text'],
            'dealer.b2.t' => ['Quyền lợi 2 — tiêu đề', 'Chiết khấu theo sản lượng', 'line'],
            'dealer.b2.d' => ['Quyền lợi 2 — nội dung (mức chiết khấu)', '[Mixiang bổ sung mức chiết khấu]', 'text'],
            'dealer.b3.t' => ['Quyền lợi 3 — tiêu đề', 'Đơn tối thiểu', 'line'],
            'dealer.b3.d' => ['Quyền lợi 3 — nội dung (MOQ)', '[Mixiang bổ sung MOQ]', 'text'],
            'dealer.b4.t' => ['Quyền lợi 4 — tiêu đề', 'Vận chuyển', 'line'],
            'dealer.b4.d' => ['Quyền lợi 4 — nội dung', 'Giá chưa gồm vận chuyển. Phí báo theo khu vực khi chốt đơn.', 'text'],
            'dealer.b5.t' => ['Quyền lợi 5 — tiêu đề', 'Thanh toán, công nợ', 'line'],
            'dealer.b5.d' => ['Quyền lợi 5 — nội dung (điều kiện công nợ)', '[Mixiang bổ sung điều kiện]', 'text'],
            'dealer.b6.t' => ['Quyền lợi 6 — tiêu đề', 'Hỗ trợ bán hàng', 'line'],
            'dealer.b6.d' => ['Quyền lợi 6 — nội dung', 'Tài liệu kỹ thuật, hướng dẫn thi công. [Mixiang bổ sung: hàng mẫu, biển bảng…]', 'text'],
        ],
        'Đại lý — quy trình 4 bước' => [
            'dealer.s1.t' => ['Bước 1 — tiêu đề', 'Đăng ký', 'line'],
            'dealer.s1.d' => ['Bước 1 — mô tả', 'Để lại số điện thoại, khu vực', 'line'],
            'dealer.s2.t' => ['Bước 2 — tiêu đề', 'Nhận bảng giá', 'line'],
            'dealer.s2.d' => ['Bước 2 — mô tả', 'Tải ngay + Mixiang gọi tư vấn', 'line'],
            'dealer.s3.t' => ['Bước 3 — tiêu đề', 'Chốt đơn', 'line'],
            'dealer.s3.d' => ['Bước 3 — mô tả', 'Theo quy cách, số lượng', 'line'],
            'dealer.s4.t' => ['Bước 4 — tiêu đề', 'Giao hàng', 'line'],
            'dealer.s4.d' => ['Bước 4 — mô tả', 'Từ kho Sơn Đồng, Hà Nội', 'line'],
        ],
        'Về Mixiang' => [
            'about.eyebrow' => ['Dòng nhỏ phía trên', 'Về Mixiang', 'line'],
            'about.title' => ['Tiêu đề', 'Phân phối sơn & vật tư chống thấm cho đại lý', 'line'],
            'about.text' => ['Đoạn giới thiệu (năm thành lập, năng lực kho, khu vực phân phối…)', 'Công ty TNHH Thương mại Mixiang cung cấp sơn chống thấm, sơn sàn Epoxy, vật tư bơm keo, màng và lưới chống thấm cho đại lý, cửa hàng vật liệu xây dựng và nhà thầu. [Mixiang bổ sung: năm thành lập, năng lực kho, khu vực đang phân phối.]', 'text'],
            'about.k1.v' => ['Số liệu 1 — con số (":n" là số sản phẩm)', ':n sản phẩm', 'line'],
            'about.k1.l' => ['Số liệu 1 — chú thích', '3 nhóm vật tư chống thấm', 'line'],
            'about.k2.v' => ['Số liệu 2 — con số', '300g – 50kg', 'line'],
            'about.k2.l' => ['Số liệu 2 — chú thích', 'Đủ quy cách lẻ & thùng lớn', 'line'],
            'about.k3.v' => ['Số liệu 3 — con số', 'Giá đã gồm VAT', 'line'],
            'about.k3.l' => ['Số liệu 3 — chú thích', 'Chưa gồm vận chuyển', 'line'],
            'about.k4.v' => ['Số liệu 4 — con số', 'Kho Hà Nội', 'line'],
            'about.k4.l' => ['Số liệu 4 — chú thích', 'Sơn Đồng, Hoài Đức', 'line'],
        ],
    ],

    'post_sections' => [
        'kien-thuc' => ['vi' => 'Kiến thức', 'en' => 'Guides', 'zh' => '知识'],
        'cong-trinh' => ['vi' => 'Công trình', 'en' => 'Projects', 'zh' => '工程'],
        'ky-thuat' => ['vi' => 'Kỹ thuật', 'en' => 'Technical', 'zh' => '技术'],
        'cam-nang' => ['vi' => 'Cẩm nang cải tạo', 'en' => 'Renovation tips', 'zh' => '翻新指南'],
    ],

    'document_types' => ['catalog' => 'Catalogue', 'msds' => 'MSDS', 'tds' => 'TDS / Thông số kỹ thuật', 'cert' => 'Chứng chỉ', 'pricelist' => 'Bảng giá đại lý'],
];
