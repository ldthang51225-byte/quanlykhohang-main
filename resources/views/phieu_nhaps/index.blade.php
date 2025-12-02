@extends('layouts.app')

@section('content')
<h2>Danh sách phiếu nhập</h2>

<a href="{{ route('phieu-nhaps.create') }}">Tạo phiếu mới</a>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>STT</th>
            <th>Mã phiếu</th>
            <th>Ngày nhập</th>
            <th>Nhà cung cấp</th>
            <th>Nhân viên nhập</th>
            <th>Ghi chú</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($phieuNhaps as $index => $pn)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $pn->ma_phieu }}</td>
            <td>{{ $pn->ngay_nhap }}</td>
            <td>{{ $pn->ten_nha_cung_cap }}</td>
            <td>{{ $pn->ten_nhan_vien }}</td>
            <td>{{ $pn->ghi_chu }}</td>
            <td>
                <a href="{{ route('phieu-nhaps.edit', $pn->id) }}">Sửa</a>
                <form action="{{ route('phieu-nhaps.destroy', $pn->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
