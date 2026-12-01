<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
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
                'mxCatalog' => optional(\App\Models\Document::where('type', 'catalog')->orderBy('sort')->first())->url(),
            ];
            $view->with($data);
        });
    }
}
