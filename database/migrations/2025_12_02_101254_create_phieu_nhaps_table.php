<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phieu_nhaps', function (Blueprint $table) {
            $table->id();
            $table->string('ma_phieu')->unique();
            $table->date('ngay_nhap');
            $table->string('ten_nha_cung_cap'); // input text thay cho foreign key
            $table->string('ten_nhan_vien');    // input text thay cho foreign key
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phieu_nhaps');
    }
};
