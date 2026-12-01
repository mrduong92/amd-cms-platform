<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Product;
use App\Models\Review;
use App\Models\Slider;
use App\Models\Tag;
use App\Models\Video;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Slider::active()->orderBy('order')->get();
        $featured = Product::with('category')->active()->featured()->orderBy('featured_order')->orderBy('order')->get();

        return view('frontend.site.home', [
            'banners' => $banners,
            'slides' => $banners->map(fn ($b) => ['eyebrow' => $b->t('subtitle'), 'title' => $b->t('title'), 'desc' => $b->t('description'), 'image' => $b->imageUrl(), 'alt' => $b->t('title')])->values(),
            'featured' => $featured,
            'videos' => Video::where('is_active', true)->orderBy('sort')->get(),
            'faqs' => Faq::where('is_active', true)->orderBy('sort')->get(),
            'reviews' => Review::where('is_active', true)->orderBy('sort')->get(),
            'posts' => Post::with('category')->active()->published()->latest('published_at')->limit(3)->get(),
            'advisor' => $this->advisor(),
            'docs' => $this->docs(),
        ]);
    }

    /** "Bạn đang gặp vấn đề gì?": mỗi tình huống (tag đánh dấu is_problem) kèm id các sản phẩm được gắn tag. */
    private function advisor()
    {
        return Tag::where('is_problem', true)->where('is_active', true)->orderBy('sort')
            ->with(['products' => fn ($q) => $q->active()->orderBy('order')])->get()
            ->map(fn (Tag $t) => ['t' => $t->t('name'), 'd' => $t->t('hint'), 'ic' => $t->icon ?: 'help', 'k' => $t->products->pluck('id')->map(fn ($i) => (string) $i)->values()->all()])
            ->filter(fn ($q) => $q['k'])->values();
    }

    private function docs()
    {
        $all = Document::orderBy('sort')->get();
        $certs = $all->where('type', 'cert')->map(function ($d) {
            $pdf = str_ends_with(strtolower($d->file), '.pdf');

            return ['title' => $d->t('title'), 'img' => $pdf ? '' : $d->url(), 'pdf' => $pdf ? $d->url() : ''];
        })->values();

        return collect([
            'catalog' => optional($all->firstWhere('type', 'catalog'))->url() ?? '',
            'msds' => $all->where('type', 'msds')->whereNotNull('product_id')->mapWithKeys(fn ($d) => [(string) $d->product_id => $d->url()])->all(),
            'certs' => $certs->all() ?: [
                ['title' => '[Chứng chỉ 1 — Mixiang cung cấp]', 'img' => ''], ['title' => '[Chứng chỉ 2 — Mixiang cung cấp]', 'img' => ''],
                ['title' => '[Phiếu kết quả thử nghiệm — Mixiang cung cấp]', 'img' => ''], ['title' => '[Giấy chứng nhận ĐKKD]', 'img' => ''],
            ],
            'pricelists' => $all->where('type', 'pricelist')->map(fn ($d) => ['title' => $d->t('title'), 'url' => $d->url()])->values()->all(),
        ]);
    }

    public function about()
    {
        return view('frontend.site.about');
    }

    public function contact()
    {
        return view('frontend.site.contact');
    }

    public function lang(string $locale)
    {
        if (array_key_exists($locale, config('mixiang.locales'))) {
            session(['locale' => $locale]);
        }

        return redirect()->back(fallback: route('home'));
    }
}
