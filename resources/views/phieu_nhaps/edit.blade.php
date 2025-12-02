@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Sửa Phiếu Nhập</h2>

    <form action="{{ route('phieu-nhaps.update', $phieuNhap->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Mã phiếu -->
        <div class="mb-3">
            <label for="ma_phieu" class="form-label">Mã phiếu</label>
            <input type="text" class="form-control" id="ma_phieu" name="ma_phieu" 
                   value="{{ old('ma_phieu', $phieuNhap->ma_phieu) }}" required>
        </div>

        <!-- Ngày nhập -->
        <div class="mb-3">
            <label for="ngay_nhap" class="form-label">Ngày nhập</label>
            <input type="date" class="form-control" id="ngay_nhap" name="ngay_nhap" 
                   value="{{ old('ngay_nhap', \Carbon\Carbon::parse($phieuNhap->ngay_nhap)->format('Y-m-d')) }}" required>
        </div>

        <!-- Tên nhà cung cấp -->
        <div class="mb-3">
            <label for="ten_nha_cung_cap" class="form-label">Tên nhà cung cấp</label>
            <input type="text" class="form-control" id="ten_nha_cung_cap" name="ten_nha_cung_cap" 
                   value="{{ old('ten_nha_cung_cap', $phieuNhap->ten_nha_cung_cap) }}" required>
        </div>

        <!-- Tên nhân viên -->
        <div class="mb-3">
            <label for="ten_nhan_vien" class="form-label">Tên nhân viên</label>
            <input type="text" class="form-control" id="ten_nhan_vien" name="ten_nhan_vien" 
                   value="{{ old('ten_nhan_vien', $phieuNhap->ten_nhan_vien) }}" required>
        </div>

        <!-- Ghi chú -->
        <div class="mb-3">
            <label for="ghi_chu" class="form-label">Ghi chú</label>
            <textarea class="form-control" id="ghi_chu" name="ghi_chu">{{ old('ghi_chu', $phieuNhap->ghi_chu) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="{{ route('phieu-nhaps.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
