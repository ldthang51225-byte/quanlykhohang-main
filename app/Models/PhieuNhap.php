<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhieuNhap extends Model
{
    use HasFactory;

    protected $fillable = [
        'ma_phieu',
        'ngay_nhap',
        'ten_nha_cung_cap',
        'ten_nhan_vien',
        'ghi_chu'
    ];
}
