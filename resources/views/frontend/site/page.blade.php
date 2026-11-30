@extends('frontend.layouts.site')
@section('title', $page->t('title'))
@section('description', $page->meta_description)
@section('content')
<article class="max-w-[900px] mx-auto px-4 sm:px-6 py-10 space-y-6">
  <h1 class="text-3xl lg:text-4xl font-extrabold tracking-tight">{{ $page->t('title') }}</h1>
  @if ($page->image)<img src="{{ storage_url($page->image) }}" alt="{{ $page->t('title') }}" class="w-full max-h-[400px] object-cover rounded-2xl border border-outline-variant">@endif
  <div class="prose-mx">{!! $page->t('content') !!}</div>
</article>
@endsection
