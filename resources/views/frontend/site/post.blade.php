@extends('frontend.layouts.site')
@section('title', $post->t('title'))
@section('description', $post->t('excerpt'))
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $post->t('title'), 'description' => $post->t('excerpt'), 'image' => $post->imageUrl(), 'datePublished' => $post->published_at?->toIso8601String(), 'inLanguage' => app()->getLocale(), 'publisher' => ['@type' => 'Organization', 'name' => setting('company_name')], 'mainEntityOfPage' => url()->current()], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}</script>
@endpush
@section('content')
<article class="max-w-[1000px] mx-auto px-4 sm:px-6 py-10 space-y-8">
  <p class="text-sm text-on-surface-variant"><a href="{{ route('home') }}" class="hover:text-primary">{{ __('Trang chủ') }}</a> / <a href="{{ route('blog') }}" class="hover:text-primary">{{ __('Tin tức') }}</a></p>
  <header class="space-y-3"><span class="text-sm font-semibold text-primary">{{ $post->category?->t('name') }} · {{ $post->published_at?->format('d/m/Y') }}</span>
    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">{{ $post->t('title') }}</h1></header>
  <img src="{{ $post->imageUrl() }}" alt="{{ $post->t('title') }}" class="w-full max-h-[420px] object-cover rounded-2xl border border-outline-variant">
  <div class="grid lg:grid-cols-4 gap-8">
    @if ($toc)<aside class="lg:order-2 lg:sticky lg:top-28 self-start rounded-2xl bg-surface-container-low border border-outline-variant p-5"><p class="font-bold mb-3">{{ __('Mục lục') }}</p>
      <ul class="space-y-2 text-sm">@foreach ($toc as $t)<li class="{{ $t['level'] === 3 ? 'pl-4' : '' }}"><a href="#{{ $t['id'] }}" class="text-on-surface-variant hover:text-primary">{{ $t['text'] }}</a></li>@endforeach</ul></aside>@endif
    <div class="prose-mx {{ $toc ? 'lg:col-span-3' : 'lg:col-span-4' }}">{!! $html !!}</div>
  </div>
  <div class="rounded-2xl bg-primary-container/60 p-6 flex flex-wrap items-center justify-between gap-4"><p class="font-bold">{{ __('Cần tư vấn vật tư? Để lại số điện thoại, Mixiang gọi lại báo giá.') }}</p><a href="{{ route('quote') }}" class="px-6 py-2.5 rounded-full bg-primary text-white font-semibold">{{ __('Nhận báo giá') }}</a></div>
  @if ($more->count())<section class="space-y-4"><h2 class="font-headline text-headline-md text-on-surface">{{ __('Bài viết khác') }}</h2><div class="grid md:grid-cols-3 gap-6">@foreach ($more as $po) @include('frontend.partials.post-card', ['po' => $po]) @endforeach</div></section>@endif
</article>
@endsection
