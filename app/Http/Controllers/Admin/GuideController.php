<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

/** Hướng dẫn sử dụng (docs/huong-dan/index.html + ảnh trong docs/huong-dan/img) hiển thị ngay trong trang quản trị; cũng là tài liệu bàn giao. */
class GuideController extends Controller
{
    public function show()
    {
        return view('admin.guide');
    }

    /** Nội dung HTML của tài liệu (nhúng bằng iframe, ảnh tương đối `img/...` trỏ về route image bên dưới). */
    public function doc()
    {
        return response()->file(base_path('docs/huong-dan/index.html'), ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public function image(string $file)
    {
        $path = base_path('docs/huong-dan/img/'.$file);
        abort_unless(is_file($path), 404);

        return response()->file($path, ['Content-Type' => 'image/jpeg', 'Cache-Control' => 'public, max-age=86400']);
    }
}
