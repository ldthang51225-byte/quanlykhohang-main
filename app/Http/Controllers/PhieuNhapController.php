<?php

namespace App\Http\Controllers;

use App\Models\PhieuNhap;
use Illuminate\Http\Request;

class PhieuNhapController extends Controller
{
    public function index()
    {
        $phieuNhaps = PhieuNhap::orderByDesc('ngay_nhap')->get();
        return view('phieu_nhaps.index', compact('phieuNhaps'));
    }

    public function create()
    {
        return view('phieu_nhaps.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ma_phieu' => 'required|unique:phieu_nhaps,ma_phieu',
            'ngay_nhap' => 'required|date',
            'ten_nha_cung_cap' => 'required|string',
            'ten_nhan_vien' => 'required|string',
            'ghi_chu' => 'nullable|string',
        ]);

        PhieuNhap::create($data);

        return redirect()->route('phieu-nhaps.index')->with('success', 'Tạo phiếu nhập thành công!');
    }

    public function edit($id)
    {
        $phieuNhap = PhieuNhap::findOrFail($id);
        return view('phieu_nhaps.edit', compact('phieuNhap'));
    }

    public function update(Request $request, $id)
    {
        $phieuNhap = PhieuNhap::findOrFail($id);

        $data = $request->validate([
            'ma_phieu' => 'required|unique:phieu_nhaps,ma_phieu,' . $id,
            'ngay_nhap' => 'required|date',
            'ten_nha_cung_cap' => 'required|string',
            'ten_nhan_vien' => 'required|string',
            'ghi_chu' => 'nullable|string',
        ]);

        $phieuNhap->update($data);

        return redirect()->route('phieu-nhaps.index')->with('success', 'Cập nhật phiếu nhập thành công!');
    }

    public function destroy($id)
    {
        $phieuNhap = PhieuNhap::findOrFail($id);
        $phieuNhap->delete();

        return redirect()->route('phieu-nhaps.index')->with('success', 'Xóa phiếu nhập thành công!');
    }
}
