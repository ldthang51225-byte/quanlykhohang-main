<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NhaCungCap extends Model
{
    protected $fillable = ['ten_ncc'];

    public function phieuNhaps()
    {
        return $this->hasMany(PhieuNhap::class);
    }
}
