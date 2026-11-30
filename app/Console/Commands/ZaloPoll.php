<?php

namespace App\Console\Commands;

use App\Services\ZaloBot;
use Illuminate\Console\Command;

/** Nhận tin nhắn gửi vào bot bằng getUpdates (không cần HTTPS/webhook, dùng cho POC local). */
class ZaloPoll extends Command
{
    protected $signature = 'zalo:poll {--once : Chỉ hỏi một lần rồi thoát} {--timeout=30}';

    protected $description = 'Polling getUpdates của Zalo Bot để gắn chat_id nhân viên';

    public function handle(ZaloBot $bot): int
    {
        if (! $bot->enabled()) {
            $this->error('Chưa đặt ZALO_BOT_TOKEN');

            return self::FAILURE;
        }
        $this->info('Đang chờ tin nhắn gửi vào bot (Ctrl+C để dừng)...');
        do {
            $res = $bot->call('getUpdates', ['timeout' => (int) $this->option('timeout')], (int) $this->option('timeout') + 10);
            if (($res['error_code'] ?? 0) === 408) {
                $this->line('...chưa có tin mới');
                continue; // long polling hết hạn mà không có update: bình thường
            }
            if (! ($res['ok'] ?? false)) {
                $this->warn('getUpdates lỗi: '.json_encode($res, JSON_UNESCAPED_UNICODE));
                if (! $this->option('once')) {
                    sleep(3);
                }
                continue;
            }
            // Webhook trả 1 update; getUpdates trả 1 update hoặc danh sách tuỳ phiên bản -> chuẩn hoá.
            $r = $res['result'] ?? [];
            $updates = isset($r['event_name']) ? [$r] : (array) $r;
            foreach ($updates as $u) {
                $this->line('update: '.($u['event_name'] ?? '?').' chat='.($u['message']['chat']['id'] ?? '-'));
                $bot->handleUpdate($u);
            }
        } while (! $this->option('once'));

        return self::SUCCESS;
    }
}
