@extends('frontend.layouts.site')
@section('title', $section ? $section->t('name').' — '.__('Tin tức') : __('Tin tức'))
@section('content')
{{-- Hero giữa trang kiểu inoceramic: tiêu đề, mô tả và thanh số liệu --}}
<section class="hero-pattern text-white relative overflow-hidden">
  <div class="max-w-[1100px] mx-auto px-page-margin py-12 lg:py-16 text-center">
    <nav aria-label="breadcrumb" class="font-label text-label-md text-white/75"><a href="{{ route('home') }}" class="hover:text-white">{{ __('Trang chủ') }}</a> <span aria-hidden="true">/</span> <span class="text-white">{{ $section ? $section->t('name') : __('Tin tức') }}</span></nav>
    <span class="block mt-5 font-label text-[12px] font-bold tracking-[0.2em] uppercase text-white/85">{{ __('Cẩm nang Mixiang') }}</span>
    <h1 class="mt-3 font-headline text-[32px] leading-[38px] lg:text-[44px] lg:leading-[52px] font-extrabold tracking-[-0.02em] text-balance">{!! hl(__('Cẩm nang chống thấm – *kiến thức* & kinh nghiệm thi công'), 'hero-hl') !!}</h1>
    <svg class="mx-auto mt-4 text-white/60" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    <p class="mt-5 max-w-[760px] mx-auto text-body-lg text-white/90 text-pretty">{{ __('Bài viết chuyên sâu về vật tư chống thấm, quy trình thi công, xử lý sự cố công trình và kinh nghiệm chọn vật tư cho đại lý, cửa hàng VLXD và nhà thầu.') }}</p>
    <dl class="mt-8 inline-flex rounded-2xl border border-white/25 bg-white/10 divide-x divide-white/25 text-center">
      <div class="px-6 py-3"><dt class="font-label text-[11px] font-bold tracking-wider uppercase text-white/75">{{ __('Bài viết') }}</dt><dd class="font-headline text-[26px] font-extrabold tabular-nums">{{ $posts->total() }}</dd></div>
      <div class="px-6 py-3"><dt class="font-label text-[11px] font-bold tracking-wider uppercase text-white/75">{{ __('Cập nhật mới nhất') }}</dt><dd class="font-headline text-[26px] font-extrabold tabular-nums">{{ $latest ? \Illuminate\Support\Carbon::parse($latest)->format('d/m/Y') : '—' }}</dd></div>
      <div class="px-6 py-3"><dt class="font-label text-[11px] font-bold tracking-wider uppercase text-white/75">{{ __('Trang') }}</dt><dd class="font-headline text-[26px] font-extrabold tabular-nums">{{ $posts->currentPage() }}<span class="text-[14px] text-white/70">/{{ max($posts->lastPage(), 1) }}</span></dd></div>
    </dl>
  </div>
</section>
<div class="max-w-[1440px] mx-auto px-page-margin py-10 space-y-8">
  <div class="flex flex-wrap justify-center gap-2">
    <a href="{{ route('blog') }}" class="px-5 py-2 rounded-full text-sm font-semibold {{ $section ? 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary' : 'bg-primary text-white' }}">{{ __('Tất cả') }}</a>
    @foreach ($sections as $sec)<a href="{{ route('blog', ['muc' => $sec->slug]) }}" class="px-5 py-2 rounded-full text-sm font-semibold {{ $section?->id === $sec->id ? 'bg-primary text-white' : 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary' }}">{{ $sec->t('name') }}</a>@endforeach
  </div>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">@forelse ($posts as $po) @include('frontend.partials.post-card', ['po' => $po]) @empty <p class="text-on-surface-variant col-span-full text-center">{{ __('Chưa có bài viết.') }}</p> @endforelse</div>
  {{ $posts->links('frontend.partials.pagination') }}
</div>
@endsection
