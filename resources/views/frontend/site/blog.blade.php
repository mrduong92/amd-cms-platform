@extends('frontend.layouts.site')
@section('title', __('Tin tức'))
@section('content')
@include('frontend.partials.page-head', ['title' => __('Blog & cẩm nang kỹ thuật'), 'crumbs' => [__('Tin tức') => null], 'eyebrow' => __('Cẩm nang')])
<div class="max-w-[1440px] mx-auto px-page-margin py-10 space-y-8">
  <div class="flex flex-wrap gap-2">
    <a href="{{ route('blog') }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $section ? 'bg-white border border-outline-variant text-on-surface-variant' : 'bg-primary text-white' }}">{{ __('Tất cả') }}</a>
    @foreach ($sections as $sec)<a href="{{ route('blog', ['muc' => $sec->slug]) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $section?->id === $sec->id ? 'bg-primary text-white' : 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary' }}">{{ $sec->t('name') }}</a>@endforeach
  </div>
  <div class="grid md:grid-cols-3 gap-6">@forelse ($posts as $po) @include('frontend.partials.post-card', ['po' => $po]) @empty <p class="text-on-surface-variant">{{ __('Chưa có bài viết.') }}</p> @endforelse</div>
  {{ $posts->links('frontend.partials.pagination') }}
</div>
@endsection
