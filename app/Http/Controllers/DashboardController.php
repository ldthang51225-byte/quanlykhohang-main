<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Controller quản lý trang Dashboard
 * 
 * Đây là controller để hiển thị trang chính (dashboard) của ứng dụng.
 */
class DashboardController extends Controller
{
    /**
     * Hiển thị trang dashboard
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Trả về view resources/views/dashboard.blade.php
        return view('dashboard', [
            'title' => 'Dashboard', // Bạn có thể dùng biến này trong view
        ]);
    }
}
