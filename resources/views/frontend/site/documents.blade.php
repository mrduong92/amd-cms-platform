@extends('frontend.layouts.site')
@section('title', __('Tài liệu'))
@section('content')
<div class="max-w-[1000px] mx-auto px-4 sm:px-6 py-10 space-y-10">
  <div class="space-y-2"><h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">{{ __('Tài liệu & chứng chỉ') }}</h1><p class="text-on-surface-variant">{{ __('Tải catalog, MSDS, TDS theo sản phẩm và thư viện chứng chỉ.') }}</p></div>
  @forelse ($groups as $type => $docs)
  <section class="space-y-3"><h2 class="font-headline text-headline-md text-on-surface">{{ config('mixiang.document_types')[$type] ?? $type }}</h2>
    <div class="grid sm:grid-cols-2 gap-3">@foreach ($docs as $d)
      <a href="{{ $d->url() }}" target="_blank" class="flex items-center gap-3 rounded-xl border border-outline-variant p-4 hover:bg-primary-container"><span class="material-symbols-outlined text-primary text-[28px]">picture_as_pdf</span>
        <span class="flex-1"><span class="block font-semibold text-sm">{{ $d->t('title') }}</span>@if ($d->product)<span class="block text-xs text-on-surface-variant">{{ $d->product->t('name') }}</span>@endif</span><span class="material-symbols-outlined">download</span></a>@endforeach</div></section>
  @empty<p class="text-on-surface-variant">{{ __('Chưa có tài liệu.') }}</p>@endforelse
</div>
@endsection
