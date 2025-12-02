<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhanVien extends Model
{
    protected $fillable = ['ten_nv'];

    public function phieuNhaps()
    {
        return $this->hasMany(PhieuNhap::class);
    }
}
