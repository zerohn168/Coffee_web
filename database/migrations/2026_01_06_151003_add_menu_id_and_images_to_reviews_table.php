<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->foreignId('menu_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->json('images')->nullable()->after('content'); // Lưu nhiều ảnh dạng JSON
            $table->text('admin_reply')->nullable()->after('is_approved'); // Phản hồi của admin
            $table->timestamp('admin_replied_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['menu_id']);
            $table->dropColumn(['menu_id', 'images', 'admin_reply', 'admin_replied_at']);
        });
    }
};
