<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('type', 'product')->active()->orderBy('order')->get();
        $q = Product::with('category')->active();

        $current = $categories->firstWhere('slug', $request->query('nhom'));
        if ($current) {
            $q->where('category_id', $current->id);
        }
        if ($s = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('slug', 'like', '%'.Str::slug($s).'%'));
        }
        if ($p = $request->query('van-de')) {
            $q->whereHas('tags', fn ($t) => $t->where('slug', $p));
        }

        return view('frontend.site.products', [
            'products' => $q->orderBy('order')->paginate(max(1, (int) (setting('products_per_page') ?: 12)))->withQueryString(),
            'categories' => $categories, 'current' => $current,
            'problems' => Tag::where('is_problem', true)->where('is_active', true)->orderBy('sort')->get(),
        ]);
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'documents', 'specs', 'images'])->active()->where('slug', $slug)->firstOrFail();
        $related = Product::with('category')->active()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->orderBy('order')->limit(4)->get();

        // Sidebar: danh mục kèm số sản phẩm + bài viết mới nhất
        $cats = Category::where('type', 'product')->active()->orderBy('order')->get();
        $counts = Product::active()->selectRaw('category_id, count(*) as c')->groupBy('category_id')->pluck('c', 'category_id');
        $latestPosts = Post::active()->published()->latest('published_at')->limit(3)->get();

        return view('frontend.site.product', compact('product', 'related', 'cats', 'counts', 'latestPosts'));
    }

    /** Tư vấn theo vấn đề: chọn tình huống -> gợi ý vật tư phù hợp. */
    public function advisor(Request $request)
    {
        $problems = Tag::where('is_problem', true)->where('is_active', true)->orderBy('sort')->get();
        $key = $request->query('van-de');
        $matches = $problems->firstWhere('slug', $key)
            ? Product::with('category')->active()->whereHas('tags', fn ($t) => $t->where('slug', $key))->orderBy('order')->get()
            : collect();

        return view('frontend.site.advisor', compact('problems', 'key', 'matches'));
    }
}
