<?php

namespace Database\Seeders;

/**
 * Chỉ nạp/cập nhật nội dung mẫu (đánh giá, hỏi đáp, bài viết) vào CSDL đang chạy, không đụng dữ liệu khác:
 *   php artisan db:seed --class=MixiangSampleContentSeeder
 */
class MixiangSampleContentSeeder extends MixiangSeeder
{
    public function run(): void
    {
        $this->load();
        $this->samples();
    }
}
