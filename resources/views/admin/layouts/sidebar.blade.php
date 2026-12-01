<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!-- Sidebar Brand -->
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-text fw-bold" style="color: #4DA3E0;">MIXIANG CMS</span>
        </a>
    </div>

    <!-- Sidebar Menu -->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">YÊU CẦU KHÁCH</li>
                <li class="nav-item">
                    <a href="{{ route('admin.quote-requests.index') }}" class="nav-link {{ request()->routeIs('admin.quote-requests.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-telephone-inbound"></i>
                        <p>Yêu cầu báo giá
                            @if((\App\Models\QuoteRequest::where('status', 'new')->count()) > 0)<span class="badge text-bg-danger float-end">{{ \App\Models\QuoteRequest::where('status', 'new')->count() }}</span>@endif</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.zalo-logs') }}" class="nav-link {{ request()->routeIs('admin.zalo-logs') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bell"></i>
                        <p>Nhật ký Zalo</p>
                    </a>
                </li>

                <li class="nav-header">NỘI DUNG WEBSITE</li>
                <li class="nav-item">
                    <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box"></i>
                        <p>Sản phẩm</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-folder"></i>
                        <p>Danh mục (nhóm sản phẩm, chuyên mục)</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.tags.index') }}" class="nav-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Tags &amp; tình huống tư vấn</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.sliders.index') }}" class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-images"></i>
                        <p>Banner trang chủ (Sliders)</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.content') }}" class="nav-link {{ request()->routeIs('admin.content') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-pencil-square"></i>
                        <p>Nội dung trang chủ</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.posts.index') }}" class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-newspaper"></i>
                        <p>Bài viết / Blog</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.documents.index') }}" class="nav-link {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-pdf"></i>
                        <p>Tài liệu (catalog, MSDS…)</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.videos.index') }}" class="nav-link {{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-play-circle"></i>
                        <p>Video thi công</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-star"></i>
                        <p>Đánh giá khách hàng</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.faqs.index') }}" class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-question-circle"></i>
                        <p>Hỏi đáp (FAQ)</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.pages.index') }}" class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-text"></i>
                        <p>Trang tĩnh</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.media.index') }}" class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-image"></i>
                        <p>Media</p>
                    </a>
                </li>

                <li class="nav-header">HỆ THỐNG</li>
                @if(auth()->user()->isSuperAdmin())
                <li class="nav-item">
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-person-circle"></i>
                        <p>Người dùng &amp; Zalo</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-sliders"></i>
                        <p>Cài đặt</p>
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a href="{{ route('admin.guide') }}" class="nav-link {{ request()->routeIs('admin.guide') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-book"></i>
                        <p>Hướng dẫn sử dụng</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
