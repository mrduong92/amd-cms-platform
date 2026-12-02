<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;

/** Trang tĩnh quản lý trong CMS (Trang tĩnh), ví dụ /chinh-sach-bao-mat. */
class PageController extends Controller
{
    /** Slug của hai trang mà menu trỏ tới. Nội dung sửa ở Quản trị → Trang tĩnh (đừng đổi slug). */
    public const ABOUT = 've-mixiang';
    public const CONTACT = 'lien-he';

    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('frontend.site.page', compact('page'));
    }

    public function about()
    {
        return $this->show(self::ABOUT);
    }

    public function contact()
    {
        return $this->show(self::CONTACT);
    }
}
