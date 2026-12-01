@php
    $newQuotes = \App\Models\QuoteRequest::where('status', 'new')->count();
    $isSuper = auth()->user()->isSuperAdmin();

    // [nhóm => [icon, [ [nhãn, route, mẫu route active, (tuỳ chọn) badge], ... ]]]
    $groups = [
        'Khách hàng' => ['bi-people', [
            ['Yêu cầu báo giá', 'admin.quote-requests.index', 'admin.quote-requests.*', 'bi-telephone-inbound', $newQuotes],
            ['Nhật ký Zalo', 'admin.zalo-logs', 'admin.zalo-logs', 'bi-bell'],
        ]],
        'Sản phẩm' => ['bi-box-seam', [
            ['Danh sách sản phẩm', 'admin.products.index', 'admin.products.*', 'bi-box'],
            ['Tags & tình huống', 'admin.tags.index', 'admin.tags.*', 'bi-tags'],
            ['Tài liệu & MSDS', 'admin.documents.index', 'admin.documents.*', 'bi-file-earmark-pdf'],
            ['Chứng chỉ', 'admin.certificates.index', 'admin.certificates.*', 'bi-patch-check'],
        ]],
        'Trang chủ & menu' => ['bi-house-door', [
            ['Banner trang chủ', 'admin.sliders.index', 'admin.sliders.*', 'bi-images'],
            ['Nội dung chữ', 'admin.content', 'admin.content*', 'bi-pencil-square'],
            ['Menu header / footer', 'admin.menus.index', 'admin.menus.*', 'bi-list-nested'],
            ['Video thi công', 'admin.videos.index', 'admin.videos.*', 'bi-play-circle'],
            ['Đánh giá khách hàng', 'admin.reviews.index', 'admin.reviews.*', 'bi-star'],
            ['Hỏi đáp (FAQ)', 'admin.faqs.index', 'admin.faqs.*', 'bi-question-circle'],
        ]],
        'Bài viết & trang' => ['bi-journal-text', [
            ['Bài viết / Blog', 'admin.posts.index', 'admin.posts.*', 'bi-newspaper'],
            ['Trang tĩnh', 'admin.pages.index', 'admin.pages.*', 'bi-file-earmark-text'],
            ['Thư viện ảnh', 'admin.media.index', 'admin.media.*', 'bi-image'],
        ]],
        'Hệ thống' => ['bi-gear', array_values(array_filter([
            $isSuper ? ['Người dùng & Zalo', 'admin.users.index', 'admin.users.*', 'bi-person-circle'] : null,
            $isSuper ? ['Cài đặt chung', 'admin.settings.index', 'admin.settings.*', 'bi-sliders'] : null,
            ['Hướng dẫn sử dụng', 'admin.guide', 'admin.guide', 'bi-book'],
        ]))],
    ];
@endphp
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-text fw-bold" style="color: #4DA3E0;">MIXIANG CMS</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="true">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                @php
                    // Thứ tự menu: nội dung chính (sản phẩm, danh mục, bài viết & trang) đứng cạnh nhau
                    $order = ['Khách hàng', '#Nội dung chính', 'Sản phẩm', '@categories', 'Bài viết & trang', '#Giao diện', 'Trang chủ & menu', '#Quản trị', 'Hệ thống'];
                @endphp
                @foreach ($order as $key)
                @if ($key[0] === '#')
                    <li class="nav-header">{{ __(substr($key, 1)) }}</li>
                    @continue
                @endif
                @if ($key === '@categories')
                    {{-- Danh mục dùng chung: nhóm sản phẩm và chuyên mục bài viết --}}
                    <li class="nav-item">
                        <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-folder"></i>
                            <p>Danh mục</p>
                        </a>
                    </li>
                    @continue
                @endif
                @php $title = $key; [$icon, $items] = $groups[$key]; @endphp
                    @php
                        $open = collect($items)->contains(fn ($i) => request()->routeIs($i[2]));
                        $groupBadge = collect($items)->sum(fn ($i) => $i[4] ?? 0);
                    @endphp
                    <li class="nav-item {{ $open ? 'menu-open' : '' }}">
                        <a href="#" class="nav-link {{ $open ? 'active' : '' }}">
                            <i class="nav-icon bi {{ $icon }}"></i>
                            <p>{{ $title }}
                                @if ($groupBadge > 0)<span class="badge text-bg-danger ms-1">{{ $groupBadge }}</span>@endif
                                <i class="nav-arrow bi bi-chevron-right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @foreach ($items as $it)
                                <li class="nav-item">
                                    <a href="{{ route($it[1]) }}" class="nav-link {{ request()->routeIs($it[2]) ? 'active' : '' }}">
                                        <i class="nav-icon bi {{ $it[3] }}"></i>
                                        <p>{{ $it[0] }}
                                            @if (($it[4] ?? 0) > 0)<span class="badge text-bg-danger float-end">{{ $it[4] }}</span>@endif
                                        </p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
