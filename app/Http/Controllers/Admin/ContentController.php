<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

/** Sửa các khối chữ cố định trên trang chủ (đại lý, về Mixiang, dải điểm mạnh) mà không cần lập trình. */
class ContentController extends Controller
{
    public function index()
    {
        return view('admin.content', ['groups' => config('mixiang.content'), 'usage' => TranslateController::usage()]);
    }

    public function update(Request $request)
    {
        $keys = collect(config('mixiang.content'))->flatMap(fn ($g) => array_keys($g));
        $in = (array) $request->input('c', []);
        foreach ($keys as $key) {
            $v = array_map(fn ($x) => trim((string) $x), (array) ($in[$key] ?? []));
            $v = array_filter(array_intersect_key($v, array_flip(['vi', 'en', 'zh'])), fn ($x) => $x !== '');
            // tất cả ô trống = quay về chữ mặc định
            Setting::set('content.'.$key, $v ? json_encode($v, JSON_UNESCAPED_UNICODE) : null);
        }

        return back()->with('success', 'Đã lưu nội dung trang chủ.');
    }
}
