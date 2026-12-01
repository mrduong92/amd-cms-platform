<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Product;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();   // trang quản trị (AdminLTE/Bootstrap 5); website truyền view phân trang riêng
        // Dữ liệu sản phẩm dùng chung cho danh sách báo giá / popup (JS) và chân trang.
        // View con (frontend.site.*, frontend.partials.*) được dựng trước layout nên gắn composer cho cả nhóm, dựng một lần mỗi request.
        $data = null;
        View::composer(['frontend.layouts.site', 'frontend.site.*', 'frontend.partials.*'], function ($view) use (&$data) {
            $categories = Category::where('type', 'product')->active()->orderBy('order')->get();
            $products = Product::with(['documents', 'specs', 'images'])->active()->orderBy('order')->get()->map(fn (Product $p) => [
                'id' => (string) $p->id,
                'g' => $categories->firstWhere('id', $p->category_id)?->slug,
                'name' => $p->t('name'),
                'sizes' => $p->sizeList() ?: ['—'],
                'img' => $p->image ? storage_url($p->image) : '',
                'thumb' => $p->thumb ? storage_url($p->thumb) : '',
                'url' => route('product', $p->slug),
                'gallery' => collect([$p->image ?: $p->thumb])->merge($p->images->pluck('image'))->filter()->unique()->map(fn ($i) => storage_url($i))->values()->all(),
                'cat' => $categories->firstWhere('id', $p->category_id)?->t('name'),
                'ex' => $p->t('short_description'),
                'specs' => collect($p->specRows())->map(fn ($v, $k) => [$k, $v])->values()->all(),
                'guide' => $p->t('guide'),
                'docs' => $p->documents->map(fn ($d) => ['title' => $d->t('title'), 'url' => $d->url()])->values()->all(),
            ])->values();

            $data ??= [
                'mxCategories' => $categories->map(fn (Category $c) => ['slug' => $c->slug, 'name' => $c->t('name'), 'image' => $c->imageUrl()])->values(),
                'mxProducts' => $products,
                'mxNav' => $this->nav('header', $categories),
                'mxFooterNav' => $this->nav('footer', $categories),
                'mxCatalog' => optional(\App\Models\Document::where('type', 'catalog')->orderBy('sort')->first())->url(),
            ];
            $view->with($data);
        });
    }

    /**
     * Menu hiển thị ở header/footer: đọc từ Quản trị → Menu; nếu chưa có mục nào thì dùng bộ mặc định.
     * Mỗi mục: name, url, target, image (chỉ cho mục danh mục sản phẩm), children.
     */
    private function nav(string $location, $categories): array
    {
        $items = Menu::where('location', $location)->active()->topLevel()->ordered()->with(['linkable', 'activeChildren.linkable'])->get();
        $map = function (Menu $m) use (&$map) {
            $img = $m->link_type === 'product_category' && $m->linkable ? $m->linkable->imageUrl() : null;

            return ['name' => $m->display_name, 'url' => $m->computed_url, 'target' => $m->target ?: '_self', 'image' => $img, 'children' => $m->activeChildren->map($map)->values()->all()];
        };
        if ($items->isNotEmpty()) {
            return $items->map($map)->values()->all();
        }

        // Mặc định khi menu trống
        $i = fn (string $n, string $u, array $ch = []) => ['name' => __($n), 'url' => $u, 'target' => '_self', 'image' => null, 'children' => $ch];
        if ($location === 'footer') {
            return [$i('Về Mixiang', route('about')), $i('Liên hệ', route('contact')), $i('Catalog & MSDS', route('documents')), $i('Hỏi đáp', route('home').'#hoi-dap')];
        }

        return [
            $i('Trang chủ', route('home')),
            $i('Sản phẩm', route('products'), $categories->map(fn ($c) => ['name' => $c->t('name'), 'url' => route('products', ['nhom' => $c->slug]), 'target' => '_self', 'image' => $c->imageUrl(), 'children' => []])->all()),
            $i('Tư vấn theo vấn đề', route('advisor')), $i('Đại lý', route('home').'#dai-ly'), $i('Tài liệu', route('documents')), $i('Cẩm nang', route('blog')),
            $i('Về Mixiang', route('about')), $i('Liên hệ', route('contact')),
        ];
    }
}
