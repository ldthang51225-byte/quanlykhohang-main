@extends('layouts.app')

@section('content')
<h2>Tạo phiếu nhập mới</h2>

<form action="{{ route('phieu-nhaps.store') }}" method="POST">
    @csrf
    <div>
        <label>Mã phiếu nhập</label>
        <input type="text" name="ma_phieu" value="{{ old('ma_phieu') }}">
    </div>

    <div>
        <label>Ngày nhập</label>
        <input type="date" name="ngay_nhap" value="{{ old('ngay_nhap') }}">
    </div>

    <div>
        <label>Nhà cung cấp</label>
        <input type="text" name="ten_nha_cung_cap" value="{{ old('ten_nha_cung_cap') }}">
    </div>

    <div>
        <label>Nhân viên nhập</label>
        <input type="text" name="ten_nhan_vien" value="{{ old('ten_nhan_vien') }}">
    </div>

    <div>
        <label>Ghi chú</label>
        <textarea name="ghi_chu">{{ old('ghi_chu') }}</textarea>
    </div>

    <h3>Danh sách hàng hóa</h3>
    <table id="table-hang-hoa">
        <thead>
            <tr>
                <th>STT</th>
                <th>Mã hàng</th>
                <th>Tên hàng</th>
                <th>ĐVT</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <button type="button" id="add-row">+ Thêm hàng</button>

    <div>
        <strong>Tổng tiền: </strong><span id="tong-tien">0</span>
    </div>

    <button type="submit">Lưu phiếu</button>
</form>

<script>
let stt = 0;
document.getElementById('add-row').addEventListener('click', function() {
    stt++;
    const tbody = document.querySelector('#table-hang-hoa tbody');
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${stt}</td>
        <td><input type="text" name="ma_hang[]"></td>
        <td><input type="text" name="ten_hang[]"></td>
        <td><input type="text" name="dvt[]"></td>
        <td><input type="number" name="so_luong[]" value="0" class="qty"></td>
        <td><input type="number" name="don_gia[]" value="0" class="price"></td>
        <td class="thanh-tien">0</td>
        <td><button type="button" class="delete-row">Xóa</button></td>
    `;
    tbody.appendChild(row);

    row.querySelector('.delete-row').addEventListener('click', () => {
        row.remove();
        tinhTongTien();
    });

    row.querySelectorAll('.qty, .price').forEach(input => {
        input.addEventListener('input', tinhTongTien);
    });
});

function tinhTongTien() {
    let total = 0;
    document.querySelectorAll('#table-hang-hoa tbody tr').forEach(row => {
        const qty = parseFloat(row.querySelector('.qty').value) || 0;
        const price = parseFloat(row.querySelector('.price').value) || 0;
        const thanhTien = qty * price;
        row.querySelector('.thanh-tien').innerText = thanhTien;
        total += thanhTien;
    });
    document.getElementById('tong-tien').innerText = total;
}
</script>
@endsection
