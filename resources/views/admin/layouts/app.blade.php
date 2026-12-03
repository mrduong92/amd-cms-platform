<!DOCTYPE html>
<html lang="vi" data-mx-lang="{{ $adminLang ?? 'vi' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __(trim($__env->yieldContent('title')) ?: 'Dashboard') }} - {{ setting('site_name', 'Mixiang') }} CMS</title>
    @include('partials.favicons')

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AdminLTE 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta1/dist/css/adminlte.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Custom Admin Styles -->
    <style>
        :root {
            --admin-primary: #F97316;
            --admin-secondary: #0F172A;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
        .sidebar-light-primary .nav-sidebar > .nav-item > .nav-link.active {
            background-color: var(--admin-primary);
            color: #fff;
        }
        .btn-primary {
            background-color: var(--admin-primary);
            border-color: var(--admin-primary);
        }
        .btn-primary:hover {
            background-color: #ea580c;
            border-color: #ea580c;
        }
        .text-primary {
            color: var(--admin-primary) !important;
        }
        .bg-primary {
            background-color: var(--admin-primary) !important;
        }
        .card {
            box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
            border: 0;
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,.125);
        }
        .table th {
            font-weight: 600;
            font-size: 0.875rem;
        }
        .badge {
            font-weight: 500;
        }
        .form-label {
            font-weight: 500;
        }
    </style>

    @stack('styles')
    <style>

        /* Cột phải của form: thẻ Lưu / Hủy dính khi cuộn */
        .mx-side-sticky { position: sticky; top: 4.5rem; z-index: 2; }
        .mx-side-sticky > .card { margin-bottom: 1rem; }

        /* Ngôn ngữ nội dung đang soạn: chỉ hiện ô của ngôn ngữ được chọn ở công tắc trên thanh đầu trang */
        html[data-mx-lang="vi"] [data-mx-l="en"], html[data-mx-lang="vi"] [data-mx-l="zh"],
        html[data-mx-lang="en"] [data-mx-l="vi"], html[data-mx-lang="en"] [data-mx-l="zh"],
        html[data-mx-lang="zh"] [data-mx-l="vi"], html[data-mx-lang="zh"] [data-mx-l="en"] { display: none !important; }
        .mx-lang-badge { font-size: .65rem; vertical-align: middle; }
        /* Khoảng cách giữa các thẻ trong nội dung */
        .app-content .card { margin-bottom: 1rem; }
        /* Cột phải của form (hộp Xuất bản + thiết lập): dính theo khi cuộn, tự cuộn riêng nếu quá cao */
        .app-main { overflow: visible !important; }   /* AdminLTE đặt overflow:auto khiến position:sticky không hoạt động */
        .mx-side { position: sticky; top: 4.5rem; align-self: flex-start; max-height: calc(100vh - 5.5rem); overflow-y: auto; scrollbar-width: thin; }
        /* Thanh Lưu / Hủy khi TẠO MỚI: dính đáy màn hình, cùng bề rộng và căn trái với nội dung form */
        /* Màn có menu trái + các khối (Nội dung trang chủ, Cài đặt) */
        .mx-sec { scroll-margin-top: 5rem; }
        .mx-sec > .card-header { background: #e8f0f8; border-bottom: 1px solid #c9d8e8; }
        .mx-sec > .card-header .card-title { color: #0f3a64; font-weight: 600; }
        .mx-secnav a { font-size: .9rem; }
        .mx-secnav a.active { background: #0F4C81; border-color: #0F4C81; color: #fff; }
        .mx-form-bar { position: sticky; bottom: 0; z-index: 5; display: flex; gap: .5rem; align-items: center; padding: .75rem 0; margin-top: .5rem; background: var(--bs-body-tertiary-bg, #f8f9fa); border-top: 1px solid var(--bs-border-color, #dee2e6); }
        .mx-publish .card-footer { border-top: 1px solid var(--bs-border-color); }
        /* Sidebar: menu con thụt lề, chữ nhỏ hơn, nền tối hơn và có vạch dẫn để phân biệt với nhóm cha */
        .app-sidebar .sidebar-menu > .nav-item > .nav-link > p { font-weight: 600; }
        .app-sidebar .nav-treeview { background: rgba(0, 0, 0, .24); border-left: 2px solid rgba(77, 163, 224, .45); margin: 2px 8px 8px 1.25rem; border-radius: 0 8px 8px 0; padding: 4px 0; }
        .app-sidebar .nav-treeview > .nav-item > .nav-link { font-size: .85rem; padding: .4rem .75rem .4rem .9rem; color: rgba(255, 255, 255, .72); }
        .app-sidebar .nav-treeview > .nav-item > .nav-link .nav-icon { font-size: .8rem; width: 1.15rem; opacity: .8; }
        .app-sidebar .nav-treeview > .nav-item > .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .07); }
        .app-sidebar .nav-treeview > .nav-item > .nav-link.active { color: #fff; background: rgba(77, 163, 224, .28); box-shadow: inset 3px 0 0 #4DA3E0; }
    </style>
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <!-- Navbar -->
        @include('admin.layouts.navbar')

        <!-- Sidebar -->
        @include('admin.layouts.sidebar')

        <!-- Content Wrapper -->
        <main class="app-main">
            <!-- Content Header -->
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('title', 'Dashboard')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                @yield('breadcrumb')
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="app-content">
                <div class="container-fluid">
                    <!-- Thanh ngôn ngữ nội dung (hiện khi chọn English / 中文 và trang có ô đa ngôn ngữ) -->
                    <div id="mx-lang-bar" class="alert alert-info py-2 d-none align-items-center gap-2 flex-wrap" role="status">
                        <i class="bi bi-translate"></i>
                        <span>Đang soạn bản <b id="mx-lang-name"></b>. Ô để trống thì website dùng tiếng Việt.</span>
                        <button type="button" id="mx-auto-tr" class="btn btn-sm btn-outline-primary ms-auto"><i class="bi bi-magic me-1"></i> Dịch tự động từ tiếng Việt (chỉ điền ô trống)</button>
                        <span id="mx-tr-msg" class="small text-danger"></span>
                    </div>
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                    @stack('mx-formbar')
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">
                {{ setting('site_name', 'Mixiang') }} CMS
            </div>
            <strong>&copy; {{ date('Y') }} <a href="{{ url('/') }}">{{ setting('site_name', 'Mixiang') }}</a>.</strong> All rights reserved.
        </footer>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AdminLTE 4 JS -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta1/dist/js/adminlte.min.js"></script>

    <!-- TinyMCE -->
    <script src="https://cdn.tiny.cloud/1/{{ config('services.tinymce.key') ?: 'no-api-key' }}/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- SortableJS for drag-and-drop -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <!-- Common Scripts -->
    <script>
        // CSRF Token for AJAX
        window.csrfToken = '{{ csrf_token() }}';

        // Laravel Filemanager helper
        function openFileBrowser(inputId, type = 'image') {
            var route_prefix = '/filemanager';
            window.open(route_prefix + '?type=' + type, 'FileManager', 'width=900,height=600');
            window.SetUrl = function(items) {
                var file_path = items.map(function(item) {
                    return item.url;
                }).join(',');
                document.getElementById(inputId).value = file_path;
                // Trigger preview update if exists
                var previewId = inputId + '_preview';
                var preview = document.getElementById(previewId);
                if (preview && type === 'image') {
                    preview.src = file_path;
                    preview.style.display = 'block';
                }
            };
        }

        // Initialize TinyMCE for elements with class 'tinymce-editor'
        function initTinyMCE(selector = '.tinymce-editor') {
            tinymce.init({
                selector: selector,
                height: 400,
                plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
                toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
                file_picker_callback: function(callback, value, meta) {
                    var type = meta.filetype === 'image' ? 'image' : 'file';
                    var route_prefix = '/filemanager';
                    window.open(route_prefix + '?type=' + type, 'FileManager', 'width=900,height=600');
                    window.SetUrl = function(items) {
                        callback(items[0].url);
                    };
                },
                relative_urls: false,
                remove_script_host: false,
                content_style: 'body { font-family: Inter, sans-serif; font-size: 14px; }',
            });
        }


        // Menu trái của màn nhiều khối: bấm = cuộn mượt tới khối, tô sáng khối đang xem
        (function () {
            var links = document.querySelectorAll('.mx-secnav a'); if (!links.length) return;
            var lock = 0;
            function mark(id) { links.forEach(function (a) { a.classList.toggle('active', a.getAttribute('href') === '#' + id); }); }
            function spy() {
                if (Date.now() < lock) return;
                var secs = document.querySelectorAll('.mx-sec'), cur = secs[0] && secs[0].id;
                secs.forEach(function (s) { if (s.getBoundingClientRect().top < 140) cur = s.id; });
                if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4 && secs.length) cur = secs[secs.length - 1].id;
                if (cur) mark(cur);
            }
            links.forEach(function (a) {
                a.addEventListener('click', function (e) {
                    var t = document.getElementById(a.getAttribute('href').slice(1)); if (!t) return;
                    e.preventDefault();   // tránh trình duyệt cuộn nhầm các khung ẩn của AdminLTE
                    lock = Date.now() + 900; mark(t.id);
                    window.scrollTo({ top: Math.max(0, t.getBoundingClientRect().top + window.scrollY - 80), behavior: 'smooth' });
                    history.replaceState(null, '', '#' + t.id);
                });
            });
            window.addEventListener('scroll', spy, { passive: true }); window.addEventListener('load', spy); spy();
        })();

        // ===== Ngôn ngữ nội dung: một ô cho mỗi trường, đổi bằng công tắc VI / EN / 中文 ở thanh trên =====
        (function () {
            var NAMES = { vi: 'Tiếng Việt', en: 'English', zh: '中文' }, pairs = [];
            function cur() { return document.documentElement.dataset.mxLang || 'vi'; }
            function ctl(el) { return el && (el.matches('input,textarea,select') ? el : el.querySelector('input,textarea,select')); }
            function val(el) { if (!el) return ''; if (window.tinymce && el.id && tinymce.get(el.id)) return tinymce.get(el.id).getContent(); return el.value; }
            function setVal(el, v) { if (window.tinymce && el.id && tinymce.get(el.id)) tinymce.get(el.id).setContent(v); else el.value = v; }

            function merge() {
                document.querySelectorAll('[data-mx-translations]').forEach(function (box) {
                    var scope = box.closest('form') || document, last = {};
                    box.querySelectorAll('.mx-tr-block').forEach(function (b) {
                        var f = b.dataset.mxField, lang = b.dataset.mxL, tgt = b.querySelector('[data-lang]');
                        b.querySelector('label').insertAdjacentHTML('beforeend', ' <span class="badge text-bg-info mx-lang-badge">' + (lang === 'zh' ? '中文' : 'EN') + '</span>');
                        var base = scope.querySelector('[name="' + f + '"]'), baseBlock = base && base.closest('.mb-3');
                        if (baseBlock) {
                            baseBlock.dataset.mxL = 'vi';
                            (last[f] || baseBlock).after(b); last[f] = b;
                            var p = pairs.find(function (x) { return x.field === f && x.form === scope; });
                            if (!p) { p = { field: f, form: scope, vi: base, t: {}, html: tgt.dataset.type === 'editor' }; pairs.push(p); }
                            p.t[lang] = tgt;
                        } else if (f === 'specs') {   // sản phẩm: tiếng Việt nhập bằng bảng thông số, EN/中文 nhập theo dòng "Tên: giá trị"
                            var sc = document.getElementById('specs-container'), body = sc && sc.closest('.card-body');
                            if (body) {
                                if (!body.querySelector(':scope > [data-mx-specs-vi]')) {
                                    var wrap = document.createElement('div'); wrap.dataset.mxL = 'vi'; wrap.dataset.mxSpecsVi = '1';
                                    while (body.firstChild) wrap.appendChild(body.firstChild);
                                    body.appendChild(wrap);
                                }
                                body.appendChild(b);
                            }
                        }
                    });
                });
                document.querySelectorAll('[data-mx-group]').forEach(function (g) {
                    var vi = g.querySelector('[data-lang=vi]'), en = g.querySelector('[data-lang=en]'), zh = g.querySelector('[data-lang=zh]');
                    if (vi && en && zh) pairs.push({ field: 'tri', form: g, vi: vi, t: { en: en, zh: zh }, html: false });
                });
            }

            // Mục thêm động (vd. /admin/content): đăng ký các ô 3 ngôn ngữ mới vào nút dịch tự động
            window.mxRescan = function (root) {
                (root || document).querySelectorAll('[data-mx-group]').forEach(function (g) {
                    var vi = g.querySelector('[data-lang=vi]'), en = g.querySelector('[data-lang=en]'), zh = g.querySelector('[data-lang=zh]');
                    if (vi && en && zh && !pairs.some(function (p) { return p.vi === vi; })) pairs.push({ field: 'tri', form: g, vi: vi, t: { en: en, zh: zh }, html: false });
                });
                apply(cur());
            };

            function initEditors() {
                if (!window.tinymce) return;
                document.querySelectorAll('textarea.tr-editor').forEach(function (t) {
                    if (!tinymce.get(t.id) && t.offsetParent !== null) initTinyMCE('#' + t.id);
                });
            }

            function apply(l, fromUser) {
                document.documentElement.dataset.mxLang = l;
                document.cookie = 'mx_admin_lang=' + l + '; path=/; max-age=31536000; SameSite=Lax';
                document.querySelectorAll('[data-mx-set]').forEach(function (b) {
                    var on = b.dataset.mxSet === l; b.classList.toggle('btn-primary', on); b.classList.toggle('btn-outline-secondary', !on);
                });
                var bar = document.getElementById('mx-lang-bar');
                if (bar) { bar.classList.toggle('d-none', !(pairs.length && l !== 'vi')); bar.classList.toggle('d-flex', pairs.length && l !== 'vi'); document.getElementById('mx-lang-name').textContent = NAMES[l]; }
                setTimeout(initEditors, 0);
            }

            // Ảnh chụp dữ liệu các form sau khi trang tải xong, để biết có thay đổi chưa lưu hay không
            function snap() {
                if (window.tinymce) tinymce.triggerSave();
                var parts = [];
                document.querySelectorAll('.app-content form').forEach(function (f) {
                    if (f.method && f.method.toLowerCase() === 'get') return;
                    new FormData(f).forEach(function (v, k) { if (k !== '_token' && typeof v === 'string') parts.push(k + '=' + v); });
                });
                return parts.join('&');
            }
            var baseline = null;
            window.addEventListener('load', function () { setTimeout(function () { baseline = snap(); }, 1500); });

            // Đổi ngôn ngữ = tải lại trang để TOÀN BỘ nhãn, nút, gợi ý đổi theo (nhãn do server dịch sẵn). Có thay đổi chưa lưu thì hỏi trước.
            document.addEventListener('click', function (e) {
                var b = e.target.closest('[data-mx-set]'); if (!b) return;
                var l = b.dataset.mxSet; if (l === cur()) return;
                if (baseline !== null && snap() !== baseline && !confirm(@json(__('Bạn có thay đổi chưa lưu. Đổi ngôn ngữ sẽ tải lại trang và mất các thay đổi này. Tiếp tục?')))) return;
                document.cookie = 'mx_admin_lang=' + l + '; path=/; max-age=31536000; SameSite=Lax';
                location.reload();
            });

            // Nút Lưu ở thanh cuối form (tạo mới): gửi form chính (có kiểm tra dữ liệu bắt buộc)
            document.addEventListener('click', function (e) {
                var b = e.target.closest('[data-mx-submit]'); if (!b) return;
                var f = b.dataset.form ? document.getElementById(b.dataset.form) : Array.prototype.slice.call(document.querySelectorAll('.app-content form:not([method="get" i])')).sort(function (a, c) { return c.elements.length - a.elements.length; })[0];
                if (f) f.requestSubmit();
            });

            document.addEventListener('click', async function (e) {
                var b = e.target.closest('#mx-auto-tr'); if (!b) return;
                var l = cur(), msg = document.getElementById('mx-tr-msg'); msg.textContent = '';
                var jobs = pairs.filter(function (p) { if (!document.body.contains(p.vi)) return false; var t = p.t[l]; return t && !val(t).replace(/<[^>]*>/g, '').trim() && (val(p.vi) || p.vi.placeholder || '').replace(/<[^>]*>/g, '').trim(); });
                if (!jobs.length) { msg.className = 'small text-success'; msg.textContent = @json(__('Không có ô trống nào cần dịch (hoặc chưa có tiếng Việt).')); return; }
                b.disabled = true;
                try {
                    for (var fmt of ['text', 'html']) {
                        var js = jobs.filter(function (p) { return (p.html ? 'html' : 'text') === fmt; }); if (!js.length) continue;
                        var res = await fetch(@json(route('admin.translate')), { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': window.csrfToken }, body: JSON.stringify({ texts: js.map(function (p) { return val(p.vi) || p.vi.placeholder; }), format: fmt, langs: [l] }) });
                        var d = await res.json(); if (!res.ok) throw (d.error || @json(__('Lỗi dịch.')));
                        js.forEach(function (p, i) { setVal(p.t[l], d[l][i]); });
                    }
                    msg.className = 'small text-success'; msg.textContent = @json(__('Đã dịch :n ô — hãy kiểm tra lại trước khi lưu.', ['n' => '__N__'])).replace('__N__', jobs.length);
                } catch (err) { msg.className = 'small text-danger'; msg.textContent = String(err); }
                b.disabled = false;
            });

            // Ô bắt buộc (tiếng Việt) đang bị ẩn vì đang soạn EN/中文: quay về tiếng Việt để trình duyệt báo lỗi đúng ô
            document.addEventListener('invalid', function (e) {
                var el = e.target;
                if (cur() !== 'vi' && el.closest && el.closest('[data-mx-l="vi"]')) apply('vi');
            }, true);

            document.addEventListener('DOMContentLoaded', function () { merge(); apply(cur()); });
        })();

        // Common AJAX setup
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);

            // Auto-initialize TinyMCE if elements exist
            if (document.querySelector('.tinymce-editor')) {
                initTinyMCE();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
