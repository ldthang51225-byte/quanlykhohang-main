<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('phieu_nhaps', function (Blueprint $table) {
        $table->date('ngay_nhap'); // không để after('ma_phieu')
    });
}


public function down(): void
{
    Schema::table('phieu_nhaps', function (Blueprint $table) {
        $table->dropColumn('ngay_nhap');
    });
}

};
