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
        Schema::create('recruitments', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Tiêu đề tuyển dụng
            $table->string('position'); // Vị trí tuyển dụng
            $table->string('location'); // Địa điểm làm việc
            $table->string('salary_range')->nullable(); // Mức lương
            $table->string('employment_type')->default('full-time'); // full-time, part-time, contract
            $table->integer('quantity')->default(1); // Số lượng tuyển
            $table->text('description'); // Mô tả công việc
            $table->text('requirements'); // Yêu cầu
            $table->text('benefits')->nullable(); // Quyền lợi
            $table->date('deadline'); // Hạn nộp hồ sơ
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recruitments');
    }
};
