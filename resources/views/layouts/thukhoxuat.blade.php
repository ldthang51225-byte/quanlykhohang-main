<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Thủ Kho Xuất - Quản lý kho')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="row min-vh-100">

            <!-- Sidebar -->
            <aside class="col-12 col-md-3 col-lg-2 bg-dark text-white p-3">

                <div class="d-flex align-items-center mb-4">
                    <span class="fs-5 fw-bold">Thủ kho xuất</span>
                </div>

                @php
                    $routeName = Route::currentRouteName();
                @endphp

                <nav class="nav nav-pills flex-column gap-1">
                    <a href="{{ route('thukhoxuat.dashboard') }}"
                        class="nav-link {{ str_starts_with($routeName, 'thukhoxuat.dashboard') ? 'active text-white' : 'text-white-50' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('phieu-xuats.create') }}"
                        class="nav-link {{ $routeName === 'phieu-xuats.create' ? 'active text-white' : 'text-white-50' }}">
                        Lập phiếu xuất
                    </a>

                    <a href="{{ route('phieu-xuats.index') }}"
                        class="nav-link {{ str_starts_with($routeName, 'phieu-xuats.index') ? 'active text-white' : 'text-white-50' }}">
                        Danh sách phiếu xuất
                    </a>

                    <a href="{{ route('phieu-xuats.search') }}"
                        class="nav-link {{ $routeName === 'phieu-xuats.search' ? 'active text-white' : 'text-white-50' }}">
                        Tra cứu phiếu
                    </a>

                    <a href="{{ route('bao-cao.phieu-xuat') }}"
                        class="nav-link {{ $routeName === 'bao-cao.phieu-xuat' ? 'active text-white' : 'text-white-50' }}">
                        Báo cáo xuất hàng
                    </a>
                </nav>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="btn btn-outline-light btn-sm w-100" type="submit">Đăng xuất</button>
                </form>
            </aside>

            <!-- Main content -->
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
    @stack('scripts')
</body>

</html>