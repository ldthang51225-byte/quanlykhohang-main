<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('phieu_nhaps', function (Blueprint $table) {
        $table->text('ghi_chu')->nullable()->after('ten_nhan_vien');
    });
}

public function down(): void
{
    Schema::table('phieu_nhaps', function (Blueprint $table) {
        $table->dropColumn('ghi_chu');
    });
}

};
