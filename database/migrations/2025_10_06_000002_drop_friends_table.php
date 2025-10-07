<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Chỉ drop nếu tồn tại để tránh lỗi khi môi trường chưa có bảng
        if (Schema::hasTable('friends')) {
            Schema::drop('friends');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Không khôi phục bảng friends vì hệ thống chuyển sang cơ chế follow
    }
};


