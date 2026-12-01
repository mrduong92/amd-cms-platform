<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $rows = Document::where('type', '!=', 'cert')->orderBy('sort')->paginate(20);   // chứng chỉ quản lý ở màn riêng

        return view('admin.documents.index', compact('rows'));
    }

    public function create()
    {
        return view('admin.documents.form', ['item' => new Document]);
    }

    public function store(Request $request)
    {
        Document::create($this->data($request));

        return redirect()->route('admin.documents.index')->with('success', 'Đã tạo mới.');
    }

    public function edit(Document $document)
    {
        return view('admin.documents.form', ['item' => $document]);
    }

    public function update(Request $request, Document $document)
    {
        $document->update($this->data($request));

        return redirect()->route('admin.documents.index')->with('success', 'Đã lưu thay đổi.');
    }

    public function destroy(Document $document)
    {
        $document->delete();

        return back()->with('success', 'Đã xóa.');
    }

    private function data(Request $request): array
    {
        $request->validate([
            'title.vi' => 'required|string|max:255',
            'type' => 'required|in:'.implode(',', array_keys(config('mixiang.document_types'))),
            'file' => 'required|string|max:500',
            'product_id' => 'nullable|exists:products,id',
            'sort' => 'nullable|integer|min:0',
        ], ['title.vi.required' => 'Vui lòng nhập tên tài liệu bằng tiếng Việt.', 'file.required' => 'Vui lòng chọn file (PDF hoặc ảnh scan).']);

        return [
            'title' => array_intersect_key(array_map(fn ($x) => trim((string) $x), (array) $request->input('title', [])), array_flip(['vi', 'en', 'zh'])),
            'type' => $request->input('type'),
            'file' => $this->path($request->input('file')),
            'product_id' => $request->input('product_id') ?: null,
            'sort' => (int) $request->input('sort', 0),
        ];
    }

    /** URL do lfm trả về -> đường dẫn tương đối trong storage. */
    private function path(?string $url): ?string
    {
        if (is_string($url) && str_starts_with($url, '/images/')) {
            return $url;   // ảnh mẫu nằm trong public/images, không phải file trong storage
        }
        if (empty($url)) {
            return null;
        }
        if (!str_starts_with($url, 'http')) {
            return ltrim($url, '/');
        }

        return ltrim(preg_replace('#^/storage/#', '', parse_url($url)['path'] ?? ''), '/');
    }
}
