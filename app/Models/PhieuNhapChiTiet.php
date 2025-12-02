<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhieuNhapChiTiet extends Model
{
    protected $fillable = [
        'phieu_nhap_id', 'ma_hang', 'ten_hang', 'dvt', 'so_luong', 'don_gia', 'thanh_tien'
    ];

    public function phieuNhap()
    {
        return $this->belongsTo(PhieuNhap::class);
    }
}
