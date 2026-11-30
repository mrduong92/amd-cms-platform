<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Client mỏng cho Zalo Bot Platform + xử lý tin nhắn nhân viên gửi vào bot.
 * Bot chỉ nhắn được cho chat_id đã từng nhắn bot, nên nhân viên phải nhắn bot một lần
 * (/noti <mã>) để hệ thống lưu chat_id vào users.zalo_id.
 */
class ZaloBot
{
    public function enabled(): bool
    {
        return (bool) config('services.zalo_bot.token');
    }

    /** @return array{ok:bool,result?:mixed,description?:string,error_code?:int} */
    public function call(string $method, array $params = [], int $timeout = 8): array
    {
        $url = rtrim(config('services.zalo_bot.base'), '/').'/bot'.config('services.zalo_bot.token').'/'.$method;
        $res = Http::asJson()->timeout($timeout)->post($url, $params);

        return $res->json() ?? ['ok' => false, 'description' => 'HTTP '.$res->status().' '.$res->body()];
    }

    public function sendMessage(string $chatId, string $text): array
    {
        $res = $this->call('sendMessage', ['chat_id' => $chatId, 'text' => $text]);
        if (! ($res['ok'] ?? false)) {
            Log::warning('Zalo Bot sendMessage thất bại', ['chat_id' => $chatId, 'response' => $res]);
        }

        return $res;
    }

    /** Xử lý 1 update (cùng dạng cho webhook và getUpdates): trả lời nhân viên, gắn chat_id nếu đúng mã. */
    public function handleUpdate(array $result): void
    {
        $msg = $result['message'] ?? null;
        if (($result['event_name'] ?? '') !== 'message.text.received' || ! $msg) {
            return;
        }
        $chatId = (string) ($msg['chat']['id'] ?? '');
        $text = trim((string) ($msg['text'] ?? ''));
        if ($chatId === '') {
            return;
        }

        // /noti <mã>: mã một lần do quản trị sinh cho từng nhân viên ở trang quản trị người dùng.
        if (preg_match('/^\/noti\s+(\S+)$/iu', $text, $m)) {
            $this->bind($chatId, $m[1]);

            return;
        }

        $this->sendMessage($chatId, "Để nhận thông báo yêu cầu báo giá, gửi: /noti <mã do quản trị cấp>\n(chat_id của bạn: {$chatId})");
    }

    private function bind(string $chatId, string $code): void
    {
        $key = 'zalo_bot_try:'.$chatId;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->sendMessage($chatId, 'Thử sai quá nhiều lần. Vui lòng thử lại sau 15 phút.');

            return;
        }
        $user = User::where('zalo_bind_code', strtoupper($code))->where('zalo_bind_expires_at', '>', now())->first();
        if (! $user) {
            RateLimiter::hit($key, 900);
            $this->sendMessage($chatId, 'Mã chưa đúng hoặc đã hết hạn. Nhờ quản trị cấp mã mới.');

            return;
        }
        // Không ghi đè: tài khoản đã gắn một Zalo khác thì từ chối, báo cho Zalo đang gắn.
        if ($user->zalo_id && $user->zalo_id !== $chatId) {
            $this->sendMessage($chatId, 'Tài khoản này đã gắn với một Zalo khác. Nhờ quản trị gỡ trước khi gắn lại.');
            $this->sendMessage($user->zalo_id, "Cảnh báo: có người vừa dùng mã để gắn một Zalo khác vào tài khoản {$user->name}. Nếu không phải bạn, hãy báo quản trị.");

            return;
        }
        RateLimiter::clear($key);
        $user->update(['zalo_id' => $chatId, 'notify_zalo' => true, 'zalo_bind_code' => null, 'zalo_bind_expires_at' => null]);
        $this->sendMessage($chatId, "Đã bật thông báo cho {$user->name}. Yêu cầu báo giá mới của Mixiang sẽ được báo tại đây.");
    }
}
