<?php

use App\Http\Controllers\PhieuNhapController;

Route::get('/phieu-nhaps', [PhieuNhapController::class, 'index'])->name('phieu-nhaps.index');
Route::get('/phieu-nhaps/create', [PhieuNhapController::class, 'create'])->name('phieu-nhaps.create');
Route::post('/phieu-nhaps', [PhieuNhapController::class, 'store'])->name('phieu-nhaps.store');
Route::get('/phieu-nhaps/{phieuNhap}/edit', [PhieuNhapController::class, 'edit'])->name('phieu-nhaps.edit');
Route::put('/phieu-nhaps/{phieuNhap}', [PhieuNhapController::class, 'update'])->name('phieu-nhaps.update');
Route::delete('/phieu-nhaps/{phieuNhap}', [PhieuNhapController::class, 'destroy'])->name('phieu-nhaps.destroy');

Route::resource('phieu-nhaps', PhieuNhapController::class);
