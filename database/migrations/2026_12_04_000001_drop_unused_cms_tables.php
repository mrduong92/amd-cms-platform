<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Gỡ các bảng của module không dùng ở website Mixiang (Dịch vụ, Đối tác, Bài đăng MXH, Liên hệ cũ, Đăng ký nhận tin). */
    public function up(): void
    {
        foreach (['services', 'partners', 'social_posts', 'contact_inquiries', 'newsletter_subscribers'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    public function down(): void
    {
        // Không khôi phục: các module này đã bị loại bỏ.
    }
};
