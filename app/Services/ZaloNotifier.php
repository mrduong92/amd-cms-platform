<?php

namespace App\Services;

use App\Models\QuoteRequest;
use App\Models\User;
use App\Models\ZaloLog;
use Illuminate\Support\Facades\Http;

/**
 * Báo yêu cầu mới về Zalo cho Giám đốc và nhân viên được chỉ định.
 * Prototype: ZALO_DRY_RUN=true chỉ ghi nhật ký (xem trong trang quản trị).
 * Có ZALO_BOT_TOKEN: gửi qua Zalo Bot (users.zalo_id = chat_id của nhân viên với bot).
 * Không có thì dùng Zalo OA (ZALO_OA_TOKEN). ZALO_DRY_RUN=false mới gửi thật.
 */
class ZaloNotifier
{
    public function notifyNewRequest(QuoteRequest $q): void
    {
        $lines = $q->items->map(fn ($i) => "- {$i->product_name}".($i->spec ? " ({$i->spec})" : '')." x{$i->quantity}")->implode("\n");
        $message = "[Mixiang] Yêu cầu mới #{$q->id}\nSĐT: {$q->phone}".($q->name ? "\nTên: {$q->name}" : '').($q->email ? "\nEmail: {$q->email}" : '')
            .(($ch = $q->tracking['channel'] ?? null) ? "\nKênh: ".(\App\Models\QuoteRequest::CHANNELS[$ch] ?? $ch).(($c = $q->tracking['last']['utm_campaign'] ?? null) ? " ({$c})" : '') : '')
            .($q->note ? "\nGhi chú: {$q->note}" : '').($lines ? "\nSản phẩm:\n{$lines}" : '');

        $bot = app(ZaloBot::class);
        foreach (User::where('notify_zalo', true)->get() as $user) {
            if ($bot->enabled() && ! $user->zalo_id) {
                // Zalo Bot chỉ gửi được tới chat_id đã gắn; không gọi API với giá trị sai.
                ZaloLog::create(['quote_request_id' => $q->id, 'recipient' => $user->name, 'message' => $message,
                    'status' => 'failed', 'response' => 'Chưa gắn Zalo: nhân viên cần nhắn bot /noti <mã> (mã tạo ở Người dùng & Zalo → Tạo mã Zalo)']);

                continue;
            }
            $this->send($q, $user->zalo_id ?: $user->name, $message);
        }
    }

    private function send(QuoteRequest $q, string $recipient, string $message): void
    {
        $dry = filter_var(config('services.zalo_bot.dry_run'), FILTER_VALIDATE_BOOL);
        $token = config('services.zalo_oa.token');
        $status = 'dry-run';
        $response = null;
        $bot = app(ZaloBot::class);

        if (! $dry && $bot->enabled()) {
            try {
                $res = $bot->sendMessage($recipient, $message);
                $status = ($res['ok'] ?? false) ? 'sent' : 'failed';
                $response = json_encode($res, JSON_UNESCAPED_UNICODE);
            } catch (\Throwable $e) {
                $status = 'failed';
                $response = $e->getMessage();
            }
        } elseif (! $dry && $token) {
            try {
                $res = Http::withHeaders(['access_token' => $token])->timeout(8)
                    ->post('https://openapi.zalo.me/v3.0/oa/message/cs', [
                        'recipient' => ['user_id' => $recipient],
                        'message' => ['text' => $message],
                    ]);
                $status = $res->successful() ? 'sent' : 'failed';
                $response = $res->body();
            } catch (\Throwable $e) {
                $status = 'failed';
                $response = $e->getMessage();
            }
        }

        if (! $dry && ! $bot->enabled() && ! $token) {
            // Tắt chế độ thử nhưng chưa có khóa nào: không được ghi "dry-run" gây hiểu nhầm là đã chạy thử
            $status = 'failed';
            $response = 'Chưa cấu hình ZALO_BOT_TOKEN (hoặc ZALO_OA_TOKEN) trong .env nên không gửi được.';
        }

        ZaloLog::create(['quote_request_id' => $q->id, 'recipient' => $recipient, 'message' => $message, 'status' => $status, 'response' => $response]);
    }
}
