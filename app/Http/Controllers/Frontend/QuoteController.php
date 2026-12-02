<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use App\Models\Product;
use App\Models\QuoteRequest;
use App\Services\ZaloNotifier;
use App\Support\Captcha;
use Illuminate\Http\Request;

/**
 * Danh sách báo giá nằm ở trình duyệt (localStorage, như prototype). Khi khách bấm gửi, form POST JSON về đây:
 * lưu yêu cầu + danh sách sản phẩm, rồi báo Zalo. Không có giá.
 */
class QuoteController extends Controller
{
    public function show()
    {
        return view('frontend.site.quote');
    }

    public function lead(Request $request, ZaloNotifier $zalo)
    {
        // Ô bẫy bot: người thật không thấy nên không điền; bot điền thì giả vờ thành công, không lưu gì
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true, 'id' => 0]);
        }
        if (! Captcha::verify($request)) {
            return response()->json(['ok' => false, 'message' => __('Không xác minh được bạn là người thật. Vui lòng tải lại trang và thử lại.')], 422);
        }
        $d = $request->validate([
            'type' => 'nullable|in:bao-gia,dang-ky-dai-ly',
            'phone' => ['required', 'regex:/^[0-9+\s().\-]{8,20}$/'],
            'email' => 'required|email:rfc|max:160',
            'name' => 'nullable|string|max:120', 'shop' => 'nullable|string|max:160', 'province' => 'nullable|string|max:120',
            'ctype' => 'nullable|string|max:80', 'note' => 'nullable|string|max:2000',
            'tracking' => 'nullable|array', 'page' => 'nullable|string|max:400',
            'items' => 'nullable|array|max:60',
            'items.*.id' => 'required', 'items.*.size' => 'nullable|string|max:120', 'items.*.qty' => 'nullable|integer|min:1|max:99999',
        ]);

        $agent = ($d['type'] ?? 'bao-gia') === 'dang-ky-dai-ly';
        $req = QuoteRequest::create([
            'source' => $agent ? 'agent' : 'quote', 'phone' => trim($d['phone']), 'email' => $d['email'], 'name' => $d['name'] ?? null,
            'note' => $d['note'] ?? null, 'lang' => app()->getLocale(),
            'tracking' => $this->tracking($request),
            'extra' => array_filter(['shop' => $d['shop'] ?? null, 'province' => $d['province'] ?? null, 'ctype' => $d['ctype'] ?? null]),
        ]);

        $products = Product::whereIn('id', collect($d['items'] ?? [])->pluck('id'))->get()->keyBy('id');
        foreach ($d['items'] ?? [] as $it) {
            if ($p = $products[$it['id']] ?? null) {
                $req->items()->create(['product_id' => $p->id, 'product_name' => $p->name, 'spec' => $it['size'] ?? null, 'quantity' => $it['qty'] ?? 1]);
            }
        }
        $zalo->notifyNewRequest($req->load('items'));

        return response()->json(['ok' => true, 'id' => $req->id]);
    }

    /** Làm sạch dữ liệu nguồn do trình duyệt gửi (chỉ giữ khóa cho phép, chuỗi ngắn) và suy ra kênh. */
    private function tracking(Request $request): ?array
    {
        $raw = (array) $request->input('tracking', []);
        $clean = function ($t) {
            $keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid', 'ttclid', 'zarsrc', 'landing', 'referrer', 'at'];
            $out = [];
            foreach ((array) $t as $k => $v) {
                if (in_array($k, $keys, true) && is_scalar($v) && trim((string) $v) !== '') {
                    $out[$k] = mb_substr(strip_tags((string) $v), 0, 300);
                }
            }

            return $out;
        };
        $first = $clean($raw['first'] ?? []);
        $last = $clean($raw['last'] ?? []) ?: $first;
        if (! $first && ! $last) {
            return null;
        }

        return ['channel' => QuoteRequest::channelOf($last), 'first_channel' => $first ? QuoteRequest::channelOf($first) : null, 'first' => $first, 'last' => $last, 'page' => mb_substr((string) ($raw['page'] ?? $request->input('page', '')), 0, 300)];
    }
}
