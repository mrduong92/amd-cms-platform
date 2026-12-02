@extends('frontend.layouts.site')
@section('title', $post->t('title'))
@section('description', $post->t('excerpt'))
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $post->t('title'), 'description' => $post->t('excerpt'), 'image' => $post->imageUrl(), 'datePublished' => $post->published_at?->toIso8601String(), 'dateModified' => $post->updated_at?->toIso8601String(), 'inLanguage' => app()->getLocale(), 'publisher' => ['@type' => 'Organization', 'name' => setting('company_name')], 'mainEntityOfPage' => url()->current()], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>
<style>
  .post-prose{font-size:16px;line-height:1.8;color:#2b3640}
  .post-prose h2{font-size:26px;line-height:1.3;font-weight:700;color:#0F4C81;margin:2rem 0 .75rem;letter-spacing:-.01em;scroll-margin-top:96px}
  .post-prose h3{font-size:22px;line-height:1.35;font-weight:700;color:#111;margin:1.5rem 0 .5rem;scroll-margin-top:96px}
  .post-prose h4{font-size:18px;font-weight:700;margin:1.25rem 0 .4rem}
  .post-prose p{margin:.85rem 0;text-align:justify;text-justify:inter-word}
  .post-prose strong{color:#111}
  .post-prose ul{list-style:disc;padding-left:1.5rem;margin:.85rem 0}.post-prose ol{list-style:decimal;padding-left:1.5rem;margin:.85rem 0}.post-prose li{margin:.3rem 0}
  .post-prose a{color:#1261A6;text-decoration:underline;text-underline-offset:3px}
  .post-prose img{max-width:100%;height:auto;border-radius:14px;margin:1.25rem auto;display:block}
  .post-prose blockquote{border-left:4px solid #0F4C81;background:#F1F6FA;padding:.8rem 1.1rem;margin:1.25rem 0;border-radius:0 10px 10px 0}
  .post-prose table{border-collapse:collapse;width:100%;margin:1.25rem 0;font-size:15px}.post-prose td,.post-prose th{border:1px solid #D5E7F2;padding:.55rem .8rem;text-align:left}.post-prose th{background:#F1F6FA}
  .toc-list a{display:block;border-left:3px solid transparent;padding:.35rem .75rem;color:#5b6772;font-size:13.5px;line-height:1.4;font-weight:500}
  .toc-list a:hover{color:#0F4C81}
  .toc-list a.l3{padding-left:1.5rem;font-size:13px}
  .toc-list a.on{color:#111;font-weight:700;border-left-color:#0F4C81;background:#F1F6FA}
  .toc-scroll{max-height:calc(100vh - 360px);min-height:140px;overflow-y:auto;scrollbar-width:thin}
</style>
@endpush
@section('content')
<div class="max-w-[1440px] mx-auto px-page-margin py-6 lg:py-8">
  <div class="grid lg:grid-cols-[minmax(0,1fr)_380px] gap-8 items-start">
    <div class="min-w-0 space-y-6">
      {{-- Breadcrumb --}}
      <nav aria-label="breadcrumb" class="rounded-xl border border-outline-variant bg-surface px-4 py-3 font-label text-label-md text-on-surface-variant flex flex-wrap items-center gap-x-2 gap-y-1">
        <a href="{{ route('home') }}" class="text-primary hover:underline">{{ __('Trang chủ') }}</a><span aria-hidden="true">/</span>
        <a href="{{ route('blog') }}" class="text-primary hover:underline">{{ __('Tin tức') }}</a>
        @if ($post->category)<span aria-hidden="true">/</span><a href="{{ route('blog', ['muc' => $post->category->slug]) }}" class="text-primary hover:underline">{{ $post->category->t('name') }}</a>@endif
      </nav>

      <article class="rounded-2xl border border-outline-variant bg-surface p-5 sm:p-8 lg:p-10">
        <header>
          @if ($post->category)<a href="{{ route('blog', ['muc' => $post->category->slug]) }}" class="inline-block mb-3 px-3 py-1 rounded-full bg-brand-soft text-brand font-label text-[12px] font-bold tracking-wider uppercase">{{ $post->category->t('name') }}</a>@endif
          <h1 class="font-headline text-[26px] leading-[1.25] sm:text-[30px] font-extrabold text-brand tracking-[-0.015em] text-balance">{{ $post->t('title') }}</h1>
          <span class="block w-14 h-1 rounded-full bg-accent-light mt-4" aria-hidden="true"></span>
          <ul class="flex flex-wrap items-center gap-x-5 gap-y-1.5 mt-4 font-label text-label-md text-on-surface-variant">
            <li class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>{{ $post->author?->name ?: setting('site_name') }}</li>
            <li class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>{{ __('Cập nhật') }} {{ ($post->updated_at ?? $post->published_at)?->format('d/m/Y') }}</li>
            <li class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">schedule</span>{{ __(':n phút đọc', ['n' => $minutes]) }}</li>
          </ul>
        </header>

        @if ($post->t('excerpt'))
        <p class="mt-6 rounded-r-xl border-l-4 border-brand bg-brand-soft px-5 py-4 text-body-md text-on-surface leading-[1.75]">{{ $post->t('excerpt') }}</p>
        @endif

        @if ($toc)
        <details class="lg:hidden mt-6 rounded-xl border border-outline-variant bg-surface-container-low">
          <summary class="cursor-pointer px-4 py-3 font-label text-label-lg font-bold text-on-surface">{{ __('Mục lục bài viết') }}</summary>
          <ul class="toc-list px-2 pb-3">@foreach ($toc as $t)<li><a href="#{{ $t['id'] }}" class="{{ $t['level'] === 3 ? 'l3' : '' }}">{{ $t['text'] }}</a></li>@endforeach</ul>
        </details>
        @endif

        @if ($post->image)
        <img src="{{ $post->imageUrl() }}" alt="{{ $post->t('title') }}" class="w-full max-h-[460px] object-cover rounded-2xl border border-outline-variant mt-6">
        @endif

        <div class="post-prose mt-6" id="post-body">{!! $html !!}</div>

        {{-- Hộp tác giả --}}
        <aside class="mt-10 flex gap-4 items-start rounded-xl border border-outline-variant bg-surface-container-low p-5">
          @if (setting('site_logo'))<img src="{{ storage_url(setting('site_logo')) }}" alt="" class="w-16 h-16 rounded-full object-contain bg-white border border-outline-variant shrink-0">@else<span class="w-16 h-16 rounded-full bg-brand text-white flex items-center justify-center font-display text-title-md shrink-0">M</span>@endif
          <div class="min-w-0">
            <p class="font-title text-title-md text-brand">{{ $post->author?->name ?: setting('site_name') }} — {{ __('Đội ngũ tư vấn kỹ thuật') }}</p>
            <p class="text-body-md text-on-surface-variant mt-1">{{ __('Mixiang tư vấn vật tư chống thấm cho đại lý, cửa hàng VLXD và nhà thầu. Hotline hỗ trợ') }}: <a href="tel:{{ hotline_tel() }}" class="font-bold text-on-surface hover:text-primary">{{ setting('contact_hotline') ?: setting('contact_phone') }}</a></p>
          </div>
        </aside>
      </article>

      {{-- Khám phá sản phẩm --}}
      @if ($groups->count())
      <section class="rounded-2xl border border-outline-variant bg-brand-soft p-5 sm:p-6">
        <h2 class="font-title text-title-md text-on-surface mb-3">{{ __('Khám phá sản phẩm Mixiang') }}</h2>
        <div class="flex flex-wrap gap-2">@foreach ($groups as $g)<a href="{{ route('products', ['nhom' => $g->slug]) }}" class="px-4 py-2 rounded-full bg-surface border border-outline-variant text-brand font-label text-label-md font-semibold hover:bg-brand hover:text-white hover:border-brand transition">{{ $g->t('name') }}</a>@endforeach</div>
      </section>
      @endif

      {{-- Bài viết liên quan --}}
      @if ($more->count())
      <section class="space-y-4">
        <h2 class="font-headline text-[26px] font-extrabold text-on-surface tracking-[-0.01em]">{{ __('Bài viết liên quan') }}</h2>
        <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">@foreach ($more as $po) @include('frontend.partials.post-card', ['po' => $po]) @endforeach</div>
      </section>
      @endif
    </div>

    {{-- Cột phải: mục lục + CTA (dính khi cuộn) --}}
    <aside class="space-y-5 lg:sticky lg:top-24 self-start">
      @if ($toc)
      <div class="hidden lg:block rounded-2xl border border-outline-variant bg-surface p-4">
        <p class="px-3 pb-2 font-label text-[12px] font-bold tracking-[0.16em] uppercase text-on-surface-variant">{{ __('Mục lục bài viết') }}</p>
        <ul class="toc-list toc-scroll" id="toc">@foreach ($toc as $t)<li><a href="#{{ $t['id'] }}" data-toc="{{ $t['id'] }}" class="{{ $t['level'] === 3 ? 'l3' : '' }}">{{ $t['text'] }}</a></li>@endforeach</ul>
      </div>
      @endif
      <div class="rounded-2xl bg-gradient-to-br from-brand to-brand-dark text-white p-6">
        <p class="font-label text-[12px] font-bold tracking-[0.16em] uppercase text-white/80">{{ setting('site_name') }} · {{ __('Sơn & vật tư chống thấm') }}</p>
        <p class="font-headline text-[22px] leading-snug font-extrabold mt-2">{{ __('Cần báo giá vật tư chống thấm?') }}</p>
        <p class="text-body-md text-white/85 mt-2">{{ __('Để lại số điện thoại, Mixiang gọi lại báo giá theo số lượng và khu vực.') }}</p>
        <a href="{{ route('quote') }}" class="mt-4 inline-flex items-center gap-2 min-h-[46px] px-6 rounded-full bg-white text-brand font-label text-label-lg font-bold hover:bg-brand-soft">{{ __('Nhận báo giá') }}<span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span></a>
        <a href="tel:{{ hotline_tel() }}" class="mt-4 flex items-center gap-2 font-title text-title-md tabular-nums hover:underline"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span>{{ setting('contact_hotline') ?: setting('contact_phone') }}</a>
      </div>
    </aside>
  </div>
</div>
@if ($toc)
<script>
(function () {
  var links = [].slice.call(document.querySelectorAll('#toc a')); if (!links.length) return;
  var heads = links.map(function (a) { return document.getElementById(a.dataset.toc); }).filter(Boolean);
  function spy() {
    var cur = heads[0] ? heads[0].id : null;
    heads.forEach(function (h) { if (h.getBoundingClientRect().top < 140) cur = h.id; });
    links.forEach(function (a) {
      var on = a.dataset.toc === cur; a.classList.toggle('on', on);
      if (on) { var box = a.closest('.toc-scroll'); if (box) { var r = a.getBoundingClientRect(), b = box.getBoundingClientRect(); if (r.top < b.top || r.bottom > b.bottom) box.scrollTop += r.top - b.top - b.height / 2; } }
    });
  }
  window.addEventListener('scroll', spy, { passive: true }); spy();
})();
</script>
@endif
@endsection
