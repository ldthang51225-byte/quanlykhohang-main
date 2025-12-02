<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('phieu_nhaps', function (Blueprint $table) {
        $table->string('ten_nha_cung_cap')->after('ngay_nhap');
        $table->string('ten_nhan_vien')->after('ten_nha_cung_cap');
    });
}

public function down(): void
{
    Schema::table('phieu_nhaps', function (Blueprint $table) {
        $table->dropColumn(['ten_nha_cung_cap', 'ten_nhan_vien']);
    });
}

};
