@extends('frontend.layouts.site')
@section('title', __('Tài liệu'))
@section('content')
@include('frontend.partials.page-head', ['title' => __('Tài liệu & chứng chỉ'), 'crumbs' => [__('Tài liệu') => null], 'eyebrow' => ct('h.docs.e'), 'sub' => __('Tải catalog, MSDS, TDS theo sản phẩm và thư viện chứng chỉ.')])
<div class="max-w-[1440px] mx-auto px-page-margin py-10 space-y-10">
  @forelse ($groups as $type => $docs)
  <section class="space-y-3"><h2 class="font-headline text-headline-md text-on-surface">{{ config('mixiang.document_types')[$type] ?? $type }}</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">@foreach ($docs as $d)
      <a href="{{ $d->url() }}" target="_blank" class="mx-card flex items-center gap-3 rounded-2xl border border-outline-variant bg-surface p-4"><span class="material-symbols-outlined text-primary text-[28px]">picture_as_pdf</span>
        <span class="flex-1"><span class="block font-semibold text-sm">{{ $d->t('title') }}</span>@if ($d->product)<span class="block text-xs text-on-surface-variant">{{ $d->product->t('name') }}</span>@endif</span><span class="material-symbols-outlined">download</span></a>@endforeach</div></section>
  @empty<p class="text-on-surface-variant">{{ __('Chưa có tài liệu.') }}</p>@endforelse
</div>
@endsection
