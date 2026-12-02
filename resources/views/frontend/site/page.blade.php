@extends('frontend.layouts.site')
@section('title', $page->meta_title ?: $page->t('title'))
@section('description', $page->meta_description)
@section('content')
@php
  $tpl = $page->template ?: 'default';
  $hot = collect([setting('contact_hotline') ?: setting('contact_phone')])->merge(array_filter(array_map('trim', explode('|', (string) setting('contact_hotlines_extra')))))->filter()->unique()->values();
  $mapSrc = map_src();
@endphp
@php $mxHeadBg = setting('page_head_image') ? storage_url(setting('page_head_image')) : null; @endphp
<section class="bg-brand-soft border-b border-outline-variant" @if ($mxHeadBg) style="background-image: linear-gradient(90deg, rgba(244,248,251,.96) 0%, rgba(244,248,251,.84) 55%, rgba(244,248,251,.55) 100%), url('{{ $mxHeadBg }}'); background-size: cover; background-position: center;" @endif>
  <div class="max-w-[1440px] mx-auto px-page-margin py-10 lg:py-14">
    <nav aria-label="breadcrumb" class="font-label text-label-md text-on-surface-variant mb-3"><a href="{{ route('home') }}" class="hover:text-primary">{{ __('Trang chủ') }}</a> <span aria-hidden="true">/</span> <span class="text-on-surface">{{ $page->t('title') }}</span></nav>
    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">{{ $page->t('title') }}</h1>
    <svg class="text-primary mt-2" width="64" height="8" viewBox="0 0 64 8" fill="none" aria-hidden="true"><path d="M1 4c5-6 10-6 15 0s10 6 15 0 10-6 15 0 10 6 15 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
  </div>
</section>

<div class="max-w-[1440px] mx-auto px-page-margin py-section-sm lg:py-section flex flex-col gap-gutter-xl">
  @if ($page->image)<img src="{{ storage_url($page->image) }}" alt="{{ $page->t('title') }}" class="w-full max-h-[420px] object-cover rounded-2xl border border-outline-variant">@endif

  @if ($tpl === 'contact')
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
    <div class="lg:col-span-5 flex flex-col gap-gutter-md">
      @if (trim(strip_tags((string) $page->t('content'))) !== '')<div class="prose-mx">{!! $page->t('content') !!}</div>@endif
      <ul class="flex flex-col gap-3 rounded-2xl border border-outline-variant bg-surface p-6">
        @foreach ($hot as $h)
        <li class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-brand-soft text-brand flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">call</span></span><span><span class="block font-label text-label-sm text-on-surface-variant">{{ $loop->first ? 'Hotline' : __('Hotline phụ') }}</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $h) }}" class="font-title text-title-md text-on-surface hover:text-primary tabular-nums">{{ $h }}</a></span></li>
        @endforeach
        @if (setting('contact_email'))<li class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-brand-soft text-brand flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">mail</span></span><span><span class="block font-label text-label-sm text-on-surface-variant">Email</span><a href="mailto:{{ setting('contact_email') }}" class="font-title text-title-md text-on-surface hover:text-primary break-all">{{ setting('contact_email') }}</a></span></li>@endif
        @if (setting('contact_address'))<li class="flex items-start gap-3"><span class="w-10 h-10 rounded-full bg-brand-soft text-brand flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">location_on</span></span><span><span class="block font-label text-label-sm text-on-surface-variant">{{ __('Địa chỉ') }}</span><span class="font-title text-title-md text-on-surface">{{ setting('contact_address') }}</span></span></li>@endif
        @if (setting('contact_warehouse_address') && setting('contact_warehouse_address') !== setting('contact_address'))<li class="flex items-start gap-3"><span class="w-10 h-10 rounded-full bg-brand-soft text-brand flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">warehouse</span></span><span><span class="block font-label text-label-sm text-on-surface-variant">{{ __('Kho') }}</span><span class="font-title text-title-md text-on-surface">{{ setting('contact_warehouse_address') }}</span></span></li>@endif
        @if (setting('contact_working_hours'))<li class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-brand-soft text-brand flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">schedule</span></span><span><span class="block font-label text-label-sm text-on-surface-variant">{{ __('Giờ làm việc') }}</span><span class="font-title text-title-md text-on-surface tabular-nums">{{ setting('contact_working_hours') }}</span></span></li>@endif
      </ul>
    </div>
    <div class="lg:col-span-7 rounded-2xl overflow-hidden border border-outline-variant bg-surface-container-low">
      @if ($mapSrc)<iframe title="{{ __('Bản đồ') }}" src="{{ $mapSrc }}" class="w-full h-[360px] lg:h-[480px] border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>@endif
    </div>
  </div>
  @else
  @if ($tpl === 'about')
  <div class="grid lg:grid-cols-12 gap-gutter-xl items-start">
    <div class="prose-mx lg:col-span-7">{!! $page->t('content') !!}</div>
    <div class="lg:col-span-5 rounded-2xl overflow-hidden border border-outline-variant bg-surface-container-low"><img src="{{ setting('about_image') ? storage_url(setting('about_image')) : asset('images/mixiang/factory.svg') }}" alt="{{ setting('company_name') }}" class="w-full h-[320px] lg:h-[420px] object-cover"></div>
  </div>
  @else
  <div class="prose-mx max-w-[960px]">{!! $page->t('content') !!}</div>
  @endif
  @if ($tpl === 'about')
  <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
    @foreach ([[__('Tên công ty'), setting('company_name')], [__('Mã số thuế'), setting('company_tax_code')], [__('Kho'), setting('contact_warehouse_address')], ['Hotline', $hot->first()]] as [$k, $v])
    @if ($v)<div class="rounded-2xl border border-outline-variant bg-surface p-5"><dt class="font-label text-label-md text-on-surface-variant">{{ $k }}</dt><dd class="font-title text-title-md text-on-surface mt-1">{{ $v }}</dd></div>@endif
    @endforeach
  </dl>
  <div><a href="{{ route('documents') }}" class="inline-flex items-center justify-center min-h-[48px] px-7 rounded-full bg-brand text-white font-label text-label-lg hover:bg-brand-dark">{{ __('Tài liệu') }}</a></div>
  @endif
  @endif
</div>
@if ($tpl === 'contact')
@include('frontend.partials.lead-form')
@endif
@endsection
