<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Mã bài gốc (vd. id bài Facebook) để nhập lại không bị trùng. */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $t) {
            $t->string('external_id', 80)->nullable()->unique()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $t) {
            $t->dropUnique(['external_id']);
            $t->dropColumn('external_id');
        });
    }
};
