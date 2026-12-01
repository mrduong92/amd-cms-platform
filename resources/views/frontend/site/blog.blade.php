@extends('frontend.layouts.site')
@section('title', __('Tin tức'))
@section('content')
<div class="max-w-[1440px] mx-auto px-4 sm:px-6 py-10 space-y-8">
  <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-on-surface">{{ __('Blog & cẩm nang kỹ thuật') }}</h1>
  <div class="flex flex-wrap gap-2">
    <a href="{{ route('blog') }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $section ? 'bg-white border border-outline-variant text-on-surface-variant' : 'bg-primary text-white' }}">{{ __('Tất cả') }}</a>
    @foreach ($sections as $sec)<a href="{{ route('blog', ['muc' => $sec->slug]) }}" class="px-4 py-2 rounded-full text-sm font-semibold {{ $section?->id === $sec->id ? 'bg-primary text-white' : 'bg-white border border-outline-variant text-on-surface-variant hover:border-primary' }}">{{ $sec->t('name') }}</a>@endforeach
  </div>
  <div class="grid md:grid-cols-3 gap-6">@forelse ($posts as $po) @include('frontend.partials.post-card', ['po' => $po]) @empty <p class="text-on-surface-variant">{{ __('Chưa có bài viết.') }}</p> @endforelse</div>
  {{ $posts->links('frontend.partials.pagination') }}
</div>
@endsection
