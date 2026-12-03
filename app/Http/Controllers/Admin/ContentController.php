<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Faq;
use App\Models\Review;
use App\Models\Slider;
use App\Models\Video;
use App\Support\VideoMeta;
use Illuminate\Http\Request;

/**
 * Nội dung trang chủ sửa được không cần lập trình, chia theo từng khối của trang:
 *  - chữ đơn (tiêu đề, mô tả…): lưu ở setting content.<khóa> = {"vi","en","zh"}
 *  - danh sách lặp (lý do, quyền lợi, bước…): lưu ở setting list.<tên> = [ {icon, t:{vi,en,zh}, d:{…}}, … ]
 *  - slide đầu trang: bảng sliders (mỗi slide có ảnh + dòng nhỏ + tiêu đề + mô tả, 3 ngôn ngữ)
 */
class ContentController extends Controller
{
    use Concerns\HandlesTranslations;

    public function index()
    {
        $lists = config('mixiang.content_lists');
        $sections = collect(config('mixiang.content_sections'));
        $flat = collect(config('mixiang.content'))->flatMap(fn ($g) => collect($g));
        // khóa chữ không thuộc khối nào (và không thuộc danh sách lặp) -> khối "Khác"
        $inLists = collect($lists)->flatMap(fn ($d) => collect($d['keys'])->flatMap(fn ($pat) => collect(range(1, $d['count']))->map(fn ($i) => str_replace('{i}', (string) $i, $pat))))->all();
        $used = $sections->flatMap(fn ($s) => $s['keys'] ?? [])->merge($inLists)->all();
        $rest = $flat->keys()->diff($used)->values()->all();
        if ($rest) {
            $sections->push(['id' => 'other', 'title' => 'Khác', 'icon' => 'bi-three-dots', 'keys' => $rest]);
        }

        $listItems = [];
        foreach ($lists as $name => $def) {
            $raw = setting('list.'.$name);
            $saved = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
            $listItems[$name] = is_array($saved) ? $saved : mx_list_defaults($name);
        }

        return view('admin.content', [
            'sections' => $sections, 'flat' => $flat, 'lists' => $lists, 'listItems' => $listItems,
            'slides' => Slider::orderBy('order')->get(), 'videos' => Video::orderBy('sort')->get(), 'reviews' => Review::orderBy('sort')->get(), 'faqs' => Faq::orderBy('sort')->get(), 'usage' => TranslateController::usage(),
        ]);
    }

    public function update(Request $request)
    {
        // 1) chữ đơn
        $in = (array) $request->input('c', []);
        foreach (collect(config('mixiang.content'))->flatMap(fn ($g) => array_keys($g)) as $key) {
            if (!array_key_exists($key, $in)) {
                continue;   // khóa thuộc danh sách lặp: không có ô riêng
            }
            Setting::set('content.'.$key, $this->tri($in[$key]) ? json_encode($this->tri($in[$key]), JSON_UNESCAPED_UNICODE) : null);
        }

        // ảnh của khối (vd. about_image): để trống = ảnh mặc định
        foreach (collect(config('mixiang.content_sections'))->pluck('image')->filter() as $imgKey) {
            if ($request->has($imgKey)) {
                Setting::set($imgKey, $this->storagePath(trim((string) $request->input($imgKey))) ?: null);
            }
        }

        // 2) danh sách lặp
        foreach (config('mixiang.content_lists') as $name => $def) {
            if ($request->boolean('reset.'.str_replace('.', '_', $name))) {
                Setting::set('list.'.$name, null);   // quay về mặc định
                continue;
            }
            if (!$request->has('has_list.'.str_replace('.', '_', $name))) {
                continue;
            }
            $items = [];
            foreach ((array) $request->input('l.'.str_replace('.', '_', $name), []) as $row) {
                $it = [];
                $any = false;
                foreach ($def['fields'] as $f => [$label, $kind]) {
                    if ($kind === 'icon') {
                        $it[$f] = substr(preg_replace('/[^a-z0-9_]/', '', strtolower((string) ($row[$f] ?? ''))), 0, 60);
                    } else {
                        $it[$f] = $this->tri($row[$f] ?? []);
                        $any = $any || $it[$f];
                    }
                }
                if ($any) {
                    $items[] = $it;
                }
            }
            Setting::set('list.'.$name, json_encode(array_slice($items, 0, (int) $def['max']), JSON_UNESCAPED_UNICODE));
        }

        // 3) slide đầu trang
        if ($request->has('has_hero')) {
            $keep = [];
            $order = 0;
            foreach ((array) $request->input('h', []) as $row) {
                $title = $this->tri($row['title'] ?? []);
                $image = $this->storagePath(trim((string) ($row['image'] ?? '')));
                if (!$title && !$image) {
                    continue;
                }
                $tr = [];
                foreach (['en', 'zh'] as $l) {
                    foreach (['title', 'subtitle', 'description'] as $f) {
                        $v = $this->tri($row[$f] ?? [])[$l] ?? '';
                        if ($v !== '') {
                            $tr[$l][$f] = $v;
                        }
                    }
                }
                $data = [
                    'title' => $title['vi'] ?? '', 'subtitle' => $this->tri($row['subtitle'] ?? [])['vi'] ?? '', 'description' => $this->tri($row['description'] ?? [])['vi'] ?? '',
                    'image' => $image, 'order' => ++$order, 'is_active' => true, 'translations' => $tr ?: null,
                ];
                $id = (int) ($row['id'] ?? 0);
                $s = $id ? Slider::find($id) : null;
                if ($s) {
                    $s->update($data);
                } else {
                    $s = Slider::create($data);
                }
                $keep[] = $s->id;
            }
            Slider::whereNotIn('id', $keep)->delete();
        }

        // 4) video / đánh giá / hỏi đáp
        if ($request->has('has_v')) {
            $this->syncRows($request->input('v', []), Video::class, function (array $row) {
                $title = $this->tri($row['title'] ?? []);
                $url = trim((string) ($row['url'] ?? ''));
                if (!$title && $url === '') {
                    return null;
                }
                $image = $this->storagePath(trim((string) ($row['image'] ?? '')));
                $duration = trim((string) ($row['duration'] ?? ''));
                if ($url !== '' && (!$image || !$duration || preg_match('#/share/(r|v|reel|video)/#i', $url))) {   // thiếu ảnh bìa / thời lượng, hoặc link chia sẻ Facebook cần đổi sang link gốc
                    $m = app(VideoMeta::class)->fetch($url);
                    if (!empty($m['url'])) {
                        $url = $m['url'];
                    }
                    $image = $image ?: $m['image'];
                    $duration = $duration ?: $m['duration'];
                    if (!$title && !empty($m['title'])) {
                        $title = ['vi' => $m['title']];
                    }
                }

                return ['title' => $title, 'description' => $this->tri($row['description'] ?? []), 'duration' => mb_substr($duration, 0, 20) ?: null, 'url' => mb_substr($url, 0, 500) ?: null, 'image' => $image];
            });
        }
        if ($request->has('has_r')) {
            $this->syncRows($request->input('r', []), Review::class, function (array $row) {
                $content = $this->tri($row['content'] ?? []);
                $author = trim((string) ($row['author'] ?? ''));
                if ($author === '' || !$content) {
                    return null;
                }

                return ['author' => mb_substr($author, 0, 255), 'role' => $this->tri($row['role'] ?? []), 'content' => $content, 'rating' => max(1, min(5, (int) ($row['rating'] ?? 5)))];
            });
        }
        if ($request->has('has_q')) {
            $this->syncRows($request->input('q', []), Faq::class, function (array $row) {
                $q = $this->tri($row['question'] ?? []);
                $a = $this->tri($row['answer'] ?? []);

                return $q && $a ? ['question' => $q, 'answer' => $a] : null;
            });
        }

        return back()->with('success', 'Đã lưu nội dung trang chủ.');
    }

    /** Đồng bộ danh sách dòng từ form với bảng: có id thì cập nhật, không có thì tạo, dòng bị xóa trên form thì xóa; thứ tự = vị trí trên form. */
    private function syncRows(array $rows, string $model, callable $map): void
    {
        $keep = [];
        $sort = 0;
        foreach ($rows as $row) {
            $data = $map((array) $row);
            if ($data === null) {
                continue;
            }
            $data += ['sort' => ++$sort, 'is_active' => !empty($row['is_active'])];
            $id = (int) ($row['id'] ?? 0);
            $m = $id ? $model::find($id) : null;
            if ($m) {
                $m->update($data);
            } else {
                $m = $model::create($data);
            }
            $keep[] = $m->id;
        }
        $model::whereNotIn('id', $keep)->delete();
    }

    /** Nút "Lấy thông tin tự động" của video: trả tiêu đề / thời lượng / ảnh bìa của link. */
    public function videoMeta(Request $request, VideoMeta $meta)
    {
        $request->validate(['url' => 'required|string|max:500']);
        $m = $meta->fetch($request->input('url'));
        $m['image_url'] = $m['image'] ? storage_url($m['image']) : null;

        return response()->json($m);
    }

    /** {"vi","en","zh"} đã cắt khoảng trắng, bỏ ô trống. */
    private function tri($v): array
    {
        $v = array_map(fn ($x) => trim((string) $x), (array) $v);

        return array_filter(array_intersect_key($v, array_flip(['vi', 'en', 'zh'])), fn ($x) => $x !== '');
    }
}
