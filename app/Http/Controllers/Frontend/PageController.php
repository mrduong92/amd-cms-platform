<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;

/** Trang tĩnh quản lý trong CMS (Trang tĩnh), ví dụ /chinh-sach-bao-mat. */
class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('frontend.site.page', compact('page'));
    }
}
