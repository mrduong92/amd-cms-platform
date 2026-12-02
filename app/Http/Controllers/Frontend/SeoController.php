<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;

/** sitemap.xml (kèm bản ngôn ngữ thay thế cho hreflang) và robots.txt. */
class SeoController extends Controller
{
    public function robots()
    {
        $body = "User-agent: *\nDisallow: /admin\nDisallow: /filemanager\nDisallow: /api/\nDisallow: /login\nDisallow: /bao-gia\nDisallow: /lang/\nDisallow: /*?q=\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap()
    {
        $xml = Cache::remember('sitemap_xml', 3600, function () {
            $urls = [];
            $add = function (string $url, $lastmod = null, string $freq = 'weekly', string $prio = '0.6') use (&$urls) {
                $urls[] = compact('url', 'lastmod', 'freq', 'prio');
            };
            $add(route('home'), now(), 'daily', '1.0');
            $add(route('products'), Product::active()->max('updated_at'), 'daily', '0.9');
            foreach (Category::where('type', 'product')->active()->get() as $c) {
                $add(route('products', ['nhom' => $c->slug]), $c->updated_at, 'weekly', '0.8');
            }
            foreach (Product::active()->get() as $p) {
                $add(route('product', $p->slug), $p->updated_at, 'weekly', '0.8');
            }
            $add(route('advisor'), null, 'monthly', '0.6');
            $add(route('documents'), null, 'monthly', '0.6');
            $add(route('blog'), Post::active()->published()->max('published_at'), 'daily', '0.7');
            foreach (Post::active()->published()->get() as $po) {
                $add(route('post', $po->slug), $po->updated_at ?: $po->published_at, 'monthly', '0.7');
            }
            foreach (Page::active()->get() as $pg) {
                $add(route('pages.show', $pg->slug), $pg->updated_at, 'monthly', '0.5');
            }

            $x = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";
            foreach ($urls as $u) {
                $loc = e($u['url'].(parse_url($u['url'], PHP_URL_PATH) === null ? '/' : ''));
                $sep = str_contains($u['url'], '?') ? '&amp;' : '?';
                $x .= "  <url>\n    <loc>{$loc}</loc>\n";
                foreach (['vi' => 'vi', 'en' => 'en', 'zh' => 'zh-CN'] as $l => $hl) {
                    $href = $l === 'vi' ? $loc : $loc.$sep.'lang='.$l;
                    $x .= "    <xhtml:link rel=\"alternate\" hreflang=\"{$hl}\" href=\"{$href}\"/>\n";
                }
                $x .= "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$loc}\"/>\n";
                if ($u['lastmod']) {
                    $x .= '    <lastmod>'.\Illuminate\Support\Carbon::parse($u['lastmod'])->toAtomString()."</lastmod>\n";
                }
                $x .= "    <changefreq>{$u['freq']}</changefreq>\n    <priority>{$u['prio']}</priority>\n  </url>\n";
            }

            return $x.'</urlset>'."\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
