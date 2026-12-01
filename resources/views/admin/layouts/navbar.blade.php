<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <!-- Start navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="{{ url('/') }}" class="nav-link" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-1"></i>
                    Xem trang web
                </a>
            </li>
        </ul>

        <!-- End navbar links -->
        <ul class="navbar-nav ms-auto">
            <!-- Ngôn ngữ nội dung đang soạn -->
            <li class="nav-item d-flex align-items-center me-2">
                <div class="btn-group btn-group-sm" role="group" aria-label="Ngôn ngữ nội dung" title="Ngôn ngữ nội dung đang soạn / hiển thị trong trang quản trị">
                    <span class="input-group-text py-0"><i class="bi bi-translate"></i></span>
                    @foreach (['vi' => 'VI', 'en' => 'EN', 'zh' => '中文'] as $code => $lb)
                        <button type="button" data-mx-set="{{ $code }}" class="btn {{ ($adminLang ?? 'vi') === $code ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $lb }}</button>
                    @endforeach
                </div>
            </li>
            <!-- Cache Clear Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link" data-bs-toggle="dropdown" href="#" title="Xóa Cache">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <span class="dropdown-header">Quản lý Cache</span>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('admin.cache.clear-homepage') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-house me-2"></i> Xóa cache trang chủ
                        </button>
                    </form>
                    <form action="{{ route('admin.cache.clear-all') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="bi bi-trash me-2"></i> Xóa tất cả cache
                        </button>
                    </form>
                </div>
            </li>

            <!-- Notifications Dropdown -->
            @php
                $newInquiries = \App\Models\QuoteRequest::where('status', 'new')->count();
            @endphp
            <li class="nav-item dropdown">
                <a class="nav-link" data-bs-toggle="dropdown" href="#">
                    <i class="bi bi-bell"></i>
                    @if($newInquiries > 0)
                        <span class="navbar-badge badge bg-danger">{{ $newInquiries }}</span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <span class="dropdown-header">{{ __(':n yêu cầu báo giá mới', ['n' => $newInquiries]) }}</span>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('admin.quote-requests.index') }}" class="dropdown-item">
                        <i class="bi bi-envelope me-2"></i> Xem tất cả yêu cầu
                    </a>
                </div>
            </li>

            <!-- User Account Dropdown -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="user-image rounded-circle shadow" alt="{{ auth()->user()->name }}">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1261A6&color=fff" class="user-image rounded-circle shadow" alt="{{ auth()->user()->name }}">
                    @endif
                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-primary">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="rounded-circle shadow" alt="{{ auth()->user()->name }}">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1261A6&color=fff&size=100" class="rounded-circle shadow" alt="{{ auth()->user()->name }}">
                        @endif
                        <p>
                            {{ auth()->user()->name }}
                            <small>{{ auth()->user()->email }}</small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="{{ route('admin.users.edit', auth()->user()) }}" class="btn btn-default btn-flat">
                            <i class="bi bi-person me-1"></i> Hồ sơ
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-default btn-flat float-end">
                                <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
