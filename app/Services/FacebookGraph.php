<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Client mỏng cho Facebook Graph API (đọc dữ liệu fanpage bằng Page access token của quản trị trang). */
class FacebookGraph
{
    public function __construct(private ?string $token = null, private ?string $version = null)
    {
        $this->token ??= config('services.facebook.token');
        $this->version ??= config('services.facebook.version', 'v23.0');
    }

    public function enabled(): bool
    {
        return (bool) $this->token;
    }

    /** @return array<string,mixed> */
    public function get(string $path, array $params = []): array
    {
        $res = Http::timeout(30)->retry(2, 500, throw: false)->get('https://graph.facebook.com/'.$this->version.'/'.ltrim($path, '/'), $params + ['access_token' => $this->token]);

        return $this->parse($res);
    }

    /** Duyệt các trang kết quả (paging.next) tới khi đủ $limit phần tử. */
    public function paginate(string $path, array $params, int $limit): array
    {
        $out = [];
        $res = Http::timeout(30)->retry(2, 500, throw: false)->get('https://graph.facebook.com/'.$this->version.'/'.ltrim($path, '/'), $params + ['access_token' => $this->token]);
        while (true) {
            $j = $this->parse($res);
            foreach ($j['data'] ?? [] as $row) {
                $out[] = $row;
                if (count($out) >= $limit) {
                    return $out;
                }
            }
            $next = $j['paging']['next'] ?? null;
            if (! $next || empty($j['data'])) {
                return $out;
            }
            $res = Http::timeout(30)->retry(2, 500, throw: false)->get($next);   // URL "next" đã kèm token
        }
    }

    private function parse($res): array
    {
        $j = $res->json();
        if (! is_array($j)) {
            throw new RuntimeException('Facebook trả về dữ liệu không hợp lệ (HTTP '.$res->status().').');
        }
        if (isset($j['error'])) {
            $e = $j['error'];
            throw new RuntimeException('Facebook báo lỗi #'.($e['code'] ?? '?').': '.($e['message'] ?? 'không rõ'));
        }

        return $j;
    }
}
