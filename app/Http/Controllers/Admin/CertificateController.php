<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Chứng chỉ & hồ sơ chất lượng: là Document loại "cert", hiện ở khối "Chứng chỉ & hồ sơ chất lượng" trên trang chủ. */
class CertificateController extends Controller
{
    public function index()
    {
        $rows = Document::where('type', 'cert')->orderBy('sort')->orderBy('id')->get();

        return view('admin.certificates.index', compact('rows'));
    }

    public function create()
    {
        return view('admin.certificates.form', ['item' => new Document(['type' => 'cert'])]);
    }

    public function store(Request $request)
    {
        Document::create($this->data($request) + ['type' => 'cert']);

        return redirect()->route('admin.certificates.index')->with('success', 'Đã thêm chứng chỉ.');
    }

    public function edit(Document $certificate)
    {
        abort_unless($certificate->type === 'cert', 404);

        return view('admin.certificates.form', ['item' => $certificate]);
    }

    public function update(Request $request, Document $certificate)
    {
        abort_unless($certificate->type === 'cert', 404);
        $certificate->update($this->data($request));

        return redirect()->route('admin.certificates.index')->with('success', 'Đã lưu thay đổi.');
    }

    public function destroy(Document $certificate)
    {
        abort_unless($certificate->type === 'cert', 404);
        $certificate->delete();

        return back()->with('success', 'Đã xóa chứng chỉ.');
    }

    /** Tải nhiều ảnh/PDF cùng lúc: mỗi file thành một chứng chỉ (tên lấy từ tên file, sửa lại sau). */
    public function bulk(Request $request)
    {
        $request->validate(
            ['files' => 'required|array|max:30', 'files.*' => 'file|mimes:jpg,jpeg,png,webp,pdf|max:12288'],
            ['files.required' => 'Vui lòng chọn ít nhất một file.', 'files.*.mimes' => 'Chỉ nhận ảnh JPG, PNG, WEBP hoặc PDF.', 'files.*.max' => 'Mỗi file tối đa 12MB.']
        );
        $sort = (int) Document::where('type', 'cert')->max('sort');
        $n = 0;
        foreach ($request->file('files') as $f) {
            $ext = strtolower($f->getClientOriginalExtension() ?: $f->guessExtension());
            $path = $f->storeAs('photos/shares/mixiang/certs', Str::random(20).'.'.$ext, 'public');
            Document::create(['type' => 'cert', 'file' => $path, 'sort' => ++$sort,
                'title' => ['vi' => Str::of(pathinfo($f->getClientOriginalName(), PATHINFO_FILENAME))->replace(['_', '-'], ' ')->squish()->limit(120, '')->toString(), 'en' => '', 'zh' => '']]);
            $n++;
        }

        return back()->with('success', "Đã thêm $n chứng chỉ. Bấm biểu tượng bút chì để đặt tên chuẩn (3 ngôn ngữ).");
    }

    private function data(Request $request): array
    {
        $request->validate(['title.vi' => 'required|string|max:255', 'file' => 'required|string|max:500', 'sort' => 'nullable|integer|min:0'],
            ['title.vi.required' => 'Vui lòng nhập tên chứng chỉ bằng tiếng Việt.', 'file.required' => 'Vui lòng chọn file (ảnh scan hoặc PDF).']);

        return [
            'title' => array_intersect_key(array_map(fn ($x) => trim((string) $x), (array) $request->input('title', [])), array_flip(['vi', 'en', 'zh'])),
            'file' => $this->path($request->input('file')),
            'preview' => $this->path($request->input('preview')),
            'sort' => (int) $request->input('sort', 0),
        ];
    }

    /** URL do file manager trả về -> đường dẫn tương đối trong storage. */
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
