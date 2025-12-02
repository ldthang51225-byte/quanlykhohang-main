<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản lý kho hàng')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row min-vh-100">
        <aside class="col-12 col-md-3 col-lg-2 bg-dark text-white p-3">
            <div class="d-flex align-items-center mb-4">
                <span class="fs-5 fw-bold">Kế toán</span>
            </div>
            @php
                $routeName = Route::currentRouteName();
            @endphp
            <nav class="nav nav-pills flex-column gap-1">
                <a href="{{ route('ketoan.dashboard') }}"
                   class="nav-link {{ str_starts_with($routeName, 'ketoan.') ? 'active text-white' : 'text-white-50' }}">
                    Dashboard
                </a>
                <a href="{{ route('bao-cao.kinh-doanh') }}"
                   class="nav-link {{ $routeName === 'bao-cao.kinh-doanh' ? 'active text-white' : 'text-white-50' }}">
                    Báo cáo kinh doanh
                </a>
                <a href="{{ route('bao-cao.cong-no-thu') }}"
                   class="nav-link {{ $routeName === 'bao-cao.cong-no-thu' ? 'active text-white' : 'text-white-50' }}">
                    Báo cáo công nợ thu
                </a>
                <a href="{{ route('bao-cao.cong-no-tra') }}"
                   class="nav-link {{ $routeName === 'bao-cao.cong-no-tra' ? 'active text-white' : 'text-white-50' }}">
                    Báo cáo công nợ trả
                </a>
                <a href="{{ route('phieu-nhaps.index') }}"
                   class="nav-link {{ str_starts_with($routeName, 'phieu-nhaps.') ? 'active text-white' : 'text-white-50' }}">
                    Phiếu nhập
                </a>
                <a href="{{ route('phieu-xuats.index') }}"
                   class="nav-link {{ str_starts_with($routeName, 'phieu-xuats.') ? 'active text-white' : 'text-white-50' }}">
                    Phiếu xuất
                </a>
                <a href="{{ route('phieu-thus.index') }}"
                   class="nav-link {{ str_starts_with($routeName, 'phieu-thus.') ? 'active text-white' : 'text-white-50' }}">
                    Phiếu thu
                </a>
                <a href="{{ route('phieu-chis.index') }}"
                   class="nav-link {{ str_starts_with($routeName, 'phieu-chis.') ? 'active text-white' : 'text-white-50' }}">
                    Phiếu chi
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100" type="submit">Đăng xuất</button>
            </form>
        </aside>

        <main class="col-12 col-md-9 col-lg-10 py-4 px-4">
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        document.querySelectorAll('form[data-modal-form]').forEach(form => {
            form.addEventListener('submit', () => {
                form.querySelector('input[name=\"_token\"]').value = csrfToken;
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>