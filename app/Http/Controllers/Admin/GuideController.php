<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

/** Hiển thị docs/huong-dan-quan-tri.md ngay trong trang quản trị (một nguồn duy nhất, cũng dùng làm tài liệu bàn giao). */
class GuideController extends Controller
{
    public function show()
    {
        $md = file_get_contents(base_path('docs/huong-dan-quan-tri.md'));

        return view('admin.guide', ['html' => Str::markdown($md, ['html_input' => 'strip'])]);
    }
}
