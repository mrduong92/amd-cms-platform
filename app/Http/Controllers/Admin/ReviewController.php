<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $rows = Review::orderBy('sort')->paginate(20);

        return view('admin.reviews.index', compact('rows'));
    }

    public function create()
    {
        return view('admin.reviews.form', ['item' => new Review]);
    }

    public function store(Request $request)
    {
        Review::create($this->data($request));

        return redirect()->route('admin.reviews.index')->with('success', 'Đã tạo mới.');
    }

    public function edit(Review $review)
    {
        return view('admin.reviews.form', ['item' => $review]);
    }

    public function update(Request $request, Review $review)
    {
        $review->update($this->data($request));

        return redirect()->route('admin.reviews.index')->with('success', 'Đã lưu thay đổi.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Đã xóa.');
    }

    private function data(Request $request): array
    {
        $request->validate(['author' => 'required|string|max:255', 'content.vi' => 'required|string', 'rating' => 'nullable|integer|min:1|max:5'], ['author.required' => 'Vui lòng nhập tên người đánh giá.', 'content.vi.required' => 'Vui lòng nhập nội dung bằng tiếng Việt.']);

        return [
            'author' => $request->input('author'),
            'role' => array_intersect_key(array_map(fn ($x) => trim((string) $x), (array) $request->input('role', [])), array_flip(['vi', 'en', 'zh'])),
            'content' => array_intersect_key(array_map(fn ($x) => trim((string) $x), (array) $request->input('content', [])), array_flip(['vi', 'en', 'zh'])),
            'rating' => (int) $request->input('rating', 5),
            'sort' => (int) $request->input('sort', 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
