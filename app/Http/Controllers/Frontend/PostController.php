<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $sections = Category::where('type', 'post')->active()->orderBy('order')->get();
        $section = $sections->firstWhere('slug', $request->query('muc'));
        $posts = Post::with('category')->active()->published()->when($section, fn ($q) => $q->where('category_id', $section->id))
            ->latest('published_at')->paginate(max(1, (int) (setting('posts_per_page') ?: 6)))->withQueryString();

        return view('frontend.site.blog', compact('posts', 'sections', 'section'));
    }

    public function show(string $slug)
    {
        $post = Post::with('category')->active()->published()->where('slug', $slug)->firstOrFail();
        $more = Post::with('category')->active()->published()->where('id', '!=', $post->id)->latest('published_at')->limit(3)->get();

        // Mục lục tự động từ thẻ <h2>/<h3> trong nội dung
        $html = $post->t('content');
        $toc = [];
        $html = preg_replace_callback('/<h([23])>(.*?)<\/h\1>/is', function ($m) use (&$toc) {
            $id = 'm'.(count($toc) + 1);
            $toc[] = ['id' => $id, 'level' => (int) $m[1], 'text' => strip_tags($m[2])];

            return "<h{$m[1]} id=\"{$id}\">{$m[2]}</h{$m[1]}>";
        }, $html);

        return view('frontend.site.post', compact('post', 'more', 'toc', 'html'));
    }
}
