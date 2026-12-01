<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Yêu cầu báo giá / đăng ký đại lý từ website
        Schema::create('quote_requests', function (Blueprint $t) {
            $t->id();
            $t->string('source', 20)->default('quote');          // quote | agent
            $t->string('phone', 30);
            $t->string('name')->nullable();
            $t->string('email')->nullable();
            $t->text('note')->nullable();
            $t->string('lang', 5)->default('vi');
            $t->string('status', 20)->default('new');            // new | contacted | quoted | won | lost
            $t->text('staff_note')->nullable();
            $t->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $t->json('extra')->nullable();                       // cửa hàng, tỉnh, loại khách…
            $t->timestamps();
        });

        Schema::create('quote_request_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('quote_request_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('product_name');
            $t->string('spec')->nullable();
            $t->unsignedInteger('quantity')->default(1);
        });

        Schema::create('zalo_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('quote_request_id')->nullable()->constrained()->nullOnDelete();
            $t->string('recipient');
            $t->text('message');
            $t->string('status', 20)->default('dry-run');        // dry-run | sent | failed
            $t->text('response')->nullable();
            $t->timestamps();
        });

        // Tài liệu: catalogue, MSDS, TDS, chứng chỉ, bảng giá đại lý. Cột đa ngôn ngữ lưu {"vi","en","zh"}.
        Schema::create('documents', function (Blueprint $t) {
            $t->id();
            $t->json('title');
            $t->string('type', 20)->default('catalog');
            $t->string('file');
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('videos', function (Blueprint $t) {
            $t->id();
            $t->json('title');
            $t->json('description')->nullable();
            $t->string('duration', 20)->nullable();
            $t->string('image')->nullable();
            $t->string('url')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->string('author');
            $t->json('role')->nullable();
            $t->json('content');
            $t->unsignedTinyInteger('rating')->default(5);
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['reviews', 'videos', 'documents', 'zalo_logs', 'quote_request_items', 'quote_requests'] as $tb) {
            Schema::dropIfExists($tb);
        }
    }
};
