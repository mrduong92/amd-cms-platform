<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $rows = Faq::orderBy('sort')->paginate(20);

        return view('admin.faqs.index', compact('rows'));
    }

    public function create()
    {
        return view('admin.faqs.form', ['item' => new Faq]);
    }

    public function store(Request $request)
    {
        Faq::create($this->data($request));

        return redirect()->route('admin.faqs.index')->with('success', 'Đã tạo mới.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', ['item' => $faq]);
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->data($request));

        return redirect()->route('admin.faqs.index')->with('success', 'Đã lưu thay đổi.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', 'Đã xóa.');
    }

    private function data(Request $request): array
    {
        $request->validate(['question.vi' => 'required|string|max:500', 'answer.vi' => 'required|string'], ['question.vi.required' => 'Vui lòng nhập câu hỏi bằng tiếng Việt.', 'answer.vi.required' => 'Vui lòng nhập câu trả lời bằng tiếng Việt.']);
        $tri = fn (string $k) => array_intersect_key(array_map(fn ($x) => trim((string) $x), (array) $request->input($k, [])), array_flip(['vi', 'en', 'zh']));

        return [
            'question' => $tri('question'),
            'answer' => $tri('answer'),
            'sort' => (int) $request->input('sort', 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
