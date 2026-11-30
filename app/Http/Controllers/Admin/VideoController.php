<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $rows = Video::orderBy('sort')->paginate(20);

        return view('admin.videos.index', compact('rows'));
    }

    public function create()
    {
        return view('admin.videos.form', ['item' => new Video]);
    }

    public function store(Request $request)
    {
        Video::create($this->data($request));

        return redirect()->route('admin.videos.index')->with('success', 'Đã tạo mới.');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.form', ['item' => $video]);
    }

    public function update(Request $request, Video $video)
    {
        $video->update($this->data($request));

        return redirect()->route('admin.videos.index')->with('success', 'Đã lưu thay đổi.');
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return back()->with('success', 'Đã xóa.');
    }

    private function data(Request $request): array
    {
        $request->validate(['title.vi' => 'required|string|max:255', 'url' => 'nullable|string|max:500', 'duration' => 'nullable|string|max:20'], ['title.vi.required' => 'Vui lòng nhập tiêu đề bằng tiếng Việt.']);

        return [
            'title' => array_intersect_key(array_map(fn ($x) => trim((string) $x), (array) $request->input('title', [])), array_flip(['vi', 'en', 'zh'])),
            'description' => array_intersect_key(array_map(fn ($x) => trim((string) $x), (array) $request->input('description', [])), array_flip(['vi', 'en', 'zh'])),
            'duration' => $request->input('duration'),
            'url' => $request->input('url'),
            'image' => $this->path($request->input('image')),
            'sort' => (int) $request->input('sort', 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /** URL do lfm trả về -> đường dẫn tương đối trong storage. */
    private function path(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        if (!str_starts_with($url, 'http')) {
            return ltrim($url, '/');
        }

        return ltrim(preg_replace('#^/storage/#', '', parse_url($url)['path'] ?? ''), '/');
    }
}
