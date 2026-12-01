<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Thêm kiểu ô "select" (danh sách chọn) và "code" (đoạn mã) cho màn Cài đặt. */
    public function up(): void
    {
        DB::statement("ALTER TABLE settings MODIFY `type` ENUM('text','textarea','image','boolean','number','email','url','select','code') NOT NULL DEFAULT 'text'");
    }

    public function down(): void
    {
        DB::statement("UPDATE settings SET `type` = 'text' WHERE `type` IN ('select','code')");
        DB::statement("ALTER TABLE settings MODIFY `type` ENUM('text','textarea','image','boolean','number','email','url') NOT NULL DEFAULT 'text'");
    }
};
