<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Nội dung gốc (tiếng Việt) nằm ở các cột có sẵn; bản EN/中文 lưu trong `translations` = {"en": {"name": ...}, "zh": {...}}
        foreach (['products', 'categories', 'posts', 'sliders', 'pages', 'tags'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->json('translations')->nullable());
        }

        Schema::table('categories', fn (Blueprint $t) => $t->string('image')->nullable());

        Schema::table('products', function (Blueprint $t) {
            $t->string('sizes', 500)->nullable()->after('sku');      // quy cách, cách nhau dấu ";"
            $t->string('thumb')->nullable()->after('image');          // ảnh tách nền (PNG) cho bánh xe Sản phẩm nổi bật
            $t->text('guide')->nullable()->after('description');      // hướng dẫn thi công
        });

        // Tag dùng thêm cho "Bạn đang gặp vấn đề gì?" (tình huống tư vấn)
        Schema::table('tags', function (Blueprint $t) {
            $t->boolean('is_problem')->default(false);
            $t->string('icon', 60)->nullable();
            $t->string('hint')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
        });

        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('staff');                 // admin | staff
            $t->string('zalo_id')->nullable();
            $t->boolean('notify_zalo')->default(false);
            $t->string('zalo_bind_code', 32)->nullable();
            $t->timestamp('zalo_bind_expires_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'zalo_id', 'notify_zalo', 'zalo_bind_code', 'zalo_bind_expires_at']));
        Schema::table('tags', fn (Blueprint $t) => $t->dropColumn(['is_problem', 'icon', 'hint', 'sort', 'is_active']));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn(['sizes', 'thumb', 'guide']));
        Schema::table('categories', fn (Blueprint $t) => $t->dropColumn('image'));
        foreach (['products', 'categories', 'posts', 'sliders', 'pages', 'tags'] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn('translations'));
        }
    }
};
