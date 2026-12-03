<?php

namespace App\Console\Commands;

use App\Services\FacebookGraph;
use App\Services\FacebookImporter;
use Illuminate\Console\Command;

/** Nhập nội dung fanpage (Graph API) làm dữ liệu khởi đầu: bài viết, video, ảnh sản phẩm còn thiếu. */
class FacebookImport extends Command
{
    protected $signature = 'fb:import
        {--limit=60 : Số bài đăng tối đa đọc từ fanpage}
        {--since= : Chỉ lấy bài từ ngày này (Y-m-d)}
        {--no-posts : Không nhập bài viết}
        {--no-videos : Không nhập video/reel}
        {--products : Bổ sung ảnh cho sản phẩm chưa có ảnh (khớp theo tên trong nội dung bài)}
        {--publish : Đăng ngay lên website (mặc định lưu NHÁP ẨN để duyệt trước)}
        {--dry-run : Chỉ liệt kê sẽ nhập gì, không ghi gì}';

    protected $description = 'Nhập bài đăng, video và ảnh từ fanpage Mixiang qua Facebook Graph API';

    public function handle(FacebookGraph $graph): int
    {
        if (! $graph->enabled()) {
            $this->error('Chưa có FB_PAGE_TOKEN trong .env. Xem docs/nhap-fanpage.md để lấy token (Page access token của quản trị fanpage).');

            return self::FAILURE;
        }
        $pageId = (string) config('services.facebook.page_id');
        $imp = new FacebookImporter($graph, (bool) $this->option('dry-run'), (bool) $this->option('publish'));
        try {
            $info = $imp->pageInfo($pageId);
            $this->info('Fanpage: '.($info['name'] ?? $pageId).' · '.($info['followers_count'] ?? $info['fan_count'] ?? '?').' người theo dõi');
            foreach (['emails' => 'Email', 'phone' => 'Điện thoại', 'single_line_address' => 'Địa chỉ', 'website' => 'Website'] as $k => $label) {
                if (! empty($info[$k])) {
                    $this->line("  {$label}: ".(is_array($info[$k]) ? implode(', ', $info[$k]) : $info[$k]));
                }
            }
            $posts = $imp->fetchPosts($pageId, (int) $this->option('limit'), $this->option('since') ?: null);
            $this->info('Đọc được '.count($posts).' bài đăng.');
            $r = $imp->run($posts, ! $this->option('no-posts'), ! $this->option('no-videos'), (bool) $this->option('products'));
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }
        foreach ($r['notes'] as $n) {
            $this->line(' • '.$n);
        }
        $this->newLine();
        $this->info(sprintf('%s: %d bài viết, %d video, %d ảnh sản phẩm; bỏ qua %d; tải %d ảnh.', $this->option('dry-run') ? '[THỬ] Sẽ nhập' : 'Đã nhập', $r['posts'], $r['videos'], $r['products'], $r['skipped'], $r['images']));
        if (! $this->option('dry-run') && ! $this->option('publish') && ($r['posts'] + $r['videos'])) {
            $this->warn('Bài viết và video đang ở trạng thái ẨN: vào CMS để xem, chỉnh sửa rồi bật hiển thị (hoặc chạy lại với --publish).');
        }

        return self::SUCCESS;
    }
}
