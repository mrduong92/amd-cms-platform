<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Slider;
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
            'slides' => Slider::orderBy('order')->get(), 'usage' => TranslateController::usage(),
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

        return back()->with('success', 'Đã lưu nội dung trang chủ.');
    }

    /** {"vi","en","zh"} đã cắt khoảng trắng, bỏ ô trống. */
    private function tri($v): array
    {
        $v = array_map(fn ($x) => trim((string) $x), (array) $v);

        return array_filter(array_intersect_key($v, array_flip(['vi', 'en', 'zh'])), fn ($x) => $x !== '');
    }
}
